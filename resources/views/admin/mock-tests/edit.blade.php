
@extends('layouts.admin')

@section('title', 'Edit Mock Test')
@section('page-heading', 'Edit Mock Test')

@section('content')

<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Mock Test</h3>
            <p class="text-muted mb-0">Update your examination mock test details.</p>
        </div>

        <a href="{{ route('admin.mock-tests.index') }}"
           class="btn btn-outline-secondary">
            Back to Mock Tests
        </a>
    </div>

    <form action="{{ route('admin.mock-tests.update', $mockTest->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Basic Information</h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Test Title *</label>

                        <input type="text"
                               name="title"
                               value="{{ old('title', $mockTest->title) }}"
                               class="form-control @error('title') is-invalid @enderror"
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Exam Category *</label>

                        <select name="exam_category"
                                class="form-select @error('exam_category') is-invalid @enderror"
                                required>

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
                                    @selected(old('exam_category', $mockTest->exam_category) === $exam)>
                                    {{ $exam }}
                                </option>

                            @endforeach

                        </select>

                        @error('exam_category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Subject</label>

                        <input type="text"
                               name="subject"
                               value="{{ old('subject', $mockTest->subject) }}"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Topic</label>

                        <input type="text"
                               name="topic"
                               value="{{ old('topic', $mockTest->topic) }}"
                               class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>

                        <textarea name="description"
                                  rows="4"
                                  class="form-control">{{ old('description', $mockTest->description) }}</textarea>
                    </div>

                </div>

            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Test Configuration</h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Duration (Minutes) *</label>

                        <input type="number"
                               name="duration_minutes"
                               value="{{ old('duration_minutes', $mockTest->duration_minutes) }}"
                               min="1"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Marks Per Question *</label>

                        <input type="number"
                               name="marks_per_question"
                               value="{{ old('marks_per_question', $mockTest->marks_per_question) }}"
                               min="0"
                               step="0.25"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Negative Marks *</label>

                        <input type="number"
                               name="negative_marks"
                               value="{{ old('negative_marks', $mockTest->negative_marks) }}"
                               min="0"
                               step="0.01"
                               class="form-control"
                               required>
                    </div>

                </div>

                <div class="alert alert-info mt-4 mb-0">
                    Questions and total marks are managed through the question assignment section.
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('admin.mock-tests.index') }}"
               class="btn btn-light border">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
                Update Mock Test
            </button>

        </div>

    </form>

</div>

@endsection
