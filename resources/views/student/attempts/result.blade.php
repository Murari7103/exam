
@extends('layouts.student')

@section('content')

<div class="container-fluid px-0">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body text-center p-4 p-lg-5">

            <div class="text-success mb-3">
                <i class="bi bi-check-circle-fill display-3"></i>
            </div>

            <h2 class="fw-bold mb-2">Test Submitted Successfully!</h2>

            <p class="text-muted mb-4">
                {{ $attempt->mockTest->title }}
            </p>

            <h1 class="display-4 fw-bold text-primary">
                {{ number_format((float) $attempt->obtained_marks, 2) }}
                <small class="fs-4 text-muted">
                    / {{ number_format((float) $attempt->total_marks, 2) }}
                </small>
            </h1>

            <p class="text-muted mb-0">Your Final Score</p>

        </div>
    </div>


    <div class="row g-3 mb-4">

        @foreach([
            ['title' => 'Total Questions', 'value' => $attempt->total_questions, 'icon' => 'bi-question-circle', 'color' => 'primary'],
            ['title' => 'Attempted', 'value' => $attempt->attempted_questions, 'icon' => 'bi-pencil-square', 'color' => 'info'],
            ['title' => 'Correct', 'value' => $attempt->correct_answers, 'icon' => 'bi-check-circle', 'color' => 'success'],
            ['title' => 'Incorrect', 'value' => $attempt->wrong_answers, 'icon' => 'bi-x-circle', 'color' => 'danger'],
            ['title' => 'Unanswered', 'value' => $attempt->unanswered_questions, 'icon' => 'bi-dash-circle', 'color' => 'secondary'],
            ['title' => 'Percentage', 'value' => number_format((float) $attempt->percentage, 2) . '%', 'icon' => 'bi-graph-up', 'color' => 'warning'],
        ] as $stat)

            <div class="col-6 col-md-4 col-xl-2">

                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <i class="bi {{ $stat['icon'] }} text-{{ $stat['color'] }} fs-4"></i>

                        <h4 class="fw-bold mt-3 mb-1">
                            {{ $stat['value'] }}
                        </h4>

                        <small class="text-muted">
                            {{ $stat['title'] }}
                        </small>

                    </div>
                </div>

            </div>

        @endforeach

    </div>


    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Test Summary</h5>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Attempt Number</span>
                <strong>{{ $attempt->attempt_number }}</strong>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Time Taken</span>
                <strong>
                    {{ floor($attempt->time_taken_seconds / 60) }}
                    minutes
                    {{ $attempt->time_taken_seconds % 60 }}
                    seconds
                </strong>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Status</span>
                <strong>
                    {{ $attempt->status === 'expired' ? 'Time Expired - Auto Submitted' : 'Submitted' }}
                </strong>
            </div>

            <div class="d-flex justify-content-between">
                <span class="text-muted">Submitted At</span>
                <strong>
                    {{ $attempt->submitted_at?->format('d M Y, h:i A') }}
                </strong>
            </div>

        </div>
    </div>


    <div class="d-flex flex-wrap gap-2">

        <a href="{{ route('student.results.review', $attempt->id) }}"
           class="btn btn-primary">
            <i class="bi bi-eye me-1"></i>
            Review Answers
        </a>

        <a href="{{ route('student.mock-tests.index') }}"
           class="btn btn-outline-secondary">
            Explore More Tests
        </a>

    </div>

</div>

@endsection
