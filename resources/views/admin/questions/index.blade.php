@extends('layouts.admin')
@section('title', 'Question Bank')
@section('page-heading', 'Question Bank')

@section('content')

<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Question Bank</h3>
            <p class="text-muted mb-0">
                Manage questions for all competitive examinations.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

    <a href="{{ route('admin.questions.import') }}"
       class="btn btn-outline-success">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i>
        Import CSV
    </a>

    <a href="{{ route('admin.questions.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Add Question
    </a>

</div>
    </div>

    {{-- Notifications --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <form method="GET" action="{{ route('admin.questions.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-4 col-md-6">
                        <label class="form-label fw-semibold">Search Question</label>

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control"
                               placeholder="Search question text...">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">Exam Category</label>

                        <select name="exam_category" class="form-select">
                            <option value="">All Exams</option>

                            @foreach([
                                'SSC CGL',
                                'SSC CHSL',
                                'SSC MTS',
                                'SSC CPO',
                                'SSC GD',
                                'SSC Stenographer',
                                'SSC Selection Post',
                                'UPPSC',
                                'RO/ARO',
                                'BPSC',
                                'MPPSC',
                                'RRB NTPC',
                                'RRB Group D',
                                'RRB ALP'
                            ] as $exam)

                                <option value="{{ $exam }}"
                                    @selected(request('exam_category') === $exam)>
                                    {{ $exam }}
                                </option>

                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-semibold">Difficulty</label>

                        <select name="difficulty" class="form-select">
                            <option value="">All Levels</option>
                            <option value="easy" @selected(request('difficulty') === 'easy')>Easy</option>
                            <option value="medium" @selected(request('difficulty') === 'medium')>Medium</option>
                            <option value="hard" @selected(request('difficulty') === 'hard')>Hard</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            Filter
                        </button>

                        <a href="{{ route('admin.questions.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Questions Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">All Questions</h5>

            <span class="badge bg-primary">
                {{ $questions->total() }} Questions
            </span>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Question</th>
                            <th>Exam</th>
                            <th>Subject</th>
                            <th>Difficulty</th>
                            <th>Marks</th>
                            <th>Correct Answer</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($questions as $question)

                            <tr>

                                <td class="ps-3">
                                    {{ $questions->firstItem() + $loop->index }}
                                </td>

                                <td style="min-width:250px; max-width:350px;">
                                    <div class="fw-semibold">
                                        {{ Str::limit($question->question_text, 100) }}
                                    </div>

                                    @if($question->topic)
                                        <small class="text-muted">
                                            Topic: {{ $question->topic }}
                                        </small>
                                    @endif
                                </td>

                                <td>{{ $question->exam_category }}</td>

                                <td>{{ $question->subject }}</td>

                                <td>
                                    @if($question->difficulty === 'easy')
                                        <span class="badge bg-success">Easy</span>
                                    @elseif($question->difficulty === 'medium')
                                        <span class="badge bg-warning text-dark">Medium</span>
                                    @else
                                        <span class="badge bg-danger">Hard</span>
                                    @endif
                                </td>

                                <td>{{ $question->marks }}</td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $question->correct_answer }}
                                    </span>
                                </td>

                                <td>
                                    @if($question->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('admin.questions.edit', $question->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.questions.destroy', $question->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this question?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-5">

                                    <h5 class="text-muted">No Questions Found</h5>

                                    <p class="text-muted">
                                        Your question bank is currently empty.
                                    </p>

                                    <a href="{{ route('admin.questions.create') }}"
                                       class="btn btn-primary">
                                        Add Your First Question
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="card-footer bg-white">
            {{ $questions->links() }}
        </div>

    </div>

</div>

@endsection
