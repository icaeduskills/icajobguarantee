<?php

namespace App\Http\Controllers;

use App\Models\EmployabilityTest;
use App\Models\EmployabilityTestAttempt;
use App\Models\EmployabilityQuestion;
use App\Models\EmployabilityAnswer;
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

    public function startTest(Request $request, $slug)
    {
        try{
            $test = EmployabilityTest::where('slug', $slug)->where('status', 'active')->firstOrFail();

            $request->validate([
                'candidate_name'  => 'required|string|max:255',
                'candidate_phone' => 'required|string|max:20',
                'candidate_email' => 'nullable|email|max:255',
            ]);

            $candidateEmail = $request->input('candidate_email');
            if (empty($candidateEmail)) {
                $candidateEmail = auth()->check() ? (auth()->user()->email ?? '') : '';
            }

            $attempt = EmployabilityTestAttempt::create([
                'employability_test_id' => $test->id,
                'candidate_name'        => $request->candidate_name,
                'candidate_email'       => $candidateEmail,
                'candidate_phone'       => $request->candidate_phone,
                'user_id'               => auth()->check() ? auth()->id() : null,
                'start_time'            => Carbon::now(),
                'status'                => 'in_progress',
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

        $query = EmployabilityQuestion::where('employability_test_id', $test->id)
            ->with(['answers', 'questionSet']);

        if ($test->randomize_questions) {
            $questions = $query->inRandomOrder()->get();
        } else {
            $questions = $query->orderBy('sort_order', 'asc')->get();
        }

        $questionSets = $test->questionSets;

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

        $userAnswers = $request->input('answers', []);
        $totalScore = 0.00;
        $processedAnswers = [];

        $questions = EmployabilityQuestion::where('employability_test_id', $test->id)->with('answers')->get();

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
        $percentage = ($test->total_marks > 0) ? ($totalScore / $test->total_marks) * 100 : 0;
        $endTime = Carbon::now();
        $timeTaken = max(0, (int) $attempt->start_time->diffInSeconds($endTime, false));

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
        $test = EmployabilityTest::where('slug', $slug)->firstOrFail();
        $attempt = EmployabilityTestAttempt::where('id', $attemptId)
            ->where('employability_test_id', $test->id)
            ->firstOrFail();

        return view('employability.result', compact('test', 'attempt'));
    }
}
