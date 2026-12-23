<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MockTest;
use App\Models\TestAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TestAttemptController extends Controller
{
    /**
     * Start a new attempt or resume an unfinished attempt.
     */
    public function start(Request $request, MockTest $mockTest)
    {
        abort_unless($mockTest->is_published, 404);

        $questionsCount = $mockTest->questions()->count();

        if ($questionsCount === 0) {
            return back()->with(
                'error',
                'This mock test does not have any questions yet.'
            );
        }

        $userId = Auth::id();

        $attempt = DB::transaction(function () use (
            $mockTest,
            $userId,
            $questionsCount
        ) {
            MockTest::whereKey($mockTest->id)
                ->lockForUpdate()
                ->firstOrFail();

            $existingAttempt = TestAttempt::where('user_id', $userId)
                ->where('mock_test_id', $mockTest->id)
                ->where('status', 'in_progress')
                ->lockForUpdate()
                ->latest('id')
                ->first();

            if ($existingAttempt) {
                $expiresAt = $existingAttempt->started_at
                    ->copy()
                    ->addMinutes($mockTest->duration_minutes);

                if (now()->greaterThanOrEqualTo($expiresAt)) {
                    // The attempt will be finalized by the submission method.
                    return $existingAttempt;
                }

                return $existingAttempt;
            }

            $attemptNumber = (
                TestAttempt::where('user_id', $userId)
                ->where('mock_test_id', $mockTest->id)
                ->max('attempt_number') ?? 0
            ) + 1;

            return TestAttempt::create([
                'user_id' => $userId,
                'mock_test_id' => $mockTest->id,
                'attempt_number' => $attemptNumber,
                'started_at' => now(),
                'submitted_at' => null,
                'status' => 'in_progress',
                'total_questions' => $questionsCount,
                'attempted_questions' => 0,
                'correct_answers' => 0,
                'wrong_answers' => 0,
                'unanswered_questions' => $questionsCount,
                'total_marks' => 0,
                'obtained_marks' => 0,
                'percentage' => 0,
                'time_taken_seconds' => 0,
            ]);
        });

        return redirect()->route(
            'student.attempts.show',
            $attempt->id
        );
    }


    /**
     * Display the examination interface.
     */
    public function show($attempt)
    {
        $attempt = TestAttempt::with([
            'mockTest.questions',
            'answers',
        ])
            ->where('user_id', Auth::id())
            ->findOrFail($attempt);

        if ($attempt->status !== 'in_progress') {
            return redirect()->route(
                'student.results.show',
                $attempt->id
            );
        }

        $mockTest = $attempt->mockTest;

        $expiresAt = $attempt->started_at
            ->copy()
            ->addMinutes($mockTest->duration_minutes);

        if (now()->greaterThanOrEqualTo($expiresAt)) {
            $this->finalizeAttempt($attempt->id);

            return redirect()->route(
                'student.results.show',
                $attempt->id
            );
        }

        $questions = $mockTest->questions;

        $answers = $attempt->answers->keyBy('question_id');

        $remainingSeconds = max(
            0,
            now()->diffInSeconds($expiresAt, false)
        );

        return view('student.attempts.show', compact(
            'attempt',
            'mockTest',
            'questions',
            'answers',
            'remainingSeconds'
        ));
    }


    /**
     * Save or clear a student's answer and review status.
     */
    public function saveAnswer(Request $request, $attempt)
    {
        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'selected_answer' => ['nullable', 'in:A,B,C,D'],
            'is_marked_for_review' => ['sometimes', 'boolean'],
        ]);

        $attempt = TestAttempt::where('user_id', Auth::id())
            ->findOrFail($attempt);

        return DB::transaction(function () use (
            $attempt,
            $validated
        ) {
            $lockedAttempt = TestAttempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAttempt->status !== 'in_progress') {
                return response()->json([
                    'success' => false,
                    'message' => 'This test has already been submitted.',
                ], 409);
            }

            $mockTest = $lockedAttempt->mockTest;

            $expiresAt = $lockedAttempt->started_at
                ->copy()
                ->addMinutes($mockTest->duration_minutes);

            if (now()->greaterThanOrEqualTo($expiresAt)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Test time has expired.',
                    'expired' => true,
                ], 409);
            }

            $questionExists = $mockTest->questions()
                ->where('questions.id', $validated['question_id'])
                ->exists();

            if (!$questionExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid question for this test.',
                ], 422);
            }

            $answer = $lockedAttempt->answers()->firstOrNew([
                'question_id' => $validated['question_id'],
            ]);

            if (array_key_exists('selected_answer', $validated)) {
                $answer->selected_answer = $validated['selected_answer'];
            }

            if (array_key_exists('is_marked_for_review', $validated)) {
                $answer->is_marked_for_review =
                    $validated['is_marked_for_review'];
            }

            if (!$answer->exists) {
                $answer->is_correct = false;
                $answer->marks_obtained = 0;
                $answer->time_taken_seconds = 0;
            }

            $answer->save();

            return response()->json([
                'success' => true,
                'message' => 'Answer saved successfully.',
                'data' => [
                    'question_id' => $answer->question_id,
                    'selected_answer' => $answer->selected_answer,
                    'is_marked_for_review' => $answer->is_marked_for_review,
                    'answered' => $answer->selected_answer !== null,
                ],
            ]);
        });
    }


    /**
     * Submit the test manually or automatically.
     */
    public function submit(Request $request, $attempt)
    {
        $attempt = TestAttempt::where('user_id', Auth::id())
            ->findOrFail($attempt);

        $this->finalizeAttempt($attempt->id);

        return redirect()->route(
            'student.results.show',
            $attempt->id
        )->with('success', 'Your test has been submitted successfully.');
    }


    /**
     * Calculate and save the final result exactly once.
     */
    private function finalizeAttempt($attemptId)
    {
        return DB::transaction(function () use ($attemptId) {

            $attempt = TestAttempt::whereKey($attemptId)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent duplicate result calculations.
            if ($attempt->status !== 'in_progress') {
                return $attempt;
            }

            $mockTest = $attempt->mockTest;

            $questions = $mockTest->questions()
                ->orderByPivot('question_order')
                ->get();

            $totalQuestions = $questions->count();

            $correctAnswers = 0;
            $wrongAnswers = 0;
            $attemptedQuestions = 0;
            $unansweredQuestions = 0;

            $totalMarks = 0;
            $obtainedMarks = 0;

            foreach ($questions as $question) {

                $answer = $attempt->answers()->firstOrNew([
                    'question_id' => $question->id,
                ]);

                $selectedAnswer = $answer->selected_answer;

                // Get marks from the test-question assignment.
                // Fall back to question defaults and then test defaults.
                $positiveMarks = $question->pivot->marks
                    ?? $question->marks
                    ?? $mockTest->marks_per_question
                    ?? 0;

                $negativeMarks = $question->pivot->negative_marks
                    ?? $question->negative_marks
                    ?? $mockTest->negative_marks
                    ?? 0;

                $positiveMarks = (float) $positiveMarks;
                $negativeMarks = (float) $negativeMarks;

                $totalMarks += $positiveMarks;

                $marksObtained = 0;
                $isCorrect = false;

                if ($selectedAnswer !== null && $selectedAnswer !== '') {

                    $attemptedQuestions++;

                    if (
                        strtoupper(trim($selectedAnswer)) ===
                        strtoupper(trim($question->correct_answer))
                    ) {
                        $correctAnswers++;

                        $isCorrect = true;

                        $marksObtained = $positiveMarks;
                    } else {
                        $wrongAnswers++;

                        $marksObtained = -$negativeMarks;
                    }
                } else {
                    $unansweredQuestions++;
                }

                $obtainedMarks += $marksObtained;

                $answer->is_correct = $isCorrect;
                $answer->marks_obtained = $marksObtained;

                if (!$answer->exists) {
                    $answer->is_marked_for_review = false;
                    $answer->time_taken_seconds = 0;
                }

                $answer->save();
            }

            $startedAt = $attempt->started_at;

            $expiresAt = $startedAt
                ->copy()
                ->addMinutes($mockTest->duration_minutes);

            $currentTime = now();

            $isExpired = $currentTime->greaterThanOrEqualTo($expiresAt);

            $submittedAt = $isExpired
                ? $expiresAt
                : $currentTime;

            $timeTaken = max(
                0,
                $startedAt->diffInSeconds($submittedAt)
            );

            $percentage = $totalMarks > 0
                ? ($obtainedMarks / $totalMarks) * 100
                : 0;

            $attempt->update([
                'status' => $isExpired ? 'expired' : 'submitted',
                'submitted_at' => $submittedAt,
                'total_questions' => $totalQuestions,
                'attempted_questions' => $attemptedQuestions,
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $wrongAnswers,
                'unanswered_questions' => $unansweredQuestions,
                'total_marks' => round($totalMarks, 2),
                'obtained_marks' => round($obtainedMarks, 2),
                'percentage' => round($percentage, 2),
                'time_taken_seconds' => $timeTaken,
            ]);

            return $attempt;
        });
    }


    /**
     * Display the submitted test result.
     */
    public function result($attempt)
    {
        $attempt = TestAttempt::with('mockTest')
            ->where('user_id', Auth::id())
            ->findOrFail($attempt);

        abort_if(
            $attempt->status === 'in_progress',
            403,
            'Please submit your test before viewing the result.'
        );

        return view('student.attempts.result', compact('attempt'));
    }


    /**
     * Display submitted answers for review.
     */ public function review(TestAttempt $attempt)
    {
        $attempt = TestAttempt::where('user_id', auth()->id())
            ->with('mockTest')
            ->findOrFail($attempt->id);

        abort_if($attempt->status === 'in_progress', 403);

        $questions = $attempt->mockTest
            ->questions()
            ->get();

        $answers = $attempt->answers()
            ->with('question')
            ->get()
            ->keyBy('question_id');

        return view('student.attempts.review', compact(
            'attempt',
            'questions',
            'answers'
        ));
    }
}
