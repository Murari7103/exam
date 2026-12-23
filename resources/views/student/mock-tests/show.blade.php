
@extends('layouts.student')

@section('content')

<div class="container-fluid px-0">

    {{-- Breadcrumb --}}
    <div class="mb-4">
        <a href="{{ route('student.mock-tests.index') }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Mock Tests
        </a>
    </div>

    {{-- Test Header --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 p-lg-5">

            <div class="d-flex flex-wrap justify-content-between gap-3 mb-3">
                <span class="badge bg-primary-subtle text-primary px-3 py-2">
                    {{ $mockTest->exam_category }}
                </span>

                <span class="badge bg-success-subtle text-success px-3 py-2">
                    <i class="bi bi-check-circle me-1"></i>
                    Published
                </span>
            </div>

            <h2 class="fw-bold mb-2">
                {{ $mockTest->title }}
            </h2>

            <p class="text-muted mb-4">
                {{ $mockTest->description ?: 'Practice this mock test to evaluate your preparation.' }}
            </p>

            <div class="row g-3">

                <div class="col-6 col-lg-3">
                    <div class="bg-light rounded-3 p-3 h-100">
                        <i class="bi bi-clock text-primary fs-4"></i>
                        <div class="small text-muted mt-2">Duration</div>
                        <h5 class="fw-bold mb-0">
                            {{ $mockTest->duration_minutes }} Minutes
                        </h5>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="bg-light rounded-3 p-3 h-100">
                        <i class="bi bi-question-circle text-primary fs-4"></i>
                        <div class="small text-muted mt-2">Questions</div>
                        <h5 class="fw-bold mb-0">
                            {{ $mockTest->questions_count }}
                        </h5>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="bg-light rounded-3 p-3 h-100">
                        <i class="bi bi-award text-primary fs-4"></i>
                        <div class="small text-muted mt-2">Total Marks</div>
                        <h5 class="fw-bold mb-0">
                            {{ number_format((float) $mockTest->total_marks, 2) }}
                        </h5>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="bg-light rounded-3 p-3 h-100">
                        <i class="bi bi-dash-circle text-danger fs-4"></i>
                        <div class="small text-muted mt-2">Negative Marks</div>
                        <h5 class="fw-bold mb-0">
                            {{ number_format((float) $mockTest->negative_marks, 2) }}
                        </h5>
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- Instructions --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-info-circle text-primary me-2"></i>
                General Instructions
            </h5>

            <ol class="test-instructions ps-3 mb-0">

                <li>
                    The test duration is
                    <strong>{{ $mockTest->duration_minutes }} minutes</strong>.
                </li>

                <li>
                    There are
                    <strong>{{ $mockTest->questions_count }} questions</strong>
                    in this mock test.
                </li>

                <li>
                    Each question carries
                    <strong>{{ number_format((float) $mockTest->marks_per_question, 2) }} marks</strong>
                    unless a different mark value is assigned to that question.
                </li>

                <li>
                    Negative marking is
                    <strong>{{ number_format((float) $mockTest->negative_marks, 2) }} marks</strong>
                    for each incorrect answer, unless overridden for an individual question.
                </li>

                <li>
                    The countdown timer starts immediately after you start the test.
                </li>

                <li>
                    Your answers are saved as you progress through the test.
                </li>

                <li>
                    The test will be automatically submitted when the timer reaches zero.
                </li>

                <li>
                    You can submit the test manually before the time expires.
                </li>

                <li>
                    Once submitted, you cannot change your answers.
                </li>

            </ol>

        </div>

    </div>

    {{-- Confirmation and Start --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <div class="form-check mb-4">
                <input class="form-check-input"
                       type="checkbox"
                       id="agreeInstructions">

                <label class="form-check-label" for="agreeInstructions">
                    I have read and understood all the instructions.
                </label>
            </div>

            <form action="{{ route('student.mock-tests.start', $mockTest->id) }}"
                  method="POST"
                  id="startTestForm">

                @csrf

                <button type="submit"
                        class="btn btn-primary btn-lg w-100"
                        id="startTestButton"
                        disabled>

                    <i class="bi bi-play-circle me-2"></i>
                    Start Test Now

                </button>

            </form>

            <p class="text-muted small text-center mt-3 mb-0">
                Make sure you have a stable internet connection before starting.
            </p>

        </div>

    </div>

</div>

<style>
    .test-instructions li {
        margin-bottom: 16px;
        padding-left: 8px;
        color: #555;
        line-height: 1.7;
    }

    #startTestButton:disabled {
        opacity: .5;
        cursor: not-allowed;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const checkbox = document.getElementById('agreeInstructions');
        const button = document.getElementById('startTestButton');

        checkbox.addEventListener('change', function () {
            button.disabled = !this.checked;
        });

        document.getElementById('startTestForm')
            .addEventListener('submit', function (event) {

                if (!checkbox.checked) {
                    event.preventDefault();
                    alert('Please accept the test instructions first.');
                }

            });

    });
</script>

@endsection
