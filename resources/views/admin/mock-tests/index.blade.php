
@extends('layouts.admin')

@section('title', 'Manage Mock Tests')
@section('page-heading', 'Mock Test Management')

@section('content')

<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Mock Tests</h3>
            <p class="text-muted mb-0">Create, publish and manage your examination mock tests.</p>
        </div>

        <a href="{{ route('admin.mock-tests.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Create Mock Test
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Status Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center gap-2">

                <span class="fw-semibold me-2">Filter:</span>

                <a href="{{ route('admin.mock-tests.index') }}"
                   class="btn btn-sm {{ !request('status') || request('status') === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    All Tests
                </a>

                <a href="{{ route('admin.mock-tests.index', ['status' => 'published']) }}"
                   class="btn btn-sm {{ request('status') === 'published' ? 'btn-success' : 'btn-outline-success' }}">
                    <i class="bi bi-check-circle me-1"></i> Published
                </a>

                <a href="{{ route('admin.mock-tests.index', ['status' => 'draft']) }}"
                   class="btn btn-sm {{ request('status') === 'draft' ? 'btn-warning' : 'btn-outline-warning' }}">
                    <i class="bi bi-file-earmark me-1"></i> Drafts
                </a>

            </div>
        </div>
    </div>

    {{-- Mock Tests Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Test Title</th>
                            <th>Exam Category</th>
                            <th>Duration</th>
                            <th>Questions</th>
                            <th>Total Marks</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($mockTests as $test)

                            <tr>
                                <td>{{ $mockTests->firstItem() + $loop->index }}</td>

                                <td>
                                    <strong>{{ $test->title }}</strong>

                                    @if($test->published_at)
                                        <div class="small text-muted mt-1">
                                            Published: {{ $test->published_at->format('d M Y, h:i A') }}
                                        </div>
                                    @endif
                                </td>

                                <td>{{ $test->exam_category }}</td>

                                <td>{{ $test->duration_minutes }} min</td>

                                <td>
                                    {{ $test->questions_count ?? $test->total_questions }}
                                </td>

                                <td>{{ $test->total_marks }}</td>

                                {{-- Status --}}
                                <td>
                                    @if($test->is_published)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i> Published
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-file-earmark me-1"></i> Draft
                                        </span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <div class="d-flex flex-wrap gap-2">

                                        {{-- Publish / Unpublish --}}
                                        <form
                                            action="{{ route('admin.mock-tests.toggle-publish', $test->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('{{ $test->is_published ? 'Are you sure you want to unpublish this test? Students will no longer be able to access it.' : 'Publish this test and make it available to students?' }}');"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            @if($test->is_published)
                                                <button type="submit" class="btn btn-sm btn-outline-warning">
                                                    <i class="bi bi-eye-slash me-1"></i> Unpublish
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-globe me-1"></i> Publish
                                                </button>
                                            @endif
                                        </form>

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.mock-tests.edit', $test->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </a>

                                        {{-- Delete --}}
                                        <form
                                            action="{{ route('admin.mock-tests.destroy', $test->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this mock test? This action cannot be undone.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i> Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-clipboard-x fs-1 text-muted"></i>

                                    <h5 class="text-muted mt-3">No Mock Tests Found</h5>

                                    <p class="text-muted mb-3">
                                        @if(request('status') === 'published')
                                            There are no published mock tests.
                                        @elseif(request('status') === 'draft')
                                            There are no draft mock tests.
                                        @else
                                            Start by creating your first mock test.
                                        @endif
                                    </p>

                                    <a href="{{ route('admin.mock-tests.create') }}"
                                       class="btn btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Create Mock Test
                                    </a>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $mockTests->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
