@extends('layouts.app-layout')
@section('title', '| Bulk Imports')

@php
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
<div class="container-fluid p-4">
    <h3 class="text-dark mb-4">Bulk Data Imports</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{-- FIX: Use {!! !!} to render the HTML tags from the error message --}}
            {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary"><i class="bi bi-cloud-upload-fill me-2"></i>Upload Import File</h6>
        </div>
        <div class="card-body p-4">
            <p class="text-muted">Upload a file to bulk import data into the system. The import will be processed securely in the background. Please follow the template instructions below carefully.</p>

            <div id="validationAlertContainer" class="mb-3"></div>

            <form action="{{ route($routeNamePrefix . 'imports.store') }}" method="POST" enctype="multipart/form-data" id="importForm" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-lg-5">
                        <label for="import_type" class="form-label">1. Select Type of Import</label>
                        {{-- FIX: Use the old() helper to remember the previous selection --}}
                        <select name="import_type" id="import_type" class="form-select" required>
                            <option value="" disabled {{ old('import_type') ? '' : 'selected' }}>Choose an option...</option>
                            <option value="books" {{ old('import_type') == 'books' ? 'selected' : '' }}>Books (with Images)</option>
                            <option value="members" {{ old('import_type') == 'members' ? 'selected' : '' }}>Members</option>
                        </select>
                    </div>
                    <div class="col-lg-7">
                        <label for="import_file" class="form-label">2. Select File to Upload</label>
                        <input type="file" name="import_file" id="import_file" class="form-control" required>
                        <small class="form-text text-muted" id="fileHelpText">Please select a ZIP file for book imports or a CSV file for member imports.</small>
                    </div>
                </div>

                <div class="mt-4 border-top pt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-gear-fill me-1"></i> Start Import Process
                    </button>
                </div>
            </form>
        </div>
            <div class="card-footer bg-light p-4">
                <h6 class="mb-2"><i class="bi bi-info-circle-fill me-2"></i>Instructions & Templates</h6>
                <div id="instructionsBooks" class="d-none">
                    <p class="small text-muted mb-2">For book imports, please create a <strong>.zip</strong> file
                        containing:</p>
                    <ol class="small text-muted">
                        <li>A CSV file named exactly `<strong>books.csv</strong>`.</li>
                        <li>A folder named exactly `<strong>images</strong>` containing all the cover image files.</li>
                        <li>The `cover_image` column in the CSV must match the exact filename in the `images` folder
                            (e.g.,`cover1.jpg`).</li>
                    </ol>
                </div>
                <div id="instructionsMembers" class="d-none">
                    <p class="small text-muted mb-2">For member imports, please upload a single <strong>.csv</strong> file.
                        The first row must contain the headers exactly as shown in the template.</p>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <a href="/templates/books_template.csv" download class="btn btn-sm btn-outline-secondary"><i
                            class="bi bi-file-earmark-spreadsheet me-1"></i>Download Books Template</a>
                    <a href="/templates/members_template.csv" download class="btn btn-sm btn-outline-secondary"><i
                            class="bi bi-file-earmark-person me-1"></i>Download Members Template</a>
                </div>
            </div>
        </div>
    </div>
@endsection