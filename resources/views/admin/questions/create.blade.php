
@extends('layouts.admin')

@section('title', 'Add Question')
@section('page-heading', 'Add Question')

@section('content')

<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Add New Question</h3>
            <p class="text-muted mb-0">Add a question to your examination question bank.</p>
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

    <form action="{{ route('admin.questions.store') }}" method="POST">
        @csrf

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
                              placeholder="Enter your question here..."
                              required>{{ old('question_text') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Question Image URL</label>

                    <input type="text"
                           name="question_image"
                           value="{{ old('question_image') }}"
                           class="form-control"
                           placeholder="Optional image path or URL">
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Option A *</label>
                        <input type="text"
                               name="option_a"
                               value="{{ old('option_a') }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Option B *</label>
                        <input type="text"
                               name="option_b"
                               value="{{ old('option_b') }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Option C *</label>
                        <input type="text"
                               name="option_c"
                               value="{{ old('option_c') }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Option D *</label>
                        <input type="text"
                               name="option_d"
                               value="{{ old('option_d') }}"
                               class="form-control"
                               required>
                    </div>

                </div>

                <div class="mt-4">
                    <label class="form-label fw-semibold">Correct Answer *</label>

                    <select name="correct_answer" class="form-select" required>
                        <option value="">Select Correct Answer</option>

                        @foreach(['A', 'B', 'C', 'D'] as $option)
                            <option value="{{ $option }}"
                                @selected(old('correct_answer') === $option)>
                                Option {{ $option }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mt-3">
                    <label class="form-label fw-semibold">Explanation</label>

                    <textarea name="explanation"
                              rows="3"
                              class="form-control"
                              placeholder="Explain why this answer is correct...">{{ old('explanation') }}</textarea>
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
                            <option value="">Select Exam</option>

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
                                    @selected(old('exam_category') === $exam)>
                                    {{ $exam }}
                                </option>

                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Subject *</label>

                        <input type="text"
                               name="subject"
                               value="{{ old('subject') }}"
                               class="form-control"
                               placeholder="Example: General Awareness"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Topic</label>

                        <input type="text"
                               name="topic"
                               value="{{ old('topic') }}"
                               class="form-control"
                               placeholder="Example: Indian History">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Difficulty *</label>

                        <select name="difficulty" class="form-select" required>
                            <option value="easy" @selected(old('difficulty') === 'easy')>Easy</option>
                            <option value="medium" @selected(old('difficulty', 'medium') === 'medium')>Medium</option>
                            <option value="hard" @selected(old('difficulty') === 'hard')>Hard</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Marks *</label>

                        <input type="number"
                               name="marks"
                               value="{{ old('marks', 1) }}"
                               min="0"
                               step="0.25"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Negative Marks *</label>

                        <input type="number"
                               name="negative_marks"
                               value="{{ old('negative_marks', 0.25) }}"
                               min="0"
                               step="0.01"
                               class="form-control"
                               required>
                    </div>

                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('admin.questions.index') }}"
               class="btn btn-light border">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
                Save Question
            </button>

        </div>

    </form>

</div>

@endsection
