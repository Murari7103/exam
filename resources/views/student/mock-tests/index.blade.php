
@extends('layouts.student')

@section('content')

<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1">Mock Tests</h3>
            <p class="text-muted mb-0">
                Prepare for your competitive examinations with practice tests.
            </p>
        </div>

        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            {{ $mockTests->total() }} Tests Available
        </span>
    </div>

    {{-- Exam Categories --}}
    <div class="row g-3 mb-4">

        @foreach([
            ['name' => 'SSC Exams', 'icon' => 'bi-mortarboard', 'category' => 'SSC'],
            ['name' => 'State Exams', 'icon' => 'bi-bank', 'category' => 'State'],
            ['name' => 'Railway Exams', 'icon' => 'bi-train-front', 'category' => 'Railway'],
        ] as $category)

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary-subtle text-primary p-3">
                            <i class="bi {{ $category['icon'] }} fs-4"></i>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-1">{{ $category['name'] }}</h6>
                            <a href="{{ route('student.mock-tests.index', ['exam_category' => $category['category']]) }}"
                               class="text-primary text-decoration-none small">
                                Explore tests →
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

    {{-- Mock Test Cards --}}
    <div class="row g-3">

        @forelse($mockTests as $mockTest)

            <div class="col-xl-4 col-md-6">

                <div class="card border-0 shadow-sm h-100 mock-test-card">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $mockTest->exam_category }}
                            </span>

                            <span class="badge bg-success-subtle text-success">
                                Published
                            </span>
                        </div>

                        <h5 class="fw-bold mb-2">
                            {{ $mockTest->title }}
                        </h5>

                        <p class="text-muted small mb-3">
                            {{ Str::limit($mockTest->description, 110) }}
                        </p>

                        <div class="row g-2 mb-4">

                            <div class="col-6">
                                <div class="bg-light rounded-3 p-2">
                                    <small class="text-muted d-block">Duration</small>
                                    <strong>
                                        {{ $mockTest->duration_minutes }} Minutes
                                    </strong>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="bg-light rounded-3 p-2">
                                    <small class="text-muted d-block">Questions</small>
                                    <strong>
                                        {{ $mockTest->questions()->count() }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="bg-light rounded-3 p-2">
                                    <small class="text-muted d-block">Total Marks</small>
                                    <strong>
                                        {{ number_format((float) $mockTest->total_marks, 2) }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="bg-light rounded-3 p-2">
                                    <small class="text-muted d-block">Negative Marks</small>
                                    <strong>
                                        {{ number_format((float) $mockTest->negative_marks, 2) }}
                                    </strong>
                                </div>
                            </div>

                        </div>

                        <a href="{{ route('student.mock-tests.show', $mockTest->id) }}"
                           class="btn btn-primary w-100">
                            View Test Details
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">

                        <i class="bi bi-journal-x text-muted display-4"></i>

                        <h5 class="fw-bold mt-3">
                            No Mock Tests Available
                        </h5>

                        <p class="text-muted mb-0">
                            New mock tests will appear here once published.
                        </p>

                    </div>
                </div>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $mockTests->links() }}
    </div>

</div>

<style>
    .mock-test-card {
        border-radius: 14px;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .mock-test-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,.08) !important;
    }
</style>

@endsection
