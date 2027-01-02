<?php

namespace App\Http\Controllers;

use App\Models\Adspage;
use App\Models\EmployabilityQuestionSet;
use App\Models\EmployabilityTest;
use App\Models\EmployabilityTestAttempt;
use App\Models\EmployabilityQuestion;
use App\Models\EmployabilityAnswer;
use App\Models\Lead;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmployabilityTestController extends Controller
{
    public function index()
    {
        $tests = EmployabilityTest::where('status', 'active')
            ->withCount(['questions', 'questionSets'])
            ->latest()
            ->paginate(12);

        return view('employability.index', compact('tests'));
    }

    public function instructions($slug)
    {
        $test = EmployabilityTest::where('slug', $slug)->where('status', 'active')->firstOrFail();
        return view('employability.instructions', compact('test'));
    }

    /**
     * Return allowed question set IDs stored on an attempt when scoped via an Adspage.
     */
    protected function getAllowedSetIdsForAttempt(EmployabilityTestAttempt $attempt): array
    {
        $answersData = is_array($attempt->answers_data) ? $attempt->answers_data : [];
        $raw = $answersData['_meta']['allowed_set_ids'] ?? [];
        if (!is_array($raw)) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('intval', $raw), fn ($id) => $id > 0)));
    }

    public function startTest(Request $request, $slug)
    {
        try{
            $test = EmployabilityTest::where('slug', $slug)->where('status', 'active')->firstOrFail();

            $request->validate([
                'candidate_name'     => 'nullable|string|max:255',
                'candidate_phone'    => 'nullable|string|max:20',
                'candidate_email'    => 'nullable|email|max:255',
                'adpage_slug'        => 'nullable|string|max:255',
                'question_set_ids'   => 'nullable|array',
                'question_set_ids.*' => 'integer',
            ]);

            $candidateName = trim((string) $request->input('candidate_name'));
            if ($candidateName === '') {
                $candidateName = auth()->check() ? (auth()->user()->name ?? 'Candidate') : 'Candidate';
            }

            $candidateEmail = $request->input('candidate_email');
            if (empty($candidateEmail)) {
                $candidateEmail = auth()->check() ? (auth()->user()->email ?? '') : '';
            }
            $candidatePhone = $request->input('candidate_phone');

            $adpageSlug = trim((string) $request->input('adpage_slug', ''));
            $adpageAllowedSetIds = [];
            if ($adpageSlug !== '') {
                $adPage = Adspage::where('slug', $adpageSlug)->first();
                if ($adPage) {
                    $configuredSetIds = $adPage->getEmployabilityQuestionSetIds();
                    if (!empty($configuredSetIds)) {
                        $adpageAllowedSetIds = EmployabilityQuestionSet::where('employability_test_id', $test->id)
                            ->whereIn('id', $configuredSetIds)
                            ->pluck('id')
                            ->map(fn ($id) => (int) $id)
                            ->values()
                            ->all();
                    }
                }
            }

            $requestedSetIds = array_values(array_unique(array_filter(
                array_map('intval', $request->input('question_set_ids', [])),
                fn ($id) => $id > 0
            )));
            $validRequestedSetIds = !empty($requestedSetIds)
                ? EmployabilityQuestionSet::where('employability_test_id', $test->id)
                    ->whereIn('id', $requestedSetIds)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->values()
                    ->all()
                : [];

            $allowedSetIds = $validRequestedSetIds;
            if (!empty($adpageAllowedSetIds)) {
                $allowedSetIds = !empty($validRequestedSetIds)
                    ? array_values(array_intersect($validRequestedSetIds, $adpageAllowedSetIds))
                    : $adpageAllowedSetIds;
                if (empty($allowedSetIds)) {
                    $allowedSetIds = $adpageAllowedSetIds;
                }
            }

            $initialMeta = null;
            if (!empty($allowedSetIds) || $adpageSlug !== '') {
                $initialMeta = [
                    '_meta' => array_filter([
                        'allowed_set_ids' => !empty($allowedSetIds) ? $allowedSetIds : null,
                        'adpage_slug' => $adpageSlug !== '' ? $adpageSlug : null,
                    ]),
                ];
            }

            $attempt = EmployabilityTestAttempt::create([
                'employability_test_id' => $test->id,
                'candidate_name'        => $candidateName,
                'candidate_email'       => $candidateEmail,
                'candidate_phone'       => $candidatePhone ?: null,
                'user_id'               => auth()->check() ? auth()->id() : null,
                'start_time'            => Carbon::now(),
                'status'                => 'in_progress',
                'answers_data'          => $initialMeta,
            ]);

            return redirect()->route('employability-test-take', ['slug' => $test->slug, 'attemptId' => $attempt->id]);
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }

    }

    public function takeTest($slug, $attemptId)
    {
        $test = EmployabilityTest::where('slug', $slug)->where('status', 'active')->firstOrFail();
        $attempt = EmployabilityTestAttempt::where('id', $attemptId)
            ->where('employability_test_id', $test->id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        $allowedSetIds = $this->getAllowedSetIdsForAttempt($attempt);

        $query = EmployabilityQuestion::where('employability_test_id', $test->id)
            ->when(!empty($allowedSetIds), fn ($q) => $q->whereIn('question_set_id', $allowedSetIds))
            ->with(['answers', 'questionSet']);

        if ($test->randomize_questions) {
            $questions = $query->inRandomOrder()->get();
        } else {
            $questions = $query->orderBy('sort_order', 'asc')->get();
        }

        $questionSets = !empty($allowedSetIds)
            ? $test->questionSets()->whereIn('id', $allowedSetIds)->get()
            : $test->questionSets;

        if (!empty($allowedSetIds)) {
            $setTimeTotal = (int) $questionSets->sum('set_time_limit');
            if ($setTimeTotal > 0) {
                $test->total_time_limit = $setTimeTotal;
            }
        }

        // Calculate remaining duration in seconds
        $elapsedSeconds = max(0, (int) $attempt->start_time->diffInSeconds(Carbon::now(), false));
        $totalAllowedSeconds = $test->total_time_limit * 60;
        $remainingSeconds = max(0, $totalAllowedSeconds - $elapsedSeconds);

        if ($remainingSeconds <= 0) {
            // Auto submit if timed out
            $attempt->update([
                'end_time' => Carbon::now(),
                'time_taken' => $totalAllowedSeconds,
                'status' => 'timed_out',
            ]);
            return redirect()->route('employability-test-result', ['slug' => $test->slug, 'attemptId' => $attempt->id]);
        }

        return view('employability.take', compact('test', 'attempt', 'questions', 'questionSets', 'remainingSeconds'));
    }

    public function submitTest(Request $request, $slug, $attemptId)
    {
        $test = EmployabilityTest::where('slug', $slug)->firstOrFail();
        $attempt = EmployabilityTestAttempt::where('id', $attemptId)
            ->where('employability_test_id', $test->id)
            ->firstOrFail();

        if ($attempt->status === 'completed') {
            return redirect()->route('employability-test-result', ['slug' => $test->slug, 'attemptId' => $attempt->id]);
        }

        $allowedSetIds = $this->getAllowedSetIdsForAttempt($attempt);
        $existingMeta = is_array($attempt->answers_data['_meta'] ?? null) ? $attempt->answers_data['_meta'] : null;

        $userAnswers = $request->input('answers', []);
        $totalScore = 0.00;
        $processedAnswers = [];

        $questions = EmployabilityQuestion::where('employability_test_id', $test->id)
            ->when(!empty($allowedSetIds), fn ($q) => $q->whereIn('question_set_id', $allowedSetIds))
            ->with('answers')
            ->get();

        foreach ($questions as $question) {
            $qId = $question->id;
            $userResponse = isset($userAnswers[$qId]) ? $userAnswers[$qId] : null;

            if ($question->question_type === 'mcq') {
                $correctOption = $question->answers->where('is_correct', true)->first();
                $isCorrect = false;

                if ($userResponse && $correctOption && $correctOption->id == $userResponse) {
                    $totalScore += (float)$question->marks;
                    $isCorrect = true;
                } else if ($userResponse && $question->negative_marks > 0) {
                    $totalScore -= (float)$question->negative_marks;
                }

                $processedAnswers[$qId] = [
                    'type' => 'mcq',
                    'selected_option_id' => $userResponse,
                    'is_correct' => $isCorrect,
                    'question_marks' => $question->marks,
                    'earned_marks' => $isCorrect ? $question->marks : ($userResponse ? -$question->negative_marks : 0),
                ];
            } else {
                // Text question response
                $processedAnswers[$qId] = [
                    'type' => 'text',
                    'response' => $userResponse,
                    'question_marks' => $question->marks,
                    'earned_marks' => null, // Pending manual evaluation if applicable
                ];
            }
        }

        $totalScore = max(0, $totalScore); // Ensure non-negative total
        $effectiveTotalMarks = !empty($allowedSetIds) ? (float) $questions->sum('marks') : (float) $test->total_marks;
        $percentage = ($effectiveTotalMarks > 0) ? ($totalScore / $effectiveTotalMarks) * 100 : 0;
        $endTime = Carbon::now();
        $timeTaken = max(0, (int) $attempt->start_time->diffInSeconds($endTime, false));

        if ($existingMeta) {
            $processedAnswers['_meta'] = $existingMeta;
        }

        $attempt->update([
            'end_time' => $endTime,
            'time_taken' => $timeTaken,
            'total_score' => $totalScore,
            'percentage' => round($percentage, 2),
            'status' => 'completed',
            'answers_data' => $processedAnswers,
        ]);

        return redirect()->route('employability-test-result', ['slug' => $test->slug, 'attemptId' => $attempt->id]);
    }

    public function result($slug, $attemptId)
    {
        $test = EmployabilityTest::with('questionSets')->where('slug', $slug)->firstOrFail();
        $attempt = EmployabilityTestAttempt::where('id', $attemptId)
            ->where('employability_test_id', $test->id)
            ->firstOrFail();

        $answersData = is_array($attempt->answers_data) ? $attempt->answers_data : [];
        $allowedSetIds = $this->getAllowedSetIdsForAttempt($attempt);

        if (!empty($allowedSetIds)) {
            $test->setRelation('questionSets', $test->questionSets->whereIn('id', $allowedSetIds)->values());
        }

        $questions = EmployabilityQuestion::where('employability_test_id', $test->id)
            ->when(!empty($allowedSetIds), fn ($q) => $q->whereIn('question_set_id', $allowedSetIds))
            ->with(['questionSet', 'answers'])
            ->orderBy('sort_order', 'asc')
            ->get();

        if (!empty($allowedSetIds) && $questions->isNotEmpty()) {
            $effectiveTotalMarks = (float) $questions->sum('marks');
            $passRatio = $test->total_marks > 0 ? ($test->pass_marks / $test->total_marks) : 0.5;
            $test->total_marks = $effectiveTotalMarks;
            $test->pass_marks = round($effectiveTotalMarks * $passRatio, 2);
        }

        $correctCount = 0;
        $wrongCount = 0;
        $unansweredCount = 0;
        $setStats = [];
        $wrongItems = [];
        $skippedItems = [];

        foreach ($test->questionSets as $set) {
            $setStats[$set->id] = [
                'title' => $set->title,
                'earned' => 0.0,
                'possible' => 0.0,
                'correct' => 0,
                'total' => 0,
            ];
        }

        foreach ($questions as $q) {
            $entry = $answersData[$q->id] ?? null;
            $qMarks = (float) $q->marks;
            $earned = is_array($entry) && isset($entry['earned_marks']) ? (float) $entry['earned_marks'] : 0.0;
            $isCorrect = is_array($entry) && !empty($entry['is_correct']);
            $selectedId = is_array($entry) ? ($entry['selected_option_id'] ?? null) : null;

            if ($q->question_type === 'mcq') {
                if ($isCorrect) {
                    $correctCount++;
                } elseif (empty($selectedId)) {
                    $unansweredCount++;
                    $skippedItems[] = [
                        'question' => $q->question,
                        'section' => $q->questionSet ? $q->questionSet->title : $test->title,
                        'explanation' => $q->explanation,
                        'status' => 'Skipped',
                    ];
                } else {
                    $wrongCount++;
                    $wrongItems[] = [
                        'question' => $q->question,
                        'section' => $q->questionSet ? $q->questionSet->title : $test->title,
                        'explanation' => $q->explanation,
                        'status' => 'Needs Practice',
                    ];
                }
            }

            if ($q->question_set_id && isset($setStats[$q->question_set_id])) {
                $setStats[$q->question_set_id]['total']++;
                $setStats[$q->question_set_id]['possible'] += $qMarks;
                $setStats[$q->question_set_id]['earned'] += max(0, $earned);
                if ($isCorrect) {
                    $setStats[$q->question_set_id]['correct']++;
                }
            }
        }

        $sectionBreakdown = collect($setStats)->filter(fn ($s) => $s['total'] > 0)->map(function ($s) {
            $pct = $s['possible'] > 0 ? round(($s['earned'] / $s['possible']) * 100) : 0;
            $s['percent'] = $pct;
            $s['earned_clean'] = (float) $s['earned'];
            $s['possible_clean'] = (float) $s['possible'];
            $s['standard'] = $pct >= 80 ? 'At ICA' : ($pct >= 50 ? 'Developing' : 'Focus Area');
            $s['is_weak'] = $pct < 80;
            return $s;
        })->values();

        $weakQuestions = collect(array_merge($wrongItems, $skippedItems))->take(4)->values();
        $candidateCity = is_array($answersData['_meta'] ?? null) ? ($answersData['_meta']['city'] ?? '') : '';
        $hasContactDetails = !empty($attempt->candidate_email) && !empty($attempt->candidate_phone) && !empty($candidateCity);

        return view('employability.result', compact(
            'test',
            'attempt',
            'questions',
            'correctCount',
            'wrongCount',
            'unansweredCount',
            'sectionBreakdown',
            'weakQuestions',
            'candidateCity',
            'hasContactDetails'
        ));
    }

    public function saveReportLead(Request $request, $slug, $attemptId)
    {
        $test = EmployabilityTest::where('slug', $slug)->firstOrFail();
        $attempt = EmployabilityTestAttempt::where('id', $attemptId)
            ->where('employability_test_id', $test->id)
            ->firstOrFail();

        $validated = $request->validate([
            'candidate_email' => 'required|email|max:255',
            'candidate_phone' => 'required|string|max:20',
            'candidate_city'  => 'required|string|max:120',
        ]);

        $answersData = is_array($attempt->answers_data) ? $attempt->answers_data : [];
        $answersData['_meta'] = array_merge($answersData['_meta'] ?? [], [
            'city' => trim($validated['candidate_city']),
            'report_unlocked_at' => Carbon::now()->toDateTimeString(),
        ]);

        $attempt->update([
            'candidate_email' => trim($validated['candidate_email']),
            'candidate_phone' => trim($validated['candidate_phone']),
            'answers_data'    => $answersData,
        ]);

        try {
            Lead::create([
                'name'       => $attempt->candidate_name,
                'email'      => trim($validated['candidate_email']),
                'mobile'     => trim($validated['candidate_phone']),
                'city'       => trim($validated['candidate_city']),
                'center'     => 'unknown',
                'pincode'    => '',
                'role'       => 'b2c',
                'lead_type'  => 'Employability Test: ' . $test->title,
                'source_url' => route('employability-test-result', ['slug' => $test->slug, 'attemptId' => $attempt->id]),
            ]);
        } catch (\Throwable $e) {
            // Non-blocking: attempt record already stores contact details
        }

        return redirect()
            ->route('employability-test-result', ['slug' => $test->slug, 'attemptId' => $attempt->id])
            ->with('report_unlocked', true);
    }
}
