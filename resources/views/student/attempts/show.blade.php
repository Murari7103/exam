
@extends('layouts.student')

@section('content')

<div class="exam-wrapper">

    {{-- Exam Header --}}
    <div class="exam-header card border-0 shadow-sm mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <h5 class="fw-bold mb-1">{{ $mockTest->title }}</h5>
                <small class="text-muted">
                    {{ $mockTest->exam_category }} |
                    {{ $questions->count() }} Questions
                </small>
            </div>

            <div class="timer-box text-center">
                <small class="d-block text-muted">Time Remaining</small>
                <h4 class="fw-bold mb-0 text-danger" id="examTimer">--:--</h4>
            </div>

            <button type="button"
                    class="btn btn-danger"
                    id="submitTestButton">
                <i class="bi bi-check-circle me-1"></i>
                Submit Test
            </button>

        </div>
    </div>


    {{-- Main Examination Area --}}
    <div class="row g-3">

        {{-- Question Section --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm exam-question-card">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h6 class="fw-bold mb-0">
                            Question
                            <span id="currentQuestionNumber">1</span>
                            of {{ $questions->count() }}
                        </h6>

                        <span class="badge bg-primary-subtle text-primary">
                            {{ ucfirst($questions->first()?->difficulty ?? 'Medium') }}
                        </span>

                    </div>


                    {{-- Questions --}}
                    <div id="questionContainer">

                        @foreach($questions as $index => $question)

                            @php
                                $savedAnswer = $answers->get($question->id);
                            @endphp

                            <div class="question-item"
                                 data-question-id="{{ $question->id }}"
                                 data-index="{{ $index }}"
                                 style="{{ $index === 0 ? '' : 'display:none;' }}">

                                <div class="question-text mb-4">
                                    {!! nl2br(e($question->question_text)) !!}
                                </div>

                                @if($question->question_image)
                                    <div class="mb-4">
                                        <img
                                            src="{{ asset('storage/' . $question->question_image) }}"
                                            class="img-fluid rounded question-image"
                                            alt="Question image">
                                    </div>
                                @endif


                                {{-- Answer Options --}}
                                <div class="answer-options">

                                    @foreach(['A', 'B', 'C', 'D'] as $option)

                                        @php
                                            $column = 'option_' . strtolower($option);
                                        @endphp

                                        <label class="answer-option">

                                            <input
                                                type="radio"
                                                name="question_{{ $question->id }}"
                                                value="{{ $option }}"
                                                {{ $savedAnswer?->selected_answer === $option ? 'checked' : '' }}>

                                            <span class="option-letter">
                                                {{ $option }}
                                            </span>

                                            <span class="option-text">
                                                {{ $question->$column }}
                                            </span>

                                        </label>

                                    @endforeach

                                </div>

                            </div>

                        @endforeach

                    </div>


                    {{-- Question Controls --}}
                    <div class="d-flex flex-wrap justify-content-between gap-2 mt-5">

                        <button type="button"
                                class="btn btn-outline-secondary"
                                id="previousQuestion">

                            <i class="bi bi-arrow-left me-1"></i>
                            Previous

                        </button>


                        <div class="d-flex flex-wrap gap-2">

                            <button type="button"
                                    class="btn btn-outline-warning"
                                    id="markReview">

                                <i class="bi bi-bookmark me-1"></i>
                                Mark for Review

                            </button>

                            <button type="button"
                                    class="btn btn-outline-danger"
                                    id="clearResponse">

                                <i class="bi bi-x-circle me-1"></i>
                                Clear Response

                            </button>

                            <button type="button"
                                    class="btn btn-primary"
                                    id="nextQuestion">

                                Save & Next
                                <i class="bi bi-arrow-right ms-1"></i>

                            </button>

                        </div>

                    </div>


                    {{-- Save Status --}}
                    <div class="small mt-3"
                         id="saveStatus"
                         aria-live="polite">

                        Your answers are saved automatically.

                    </div>

                </div>

            </div>

        </div>


        {{-- Question Palette --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3">
                        Question Navigation
                    </h6>


                    <div class="question-palette">

                        @foreach($questions as $index => $question)

                            @php
                                $savedAnswer = $answers->get($question->id);

                                $paletteStatus = $savedAnswer?->is_marked_for_review
                                    ? 'review'
                                    : ($savedAnswer?->selected_answer
                                        ? 'answered'
                                        : 'not-answered');
                            @endphp

                            <button
                                type="button"
                                class="palette-button {{ $paletteStatus }} {{ $index === 0 ? 'active' : '' }}"
                                data-index="{{ $index }}"
                                aria-label="Go to question {{ $index + 1 }}">

                                {{ $index + 1 }}

                            </button>

                        @endforeach

                    </div>


                    <hr>


                    {{-- Palette Legend --}}
                    <div class="palette-legend">

                        <div>
                            <span class="legend-box answered"></span>
                            Answered
                        </div>

                        <div>
                            <span class="legend-box not-answered"></span>
                            Not Answered
                        </div>

                        <div>
                            <span class="legend-box review"></span>
                            Marked for Review
                        </div>

                        <div>
                            <span class="legend-box current"></span>
                            Current Question
                        </div>

                    </div>


                    <hr>


                    {{-- Test Summary --}}
                    <div class="small text-muted">

                        <div class="d-flex justify-content-between mb-2">
                            Total Questions
                            <strong>{{ $questions->count() }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            Attempt Number
                            <strong>{{ $attempt->attempt_number }}</strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            Test Duration
                            <strong>{{ $mockTest->duration_minutes }} Minutes</strong>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- Submission Form --}}
<form method="POST"
      action="{{ route('student.attempts.submit', $attempt->id) }}"
      id="submitTestForm"
      class="d-none">

    @csrf

</form>


{{-- Examination CSS --}}
<style>

.exam-wrapper {
    padding-bottom: 30px;
}

.exam-header {
    border-radius: 14px;
}

.exam-question-card {
    border-radius: 14px;
}

.timer-box {
    min-width: 130px;
}

.timer-box h4 {
    font-variant-numeric: tabular-nums;
}

.question-text {
    font-size: 17px;
    font-weight: 500;
    line-height: 1.8;
    color: #252b36;
}

.question-image {
    max-height: 350px;
    object-fit: contain;
}

.answer-option {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    border: 1px solid #e5e7eb;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 12px;
    cursor: pointer;
    transition: .2s ease;
}

.answer-option:hover {
    border-color: #0d6efd;
    background: #f8faff;
}

.answer-option:has(input:checked) {
    border-color: #0d6efd;
    background: #eff6ff;
}

.answer-option input {
    margin-top: 5px;
    flex-shrink: 0;
}

.option-letter {
    font-weight: 700;
    min-width: 25px;
}

.option-text {
    line-height: 1.6;
}

.question-palette {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 10px;
}

.palette-button {
    height: 42px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #f8f9fa;
    font-weight: 600;
    transition: .2s ease;
}

.palette-button.answered,
.legend-box.answered {
    background: #198754;
    border-color: #198754;
    color: white;
}

.palette-button.not-answered,
.legend-box.not-answered {
    background: #e9ecef;
    border-color: #dee2e6;
    color: #333;
}

.palette-button.review,
.legend-box.review {
    background: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

.palette-button.active {
    outline: 3px solid #0d6efd;
    outline-offset: 2px;
}

.palette-legend {
    display: grid;
    gap: 12px;
    font-size: 13px;
}

.palette-legend > div {
    display: flex;
    align-items: center;
    gap: 10px;
}

.legend-box {
    width: 17px;
    height: 17px;
    display: inline-block;
    border-radius: 4px;
    flex-shrink: 0;
}

#saveStatus {
    min-height: 20px;
}

@media(max-width: 767px) {

    .question-palette {
        grid-template-columns: repeat(6, 1fr);
    }

    .exam-header .btn {
        width: 100%;
    }

    .answer-option {
        padding: 12px;
    }

}

</style>


{{-- Examination JavaScript --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    const questions = [
        ...document.querySelectorAll('.question-item')
    ];

    const paletteButtons = [
        ...document.querySelectorAll('.palette-button')
    ];

    const submitForm = document.getElementById('submitTestForm');
    const submitButton = document.getElementById('submitTestButton');

    let currentIndex = 0;
    let remainingSeconds = {{ (int) $remainingSeconds }};
    let isSubmitting = false;

    const timer = document.getElementById('examTimer');


    // ----------------------------------------
    // TIMER
    // ----------------------------------------

    function submitTest() {

        if (isSubmitting) {
            return;
        }

        isSubmitting = true;

        submitButton.disabled = true;

        submitButton.textContent = 'Submitting...';

        submitForm.requestSubmit();
    }


    function updateTimer() {

        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = remainingSeconds % 60;

        timer.textContent =
            String(minutes).padStart(2, '0') +
            ':' +
            String(seconds).padStart(2, '0');

        if (remainingSeconds <= 0) {

            clearInterval(timerInterval);

            submitTest();

            return;
        }

        remainingSeconds--;

    }


    updateTimer();

    const timerInterval = setInterval(updateTimer, 1000);


    // ----------------------------------------
    // QUESTION NAVIGATION
    // ----------------------------------------

    function showQuestion(index) {

        currentIndex = Math.max(
            0,
            Math.min(index, questions.length - 1)
        );

        questions.forEach((question, i) => {

            question.style.display =
                i === currentIndex ? '' : 'none';

        });

        paletteButtons.forEach((button, i) => {

            button.classList.toggle(
                'active',
                i === currentIndex
            );

        });

        document.getElementById(
            'currentQuestionNumber'
        ).textContent = currentIndex + 1;

        document.getElementById(
            'previousQuestion'
        ).disabled = currentIndex === 0;

        document.getElementById(
            'nextQuestion'
        ).textContent =
            currentIndex === questions.length - 1
                ? 'Save'
                : 'Save & Next';

    }


    // ----------------------------------------
    // SAVE STATUS
    // ----------------------------------------

    function saveStatus(message, isError = false) {

        const status = document.getElementById('saveStatus');

        status.textContent = message;

        status.className =
            'small mt-3 ' +
            (isError ? 'text-danger' : 'text-success');

    }


    // ----------------------------------------
    // SAVE ANSWER
    // ----------------------------------------

    async function saveAnswer(questionElement, extraData = {}) {

        const questionId = questionElement.dataset.questionId;

        const selected = questionElement.querySelector(
            'input[type="radio"]:checked'
        );

        const token = submitForm.querySelector(
            'input[name="_token"]'
        ).value;

        const payload = {
            question_id: questionId,
            selected_answer: selected ? selected.value : null,
            ...extraData
        };

        saveStatus('Saving answer...');

        const response = await fetch(
            "{{ route('student.attempts.answer', $attempt->id) }}",
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },

                body: JSON.stringify(payload)
            }
        );

        const result = await response.json();

        if (!response.ok) {

            if (result.expired) {
                submitTest();
            }

            throw new Error(
                result.message || 'Unable to save answer.'
            );

        }

        const button = paletteButtons[
            Number(questionElement.dataset.index)
        ];

        button.classList.toggle(
            'answered',
            result.data.answered
        );

        button.classList.toggle(
            'not-answered',
            !result.data.answered
        );

        button.classList.toggle(
            'review',
            result.data.is_marked_for_review
        );

        if (result.data.is_marked_for_review) {

            button.classList.remove('answered', 'not-answered');

        }

        saveStatus('Answer saved successfully.');

        return result;

    }


    // ----------------------------------------
    // AUTOMATIC ANSWER SAVING
    // ----------------------------------------

    document.querySelectorAll(
        '.answer-option input[type="radio"]'
    ).forEach(input => {

        input.addEventListener('change', async function () {

            const questionElement = this.closest('.question-item');

            try {

                await saveAnswer(questionElement);

            } catch (error) {

                saveStatus(error.message, true);

            }

        });

    });


    // ----------------------------------------
    // NEXT QUESTION
    // ----------------------------------------

    document.getElementById(
        'nextQuestion'
    ).addEventListener('click', async function () {

        try {

            await saveAnswer(questions[currentIndex]);

            if (currentIndex < questions.length - 1) {

                showQuestion(currentIndex + 1);

            }

        } catch (error) {

            saveStatus(error.message, true);

        }

    });


    // ----------------------------------------
    // PREVIOUS QUESTION
    // ----------------------------------------

    document.getElementById(
        'previousQuestion'
    ).addEventListener('click', async function () {

        try {

            await saveAnswer(questions[currentIndex]);

            showQuestion(currentIndex - 1);

        } catch (error) {

            saveStatus(error.message, true);

        }

    });


    // ----------------------------------------
    // QUESTION PALETTE
    // ----------------------------------------

    paletteButtons.forEach(button => {

        button.addEventListener('click', async function () {

            const targetIndex = Number(this.dataset.index);

            if (targetIndex === currentIndex) {
                return;
            }

            try {

                await saveAnswer(questions[currentIndex]);

                showQuestion(targetIndex);

            } catch (error) {

                saveStatus(error.message, true);

            }

        });

    });


    // ----------------------------------------
    // CLEAR RESPONSE
    // ----------------------------------------

    document.getElementById(
        'clearResponse'
    ).addEventListener('click', async function () {

        const questionElement = questions[currentIndex];

        questionElement.querySelectorAll(
            'input[type="radio"]'
        ).forEach(input => {

            input.checked = false;

        });

        try {

            await saveAnswer(questionElement);

            saveStatus('Response cleared successfully.');

        } catch (error) {

            saveStatus(error.message, true);

        }

    });


    // ----------------------------------------
    // MARK / UNMARK FOR REVIEW
    // ----------------------------------------

    document.getElementById(
        'markReview'
    ).addEventListener('click', async function () {

        const questionElement = questions[currentIndex];

        const button = paletteButtons[currentIndex];

        const isCurrentlyMarked =
            button.classList.contains('review');

        try {

            const result = await saveAnswer(
                questionElement,
                {
                    is_marked_for_review: !isCurrentlyMarked
                }
            );

            if (result.data.is_marked_for_review) {

                saveStatus('Question marked for review.');

            } else {

                saveStatus('Review mark removed.');

            }

            if (currentIndex < questions.length - 1) {

                showQuestion(currentIndex + 1);

            }

        } catch (error) {

            saveStatus(error.message, true);

        }

    });


    // ----------------------------------------
    // MANUAL SUBMISSION
    // ----------------------------------------

    submitButton.addEventListener('click', function () {

        if (isSubmitting) {
            return;
        }

        const confirmed = confirm(
            'Are you sure you want to submit your test? You cannot change your answers after submission.'
        );

        if (confirmed) {

            clearInterval(timerInterval);

            submitTest();

        }

    });


    // ----------------------------------------
    // INITIALIZE
    // ----------------------------------------

    showQuestion(0);

});

</script>

@endsection
