<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuestionController extends Controller
{
    /**
     * Display all questions.
     */
    public function index(Request $request): View
    {
        $query = Question::query();

        if ($request->filled('exam_category')) {
            $query->where('exam_category', $request->exam_category);
        }

        if ($request->filled('subject')) {
            $query->where('subject', $request->subject);
        }

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        if ($request->filled('search')) {
            $query->where('question_text', 'like', '%' . $request->search . '%');
        }

        $questions = $query->latest()->paginate(15)->withQueryString();

        return view('admin.questions.index', compact('questions'));
    }

    /**
     * Show create question form.
     */
    public function create(): View
    {
        return view('admin.questions.create');
    }

    /**
     * Store a question manually.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'question_image' => ['nullable', 'string', 'max:255'],
            'option_a' => ['required', 'string'],
            'option_b' => ['required', 'string'],
            'option_c' => ['required', 'string'],
            'option_d' => ['required', 'string'],
            'correct_answer' => ['required', Rule::in(['A', 'B', 'C', 'D'])],
            'explanation' => ['nullable', 'string'],
            'exam_category' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'topic' => ['nullable', 'string', 'max:255'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'marks' => ['required', 'numeric', 'min:0'],
            'negative_marks' => ['required', 'numeric', 'min:0'],
        ]);

        $validated['is_active'] = true;
        $validated['created_by'] = auth()->id();

        Question::create($validated);

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Question created successfully.');
    }

    /**
     * Show edit question form.
     */
    public function edit(Question $question): View
    {
        return view('admin.questions.edit', compact('question'));
    }

    /**
     * Update question.
     */
    public function update(Request $request, Question $question): RedirectResponse
    {
        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'question_image' => ['nullable', 'string', 'max:255'],
            'option_a' => ['required', 'string'],
            'option_b' => ['required', 'string'],
            'option_c' => ['required', 'string'],
            'option_d' => ['required', 'string'],
            'correct_answer' => ['required', Rule::in(['A', 'B', 'C', 'D'])],
            'explanation' => ['nullable', 'string'],
            'exam_category' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'topic' => ['nullable', 'string', 'max:255'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'marks' => ['required', 'numeric', 'min:0'],
            'negative_marks' => ['required', 'numeric', 'min:0'],
        ]);

        $question->update($validated);

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Question updated successfully.');
    }

    /**
     * Delete question.
     */
    public function destroy(Question $question): RedirectResponse
    {
        if ($question->mockTests()->exists()) {
            return back()->with(
                'error',
                'This question is assigned to a mock test. Remove it from the test first.'
            );
        }

        $question->delete();

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Question deleted successfully.');
    }
}
