
@extends('layouts.admin')

@section('title', 'Import Questions')
@section('page-heading', 'CSV Question Import')

@section('content')

<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Import Questions</h3>
            <p class="text-muted mb-0">Upload multiple questions using a CSV file.</p>
        </div>

        <a href="{{ route('admin.questions.index') }}"
           class="btn btn-outline-secondary">
            Back to Question Bank
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('import_report'))
        @php $report = session('import_report'); @endphp

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Import Summary</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <h3 class="text-success">{{ $report['imported'] }}</h3>
                            <span>Imported</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <h3 class="text-warning">{{ $report['duplicates'] }}</h3>
                            <span>Duplicates</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <h3 class="text-danger">{{ $report['invalid'] }}</h3>
                            <span>Invalid Rows</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <h3 class="text-danger">{{ $report['failed'] }}</h3>
                            <span>Failed</span>
                        </div>
                    </div>

                </div>

                @if(count($report['errors']))
                    <hr>

                    <h6 class="fw-bold">Import Issues</h6>

                    <div class="bg-light rounded p-3"
                         style="max-height:300px; overflow-y:auto;">

                        @foreach($report['errors'] as $error)
                            <div class="small mb-2">
                                <icon name="alert-circle" size="xs" color="danger"/>
                                {{ $error }}
                            </div>
                        @endforeach

                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-7">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Upload CSV File</h5>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('admin.questions.import.process') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="border rounded p-4 text-center mb-3">

                            <div class="mb-3">
                                <icon name="file-spreadsheet"
                                      size="3xl"
                                      color="success"/>
                            </div>

                            <h6 class="fw-bold">Select your CSV file</h6>

                            <p class="text-muted small">
                                Accepted format: CSV. Maximum size: 10 MB.
                            </p>

                            <input type="file"
                                   name="csv_file"
                                   class="form-control"
                                   accept=".csv,.txt"
                                   required>

                            @error('csv_file')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">
                            <icon name="upload" size="sm"/>
                            Import Questions
                        </button>

                    </form>

                </div>
            </div>

        </div>

        <div class="col-lg-5">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">CSV Instructions</h5>
                </div>

                <div class="card-body">

                    <ol class="ps-3 mb-4">
                        <li class="mb-2">Download the official CSV template.</li>
                        <li class="mb-2">Enter your questions and four options.</li>
                        <li class="mb-2">Set the correct answer as A, B, C or D.</li>
                        <li class="mb-2">Use easy, medium or hard for difficulty.</li>
                        <li class="mb-2">Save the file in CSV UTF-8 format.</li>
                        <li>Upload the completed file here.</li>
                    </ol>

                    <a href="{{ route('admin.questions.download-template') }}"
                       class="btn btn-outline-primary w-100">
                        <icon name="download" size="sm"/>
                        Download CSV Template
                    </a>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection
