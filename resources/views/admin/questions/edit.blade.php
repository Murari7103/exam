
@extends('layouts.admin')
@section('title', 'Edit Question')
@section('page-heading', 'Edit Question')

@section('content')

<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Question</h3>
            <p class="text-muted mb-0">Update question details and answer information.</p>
        </div>

        <a href="{{ route('admin.questions.index') }}"
           class="btn btn-outline-secondary">
            Back to Questions
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.questions.update', $question->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- Question Information --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Question Information</h5>
            </div>

            <div class="card-body p-4">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Question Text *</label>

                    <textarea name="question_text"
                              rows="4"
                              class="form-control"
                              required>{{ old('question_text', $question->question_text) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Question Image URL</label>

                    <input type="text"
                           name="question_image"
                           value="{{ old('question_image', $question->question_image) }}"
                           class="form-control"
                           placeholder="Optional image path or URL">
                </div>

                <div class="row g-3">

                    @foreach(['a', 'b', 'c', 'd'] as $option)

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Option {{ strtoupper($option) }} *
                            </label>

                            <input type="text"
                                   name="option_{{ $option }}"
                                   value="{{ old('option_'.$option, $question->{'option_'.$option}) }}"
                                   class="form-control"
                                   required>

                        </div>

                    @endforeach

                </div>

                <div class="mt-4">

                    <label class="form-label fw-semibold">Correct Answer *</label>

                    <select name="correct_answer" class="form-select" required>

                        @foreach(['A', 'B', 'C', 'D'] as $option)

                            <option value="{{ $option }}"
                                @selected(old('correct_answer', $question->correct_answer) === $option)>
                                Option {{ $option }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mt-3">

                    <label class="form-label fw-semibold">Explanation</label>

                    <textarea name="explanation"
                              rows="3"
                              class="form-control">{{ old('explanation', $question->explanation) }}</textarea>

                </div>

            </div>
        </div>

        {{-- Classification --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Question Classification</h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Exam Category *</label>

                        <select name="exam_category" class="form-select" required>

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
                                    @selected(old('exam_category', $question->exam_category) === $exam)>
                                    {{ $exam }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Subject *</label>

                        <input type="text"
                               name="subject"
                               value="{{ old('subject', $question->subject) }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Topic</label>

                        <input type="text"
                               name="topic"
                               value="{{ old('topic', $question->topic) }}"
                               class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Difficulty *</label>

                        <select name="difficulty" class="form-select" required>

                            @foreach(['easy', 'medium', 'hard'] as $level)

                                <option value="{{ $level }}"
                                    @selected(old('difficulty', $question->difficulty) === $level)>
                                    {{ ucfirst($level) }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Marks *</label>

                        <input type="number"
                               name="marks"
                               value="{{ old('marks', $question->marks) }}"
                               min="0"
                               step="0.25"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Negative Marks *</label>

                        <input type="number"
                               name="negative_marks"
                               value="{{ old('negative_marks', $question->negative_marks) }}"
                               min="0"
                               step="0.01"
                               class="form-control"
                               required>
                    </div>

                </div>

            </div>
        </div>

        {{-- Question Status --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                <label class="form-label fw-semibold">Question Status</label>

                <select name="is_active" class="form-select">
                    <option value="1"
                        @selected((string) old('is_active', (int) $question->is_active) === '1')>
                        Active
                    </option>

                    <option value="0"
                        @selected((string) old('is_active', (int) $question->is_active) === '0')>
                        Inactive
                    </option>
                </select>

            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('admin.questions.index') }}"
               class="btn btn-light border">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
                Update Question
            </button>

        </div>

    </form>

</div>

@endsection
