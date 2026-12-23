<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MockTest;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MockTestController extends Controller
{
    public function togglePublish(MockTest $mockTest): RedirectResponse
    {
        // Publishing requires at least one question.
        if (!$mockTest->is_published && $mockTest->questions()->count() === 0) {
            return back()->with(
                'error',
                'You must add at least one question before publishing this mock test.'
            );
        }

        $newStatus = !$mockTest->is_published;

        $mockTest->update([
            'is_published' => $newStatus,
            'published_at' => $newStatus ? now() : null,
        ]);

        return back()->with(
            'success',
            $newStatus
                ? 'Mock test published successfully. Students can now access it.'
                : 'Mock test unpublished successfully. It is now hidden from students.'
        );
    }/**
     * Display all mock tests.
     */
    public function index(): View
    {
        $mockTests = MockTest::withCount('questions')
            ->latest()
            ->paginate(10);

        return view('admin.mock-tests.index', compact('mockTests'));
    }

    /**
     * Show create mock test form.
     */
    public function create(): View
    {
        $questions = Question::where('is_active', true)
            ->latest()
            ->get();

        return view('admin.mock-tests.create', compact('questions'));
    }

    /**
     * Store a new mock test with selected questions.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'exam_category' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'topic' => ['nullable', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'marks_per_question' => ['required', 'numeric', 'min:0'],
            'negative_marks' => ['required', 'numeric', 'min:0'],

            'questions' => ['required', 'array', 'min:1'],
            'questions.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('questions', 'id')
                    ->where(fn($query) => $query->where('is_active', true)),
            ],
        ]);

        DB::transaction(function () use ($validated) {

            $mockTest = MockTest::create([
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title'])
                    . '-' . Str::lower(Str::random(5)),
                'description' => $validated['description'] ?? null,
                'exam_category' => $validated['exam_category'],
                'subject' => $validated['subject'] ?? null,
                'topic' => $validated['topic'] ?? null,
                'duration_minutes' => $validated['duration_minutes'],
                'marks_per_question' => $validated['marks_per_question'],
                'negative_marks' => $validated['negative_marks'],
                'total_questions' => count($validated['questions']),
                'total_marks' => count($validated['questions'])
                    * (float) $validated['marks_per_question'],
                'created_by' => auth()->id(),
                'is_published' => false,
            ]);

            $this->syncQuestions($mockTest, $validated['questions']);
        });

        return redirect()
            ->route('admin.mock-tests.index')
            ->with('success', 'Mock test and questions created successfully.');
    }

    /**
     * Show edit mock test form.
     */
    public function edit(MockTest $mockTest): View
    {
        $questions = Question::where('is_active', true)
            ->latest()
            ->get();

        $selectedQuestionIds = $mockTest->questions()
            ->pluck('questions.id')
            ->toArray();

        return view('admin.mock-tests.edit', compact(
            'mockTest',
            'questions',
            'selectedQuestionIds'
        ));
    }

    /**
     * Update mock test and its selected questions.
     */
    public function update(Request $request, MockTest $mockTest): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'exam_category' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'topic' => ['nullable', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'marks_per_question' => ['required', 'numeric', 'min:0'],
            'negative_marks' => ['required', 'numeric', 'min:0'],

            'questions' => ['required', 'array', 'min:1'],
            'questions.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('questions', 'id')
                    ->where(fn($query) => $query->where('is_active', true)),
            ],
        ]);

        DB::transaction(function () use ($validated, $mockTest) {

            $mockTest->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'exam_category' => $validated['exam_category'],
                'subject' => $validated['subject'] ?? null,
                'topic' => $validated['topic'] ?? null,
                'duration_minutes' => $validated['duration_minutes'],
                'marks_per_question' => $validated['marks_per_question'],
                'negative_marks' => $validated['negative_marks'],
                'total_questions' => count($validated['questions']),
                'total_marks' => count($validated['questions'])
                    * (float) $validated['marks_per_question'],
            ]);

            $this->syncQuestions($mockTest, $validated['questions']);
        });

        return redirect()
            ->route('admin.mock-tests.index')
            ->with('success', 'Mock test and questions updated successfully.');
    }

    /**
     * Attach selected questions with order and marks.
     */
    private function syncQuestions(MockTest $mockTest, array $questionIds): void
    {
        $pivotData = [];

        foreach (array_values($questionIds) as $index => $questionId) {
            $pivotData[$questionId] = [
                'question_order' => $index + 1,
                'marks' => $mockTest->marks_per_question,
                'negative_marks' => $mockTest->negative_marks,
            ];
        }

        $mockTest->questions()->sync($pivotData);
    }

    /**
     * Delete mock test.
     */
    public function destroy(MockTest $mockTest): RedirectResponse
    {
        DB::transaction(function () use ($mockTest) {
            $mockTest->questions()->detach();
            $mockTest->delete();
        });

        return redirect()
            ->route('admin.mock-tests.index')
            ->with('success', 'Mock test deleted successfully.');
    }
}
