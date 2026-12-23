
@extends('layouts.student')

@section('title', 'Answer Review')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Answer Review</h3>
            <p class="text-muted mb-0">
                {{ $attempt->mockTest->title }}
            </p>
        </div>

        <a href="{{ route('student.results.show', $attempt) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Result
        </a>
    </div>

    {{-- Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Correct</small>
                    <h4 class="fw-bold text-success mb-0">
                        {{ $attempt->correct_answers }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Incorrect</small>
                    <h4 class="fw-bold text-danger mb-0">
                        {{ $attempt->wrong_answers }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Unanswered</small>
                    <h4 class="fw-bold text-secondary mb-0">
                        {{ $attempt->unanswered_questions }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Score</small>
                    <h4 class="fw-bold text-primary mb-0">
                        {{ number_format((float) $attempt->obtained_marks, 2) }}
                        / {{ number_format((float) $attempt->total_marks, 2) }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Questions --}}
    @forelse($questions as $index => $question)

        @php
            $answer = $answers->get($question->id);

            $selectedAnswer = strtoupper($answer?->selected_answer ?? '');
            $correctAnswer = strtoupper($question->correct_answer ?? '');

            $isAttempted = $selectedAnswer !== '';
            $isCorrect = $answer?->is_correct === true;

            $statusClass = !$isAttempted
                ? 'secondary'
                : ($isCorrect ? 'success' : 'danger');

            $statusText = !$isAttempted
                ? 'Not Attempted'
                : ($isCorrect ? 'Correct' : 'Incorrect');

            $options = [
                'A' => $question->option_a,
                'B' => $question->option_b,
                'C' => $question->option_c,
                'D' => $question->option_d,
            ];
        @endphp

        <div class="card border-0 shadow-sm mb-4 review-question"
             id="question-{{ $question->id }}">

            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between gap-2">
                <strong>Question {{ $index + 1 }}</strong>

                <span class="badge bg-{{ $statusClass }}">
                    {{ $statusText }}
                </span>
            </div>

            <div class="card-body p-3 p-md-4">

                {{-- Question Text --}}
                <div class="mb-4">
                    <div class="fw-semibold mb-2">
                        {!! nl2br(e($question->question_text)) !!}
                    </div>

                    @if($question->question_image)
                        <img
                            src="{{ asset('storage/' . $question->question_image) }}"
                            alt="Question image"
                            class="img-fluid rounded mt-2"
                            style="max-height: 300px;"
                        >
                    @endif
                </div>

                {{-- Options --}}
                <div class="d-grid gap-2 mb-4">

                    @foreach($options as $key => $option)

                        @php
                            $isSelected = $selectedAnswer === $key;
                            $isAnswerCorrect = $correctAnswer === $key;

                            $optionClass = '';

                            if ($isAnswerCorrect) {
                                $optionClass = 'border-success bg-success-subtle';
                            } elseif ($isSelected && !$isAnswerCorrect) {
                                $optionClass = 'border-danger bg-danger-subtle';
                            }
                        @endphp

                        <div class="border rounded p-3 {{ $optionClass }}">

                            <div class="d-flex align-items-start gap-2">

                                <strong>{{ $key }}.</strong>

                                <div class="flex-grow-1">
                                    {{ $option }}
                                </div>

                                @if($isAnswerCorrect)
                                    <span class="text-success fw-semibold">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Correct Answer
                                    </span>
                                @elseif($isSelected)
                                    <span class="text-danger fw-semibold">
                                        <i class="bi bi-x-circle-fill"></i>
                                        Your Answer
                                    </span>
                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- Answer Details --}}
                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light h-100">
                            <small class="text-muted d-block mb-1">
                                Your Answer
                            </small>

                            @if($isAttempted)
                                <strong class="{{ $isCorrect ? 'text-success' : 'text-danger' }}">
                                    {{ $selectedAnswer }}.
                                    {{ $options[$selectedAnswer] ?? '' }}
                                </strong>
                            @else
                                <strong class="text-secondary">
                                    Not Attempted
                                </strong>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light h-100">
                            <small class="text-muted d-block mb-1">
                                Correct Answer
                            </small>

                            <strong class="text-success">
                                {{ $correctAnswer }}.
                                {{ $options[$correctAnswer] ?? '' }}
                            </strong>
                        </div>
                    </div>

                </div>

                {{-- Explanation --}}
                @if($question->explanation)
                    <div class="mt-4 p-3 rounded border-start border-4 border-primary bg-light">
                        <h6 class="fw-bold mb-2">
                            <i class="bi bi-lightbulb"></i>
                            Explanation
                        </h6>

                        <div>
                            {!! nl2br(e($question->explanation)) !!}
                        </div>
                    </div>
                @endif

                {{-- Marks --}}
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <small class="text-muted">
                        {{ $answer?->is_marked_for_review ? 'Marked for review' : 'Not marked for review' }}
                    </small>

                    <strong>
                        Marks:
                        <span class="{{ (float) ($answer?->marks_obtained ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format((float) ($answer?->marks_obtained ?? 0), 2) }}
                        </span>
                    </strong>
                </div>

            </div>
        </div>

    @empty

        <div class="alert alert-info">
            No questions are available for this review.
        </div>

    @endforelse

    <div class="text-center mt-4">
        <a href="{{ route('student.results.show', $attempt) }}"
           class="btn btn-primary px-4">
            Back to Result
        </a>
    </div>

</div>
@endsection
