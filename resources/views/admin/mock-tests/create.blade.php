
@extends('layouts.admin')

@section('title', 'Create Mock Test')
@section('page-heading', 'Create Mock Test')

@section('content')

<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Create Mock Test</h3>
            <p class="text-muted mb-0">
                Configure a new examination mock test and assign questions.
            </p>
        </div>

        <a href="{{ route('admin.mock-tests.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Mock Tests
        </a>
    </div>

    <form action="{{ route('admin.mock-tests.store') }}"
          method="POST"
          id="createMockTestForm">

        @csrf

        {{-- ==========================================
             BASIC INFORMATION
        =========================================== --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    Basic Information
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">
                            Test Title *
                        </label>

                        <input type="text"
                               name="title"
                               value="{{ old('title') }}"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="Example: SSC CGL Full Mock Test 01"
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Exam Category *
                        </label>

                        <select name="exam_category"
                                class="form-select @error('exam_category') is-invalid @enderror"
                                required>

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

                        @error('exam_category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Subject
                        </label>

                        <input type="text"
                               name="subject"
                               value="{{ old('subject') }}"
                               class="form-control"
                               placeholder="Example: General Awareness">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Topic
                        </label>

                        <input type="text"
                               name="topic"
                               value="{{ old('topic') }}"
                               class="form-control"
                               placeholder="Example: Indian History">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Description
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  class="form-control"
                                  placeholder="Enter test instructions or description">{{ old('description') }}</textarea>
                    </div>

                </div>

            </div>
        </div>


        {{-- ==========================================
             TEST CONFIGURATION
        =========================================== --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-sliders text-primary me-2"></i>
                    Test Configuration
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Duration (Minutes) *
                        </label>

                        <input type="number"
                               name="duration_minutes"
                               value="{{ old('duration_minutes', 60) }}"
                               min="1"
                               class="form-control @error('duration_minutes') is-invalid @enderror"
                               required>

                        @error('duration_minutes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Marks Per Question *
                        </label>

                        <input type="number"
                               name="marks_per_question"
                               id="marksPerQuestion"
                               value="{{ old('marks_per_question', 1) }}"
                               min="0"
                               step="0.25"
                               class="form-control @error('marks_per_question') is-invalid @enderror"
                               required>

                        @error('marks_per_question')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Negative Marks *
                        </label>

                        <input type="number"
                               name="negative_marks"
                               value="{{ old('negative_marks', 0.25) }}"
                               min="0"
                               step="0.01"
                               class="form-control @error('negative_marks') is-invalid @enderror"
                               required>

                        @error('negative_marks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="alert alert-info mt-4 mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Total questions and total marks are calculated from
                    the questions selected below.
                </div>

            </div>
        </div>


        {{-- ==========================================
             QUESTION BANK
        =========================================== --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <div>
                        <h5 class="mb-1 fw-bold">
                            <i class="bi bi-patch-question text-primary me-2"></i>
                            Select Questions
                        </h5>

                        <small class="text-muted">
                            Select questions from your complete Question Bank.
                        </small>
                    </div>

                    <span class="badge bg-primary fs-6" id="selectedQuestionBadge">
                        0 Selected
                    </span>

                </div>
            </div>

            <div class="card-body p-4">

                {{-- Filters --}}
                <div class="row g-3 mb-4">

                    <div class="col-lg-4">
                        <label class="form-label fw-semibold">
                            Search Question
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text"
                                   id="questionSearch"
                                   class="form-control"
                                   placeholder="Search question text...">
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fw-semibold">
                            Exam Category
                        </label>

                        <select id="filterCategory" class="form-select">
                            <option value="">All Categories</option>

                            @foreach($questions->pluck('exam_category')->filter()->unique()->sort() as $category)
                                <option value="{{ $category }}">
                                    {{ $category }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fw-semibold">
                            Subject
                        </label>

                        <select id="filterSubject" class="form-select">
                            <option value="">All Subjects</option>

                            @foreach($questions->pluck('subject')->filter()->unique()->sort() as $subject)
                                <option value="{{ $subject }}">
                                    {{ $subject }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fw-semibold">
                            Difficulty
                        </label>

                        <select id="filterDifficulty" class="form-select">
                            <option value="">All Levels</option>
                            <option value="easy">Easy</option>
                            <option value="medium">Medium</option>
                            <option value="hard">Hard</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fw-semibold">
                            Topic
                        </label>

                        <select id="filterTopic" class="form-select">
                            <option value="">All Topics</option>

                            @foreach($questions->pluck('topic')->filter()->unique()->sort() as $topic)
                                <option value="{{ $topic }}">
                                    {{ $topic }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>


                {{-- Selection Actions --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                    <div class="text-muted small">
                        Showing <strong id="visibleQuestionCount">{{ $questions->count() }}</strong>
                        of {{ $questions->count() }} questions
                    </div>

                    <div class="d-flex gap-2">

                        <button type="button"
                                class="btn btn-sm btn-outline-primary"
                                id="selectAllQuestions">
                            <i class="bi bi-check2-all"></i>
                            Select All Visible
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-secondary"
                                id="clearQuestionSelection">
                            Clear Selection
                        </button>

                    </div>

                </div>


                {{-- Validation --}}
                @error('questions')
                    <div class="alert alert-danger py-2">
                        {{ $message }}
                    </div>
                @enderror

                @error('questions.*')
                    <div class="alert alert-danger py-2">
                        {{ $message }}
                    </div>
                @enderror


                {{-- Question List --}}
                <div class="question-bank-list">

                    @forelse($questions as $question)

                        <label class="question-bank-item"
                               data-question="{{ strtolower($question->question_text) }}"
                               data-category="{{ strtolower($question->exam_category ?? '') }}"
                               data-subject="{{ strtolower($question->subject ?? '') }}"
                               data-topic="{{ strtolower($question->topic ?? '') }}"
                               data-difficulty="{{ strtolower($question->difficulty ?? '') }}">

                            <div class="question-checkbox">

                                <input type="checkbox"
                                       class="form-check-input question-selector"
                                       name="questions[]"
                                       value="{{ $question->id }}"
                                       @checked(in_array($question->id, old('questions', [])))>

                            </div>

                            <div class="question-details">

                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                                    <div class="question-number">
                                        Question #{{ $question->id }}
                                    </div>

                                    <div class="d-flex flex-wrap gap-1">

                                        @if($question->exam_category)
                                            <span class="badge bg-light text-dark border">
                                                {{ $question->exam_category }}
                                            </span>
                                        @endif

                                        @if($question->difficulty)
                                            <span class="badge
                                                @if($question->difficulty === 'easy') bg-success
                                                @elseif($question->difficulty === 'medium') bg-warning text-dark
                                                @else bg-danger
                                                @endif">
                                                {{ ucfirst($question->difficulty) }}
                                            </span>
                                        @endif

                                    </div>

                                </div>

                                <div class="question-text mt-2">
                                    {{ $question->question_text }}
                                </div>

                                <div class="question-meta mt-2">
                                    <span>
                                        <i class="bi bi-book"></i>
                                        {{ $question->subject ?: 'No Subject' }}
                                    </span>

                                    <span>
                                        <i class="bi bi-collection"></i>
                                        {{ $question->topic ?: 'No Topic' }}
                                    </span>
                                </div>

                            </div>

                        </label>

                    @empty

                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-4 text-muted"></i>

                            <h6 class="fw-bold mt-3">
                                No Questions Available
                            </h6>

                            <p class="text-muted mb-3">
                                Add questions to your Question Bank before creating a mock test.
                            </p>

                            <a href="{{ route('admin.questions.create') }}"
                               class="btn btn-primary">
                                Add New Question
                            </a>
                        </div>

                    @endforelse

                    <div id="noQuestionsFound" class="text-center py-5 d-none">
                        <i class="bi bi-search display-5 text-muted"></i>
                        <h6 class="fw-bold mt-3">No matching questions found</h6>
                        <p class="text-muted mb-0">
                            Try changing your search or filters.
                        </p>
                    </div>

                </div>

                <div class="alert alert-danger mt-3 d-none" id="questionSelectionError">
                    Please select at least one question before creating the mock test.
                </div>

            </div>
        </div>


        {{-- ==========================================
             LIVE TEST SUMMARY
        =========================================== --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-clipboard-data text-primary me-2"></i>
                    Mock Test Summary
                </h5>
            </div>

            <div class="card-body">

                <div class="row g-3 text-center">

                    <div class="col-6 col-md-4">
                        <div class="summary-box">
                            <div class="summary-value" id="summaryQuestions">0</div>
                            <div class="summary-label">Selected Questions</div>
                        </div>
                    </div>

                    <div class="col-6 col-md-4">
                        <div class="summary-box">
                            <div class="summary-value" id="summaryMarks">0</div>
                            <div class="summary-label">Total Marks</div>
                        </div>
                    </div>

                    <div class="col-6 col-md-4">
                        <div class="summary-box">
                            <div class="summary-value" id="summaryDuration">
                                {{ old('duration_minutes', 60) }}
                            </div>
                            <div class="summary-label">Duration (Minutes)</div>
                        </div>
                    </div>

                </div>

            </div>
        </div>


        {{-- Submit --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('admin.mock-tests.index') }}"
               class="btn btn-light border">
                Cancel
            </a>

            <button type="submit"
                    class="btn btn-primary px-4"
                    id="createMockTestButton">

                <i class="bi bi-plus-circle me-1"></i>
                Create Mock Test

            </button>

        </div>

    </form>

</div>


{{-- ==========================================
     PAGE CSS
=========================================== --}}

<style>

    .question-bank-list {
        max-height: 650px;
        overflow-y: auto;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
    }

    .question-bank-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 18px;
        border-bottom: 1px solid #e5e7eb;
        cursor: pointer;
        transition: background .2s ease;
    }

    .question-bank-item:last-child {
        border-bottom: none;
    }

    .question-bank-item:hover {
        background: #f8faff;
    }

    .question-bank-item.selected {
        background: #eef2ff;
        border-left: 3px solid #4f46e5;
    }

    .question-checkbox {
        padding-top: 3px;
    }

    .question-checkbox input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .question-details {
        flex: 1;
        min-width: 0;
    }

    .question-number {
        font-size: 11px;
        font-weight: 700;
        color: #6366f1;
    }

    .question-text {
        font-size: 14px;
        font-weight: 600;
        line-height: 1.6;
        color: #1f2937;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .question-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        font-size: 11px;
        color: #6b7280;
    }

    .summary-box {
        background: #f8fafc;
        padding: 20px 10px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }

    .summary-value {
        font-size: 27px;
        font-weight: 800;
        color: #4f46e5;
    }

    .summary-label {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }

    @media(max-width: 576px) {

        .question-bank-item {
            padding: 13px;
            gap: 10px;
        }

        .question-text {
            font-size: 13px;
        }

        .question-meta {
            gap: 8px;
        }

    }

</style>


{{-- ==========================================
     PAGE JAVASCRIPT
=========================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('questionSearch');

    const categoryFilter = document.getElementById('filterCategory');
    const subjectFilter = document.getElementById('filterSubject');
    const difficultyFilter = document.getElementById('filterDifficulty');
    const topicFilter = document.getElementById('filterTopic');

    const questionItems = Array.from(
        document.querySelectorAll('.question-bank-item')
    );

    const checkboxes = Array.from(
        document.querySelectorAll('.question-selector')
    );

    const selectAllButton = document.getElementById('selectAllQuestions');
    const clearButton = document.getElementById('clearQuestionSelection');

    const selectedBadge = document.getElementById('selectedQuestionBadge');

    const visibleCount = document.getElementById('visibleQuestionCount');
    const noQuestionsFound = document.getElementById('noQuestionsFound');

    const summaryQuestions = document.getElementById('summaryQuestions');
    const summaryMarks = document.getElementById('summaryMarks');
    const summaryDuration = document.getElementById('summaryDuration');

    const marksInput = document.getElementById('marksPerQuestion');
    const durationInput = document.querySelector('[name="duration_minutes"]');

    const form = document.getElementById('createMockTestForm');
    const selectionError = document.getElementById('questionSelectionError');

    function getSelectedQuestions() {
        return checkboxes.filter(checkbox => checkbox.checked);
    }

    function updateSummary() {

        const selected = getSelectedQuestions();

        const count = selected.length;
        const marks = parseFloat(marksInput.value) || 0;

        selectedBadge.textContent = count + ' Selected';

        summaryQuestions.textContent = count;
        summaryMarks.textContent = (count * marks).toFixed(2);

        summaryDuration.textContent = durationInput.value || 0;

        checkboxes.forEach(checkbox => {
            checkbox.closest('.question-bank-item')
                .classList.toggle('selected', checkbox.checked);
        });

        selectionError.classList.add('d-none');

    }

    function filterQuestions() {

        const search = searchInput.value.trim().toLowerCase();

        const category = categoryFilter.value.toLowerCase();
        const subject = subjectFilter.value.toLowerCase();
        const difficulty = difficultyFilter.value.toLowerCase();
        const topic = topicFilter.value.toLowerCase();

        let visible = 0;

        questionItems.forEach(item => {

            const matchesSearch =
                item.dataset.question.includes(search);

            const matchesCategory =
                !category || item.dataset.category === category;

            const matchesSubject =
                !subject || item.dataset.subject === subject;

            const matchesDifficulty =
                !difficulty || item.dataset.difficulty === difficulty;

            const matchesTopic =
                !topic || item.dataset.topic === topic;

            const show =
                matchesSearch &&
                matchesCategory &&
                matchesSubject &&
                matchesDifficulty &&
                matchesTopic;

            item.classList.toggle('d-none', !show);

            if (show) {
                visible++;
            }

        });

        visibleCount.textContent = visible;

        noQuestionsFound.classList.toggle(
            'd-none',
            visible !== 0
        );

    }

    searchInput.addEventListener('input', filterQuestions);

    categoryFilter.addEventListener('change', filterQuestions);
    subjectFilter.addEventListener('change', filterQuestions);
    difficultyFilter.addEventListener('change', filterQuestions);
    topicFilter.addEventListener('change', filterQuestions);

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSummary);
    });

    selectAllButton.addEventListener('click', function () {

        questionItems.forEach(item => {

            if (!item.classList.contains('d-none')) {

                const checkbox = item.querySelector('.question-selector');

                checkbox.checked = true;

            }

        });

        updateSummary();

    });

    clearButton.addEventListener('click', function () {

        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
        });

        updateSummary();

    });

    marksInput.addEventListener('input', updateSummary);
    durationInput.addEventListener('input', updateSummary);

    form.addEventListener('submit', function (event) {

        if (getSelectedQuestions().length === 0) {

            event.preventDefault();

            selectionError.classList.remove('d-none');

            selectionError.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        }

    });

    filterQuestions();
    updateSummary();

});
</script>

@endsection
