<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\EmployabilityTest;
use App\Models\EmployabilityQuestionSet;
use App\Models\EmployabilityQuestion;
use App\Models\EmployabilityAnswer;
use App\Models\EmployabilityTestAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployabilityTestController extends Controller
{
    public function index()
    {
        $tests = EmployabilityTest::withCount(['questions', 'questionSets', 'attempts'])
            ->latest()
            ->paginate(15);

        return view('administrator.employability_tests.index', compact('tests'));
    }

    public function create()
    {
        return view('administrator.employability_tests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'total_marks' => 'required|numeric|min:0',
            'total_time_limit' => 'required|integer|min:1',
            'pass_marks' => 'required|numeric|min:0',
            'negative_marks_per_question' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,draft',
        ]);

        $slug = Str::slug($request->title);
        $count = EmployabilityTest::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug = "{$slug}-" . ($count + 1);
        }

        EmployabilityTest::create([
            'title' => $request->title,
            'slug' => $slug,
            'description' => $request->description,
            'instructions' => $request->instructions,
            'total_marks' => $request->total_marks,
            'total_time_limit' => $request->total_time_limit,
            'pass_marks' => $request->pass_marks,
            'negative_marks_per_question' => $request->negative_marks_per_question ?? 0.00,
            'randomize_questions' => $request->has('randomize_questions'),
            'prevent_copy_paste' => $request->has('prevent_copy_paste'),
            'prevent_right_click' => $request->has('prevent_right_click'),
            'prevent_dev_tools' => $request->has('prevent_dev_tools'),
            'status' => $request->status,
        ]);

        return redirect()->route('admin-employability-tests')->with('success', 'Employability Test created successfully!');
    }

    public function edit($id)
    {
        $test = EmployabilityTest::findOrFail($id);
        return view('administrator.employability_tests.edit', compact('test'));
    }

    public function update(Request $request, $id)
    {
        $test = EmployabilityTest::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'total_marks' => 'required|numeric|min:0',
            'total_time_limit' => 'required|integer|min:1',
            'pass_marks' => 'required|numeric|min:0',
            'negative_marks_per_question' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,draft',
        ]);

        if ($test->title !== $request->title) {
            $slug = Str::slug($request->title);
            $count = EmployabilityTest::where('slug', 'LIKE', "{$slug}%")->where('id', '!=', $id)->count();
            if ($count > 0) {
                $slug = "{$slug}-" . ($count + 1);
            }
            $test->slug = $slug;
        }

        $test->update([
            'title' => $request->title,
            'slug' => $test->slug,
            'description' => $request->description,
            'instructions' => $request->instructions,
            'total_marks' => $request->total_marks,
            'total_time_limit' => $request->total_time_limit,
            'pass_marks' => $request->pass_marks,
            'negative_marks_per_question' => $request->negative_marks_per_question ?? 0.00,
            'randomize_questions' => $request->has('randomize_questions'),
            'prevent_copy_paste' => $request->has('prevent_copy_paste'),
            'prevent_right_click' => $request->has('prevent_right_click'),
            'prevent_dev_tools' => $request->has('prevent_dev_tools'),
            'status' => $request->status,
        ]);

        return redirect()->route('admin-employability-tests')->with('success', 'Employability Test updated successfully!');
    }

    public function destroy($id)
    {
        $test = EmployabilityTest::findOrFail($id);
        $test->delete();

        return redirect()->route('admin-employability-tests')->with('success', 'Employability Test deleted successfully!');
    }

    public function manageQuestions($testId)
    {
        $test = EmployabilityTest::with(['questionSets.questions.answers', 'questions.answers'])->findOrFail($testId);
        return view('administrator.employability_tests.questions', compact('test'));
    }

    public function storeQuestionSet(Request $request, $testId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'set_time_limit' => 'nullable|integer|min:1',
        ]);

        EmployabilityQuestionSet::create([
            'employability_test_id' => $testId,
            'title' => $request->title,
            'description' => $request->description,
            'set_time_limit' => $request->set_time_limit,
            'sort_order' => EmployabilityQuestionSet::where('employability_test_id', $testId)->count() + 1,
        ]);

        return redirect()->back()->with('success', 'Question Set created successfully!');
    }

    public function deleteQuestionSet($id)
    {
        $set = EmployabilityQuestionSet::findOrFail($id);
        $set->delete();

        return redirect()->back()->with('success', 'Question Set deleted successfully!');
    }

    public function storeQuestion(Request $request, $testId)
    {
        $request->validate([
            'question' => 'required|string',
            'question_type' => 'required|in:mcq,text',
            'marks' => 'required|numeric|min:0',
            'negative_marks' => 'nullable|numeric|min:0',
            'time_limit' => 'nullable|integer|min:0',
            'question_set_id' => 'nullable|exists:employability_question_sets,id',
            'options' => 'required_if:question_type,mcq|array',
            'correct_option' => 'required_if:question_type,mcq',
        ]);

        $question = EmployabilityQuestion::create([
            'employability_test_id' => $testId,
            'question_set_id' => $request->question_set_id,
            'question' => $request->question,
            'question_type' => $request->question_type,
            'marks' => $request->marks,
            'negative_marks' => $request->negative_marks ?? 0.00,
            'time_limit' => $request->time_limit,
            'explanation' => $request->explanation,
            'sort_order' => EmployabilityQuestion::where('employability_test_id', $testId)->count() + 1,
        ]);

        if ($request->question_type === 'mcq' && is_array($request->options)) {
            foreach ($request->options as $index => $optionText) {
                if (trim($optionText) !== '') {
                    EmployabilityAnswer::create([
                        'question_id' => $question->id,
                        'option_text' => $optionText,
                        'is_correct' => ($request->correct_option == $index),
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Question added successfully!');
    }

    public function deleteQuestion($id)
    {
        $question = EmployabilityQuestion::findOrFail($id);
        $question->delete();

        return redirect()->back()->with('success', 'Question deleted successfully!');
    }

    public function attempts($testId)
    {
        $test = EmployabilityTest::findOrFail($testId);
        $attempts = EmployabilityTestAttempt::where('employability_test_id', $testId)
            ->latest()
            ->paginate(20);

        return view('administrator.employability_tests.attempts', compact('test', 'attempts'));
    }
}
