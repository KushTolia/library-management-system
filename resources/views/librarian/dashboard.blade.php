@extends('layouts.app-layout')
@section('title', '| Librarian Dashboard')

@section('content')
<div class="container-fluid p-4">
    <h3 class="text-dark mb-4">Librarian Dashboard</h3>

    {{-- Dynamic & Clickable Stats Cards --}}
    <div class="row">
        <div class="col-md-6 col-xl-3 mb-4">
            <a href="{{ route('librarian.books.index') }}" class="text-decoration-none interactive-card-link">
                <div class="card shadow border-start-primary py-2 h-100">
                    <div class="card-body">
                        <div class="row align-items-center no-gutters">
                            <div class="col me-2">
                                <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span>Total Books</span></div>
                                <div class="text-dark fw-bold h5 mb-0"><span>{{ $stats['total_books'] }}</span></div>
                            </div>
                            <div class="col-auto"><i class="bi bi-book-half fs-2 text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3 mb-4">
            <a href="{{ route('librarian.members.index') }}" class="text-decoration-none interactive-card-link">
                <div class="card shadow border-start-success py-2 h-100">
                    <div class="card-body">
                        <div class="row align-items-center no-gutters">
                            <div class="col me-2">
                                <div class="text-uppercase text-success fw-bold text-xs mb-1"><span>Total Members</span></div>
                                <div class="text-dark fw-bold h5 mb-0"><span>{{ $stats['total_members'] }}</span></div>
                            </div>
                            <div class="col-auto"><i class="bi bi-people-fill fs-2 text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3 mb-4">
            <a href="{{ route('librarian.borrowings.index', ['status' => 'borrowed']) }}" class="text-decoration-none interactive-card-link">
                <div class="card shadow border-start-info py-2 h-100">
                    <div class="card-body">
                        <div class="row align-items-center no-gutters">
                            <div class="col me-2">
                                <div class="text-uppercase text-info fw-bold text-xs mb-1"><span>Books Borrowed</span></div>
                                <div class="text-dark fw-bold h5 mb-0"><span>{{ $stats['borrowed_books'] }}</span></div>
                            </div>
                            <div class="col-auto"><i class="bi bi-journal-arrow-up fs-2 text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3 mb-4">
            <a href="{{ route('librarian.overdue.index') }}" class="text-decoration-none interactive-card-link">
                <div class="card shadow border-start-danger py-2 h-100">
                    <div class="card-body">
                        <div class="row align-items-center no-gutters">
                            <div class="col me-2">
                                <div class="text-uppercase text-danger fw-bold text-xs mb-1"><span>Overdue Books</span></div>
                                <div class="text-dark fw-bold h5 mb-0"><span>{{ $stats['overdue_books'] }}</span></div>
                            </div>
                            <div class="col-auto"><i class="bi bi-exclamation-triangle-fill fs-2 text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Reports & Analytics Section --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary"><i class="bi bi-file-earmark-bar-graph-fill me-2"></i>Reports & Analytics</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('librarian.reports.generate') }}" method="POST" id="reportForm" novalidate>
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4"><label for="report_type" class="form-label">Select Report Type</label><select class="form-select" id="report_type" name="report_type" required><option value="" selected disabled>Choose a report...</option><option value="most_borrowed">Most Borrowed Books</option><option value="member_history">Member Borrowing History</option><option value="overdue">Currently Overdue Books</option></select></div>
                            <div class="col-md-4" id="dateRangeFields" style="display: none;"><div class="row"><div class="col-6"><label for="start_date" class="form-label">Start Date</label><input type="date" class="form-control" id="start_date" name="start_date"></div><div class="col-6"><label for="end_date" class="form-label">End Date</label><input type="date" class="form-control" id="end_date" name="end_date"></div></div></div>
                            <div class="col-md-4" id="memberField" style="display: none;"><label for="member_id" class="form-label">Select Member</label><select class="form-select" id="member_id" name="member_id"><option value="" disabled selected>Choose a member...</option>@foreach(\App\Models\User::members()->orderBy('name')->get() as $member)<option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>@endforeach</select></div>
                            <div class="col-md-2"><label class="form-label">Export As</label><div class="form-control bg-transparent border-0 px-0"><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="export_format" id="exportPdf" value="pdf" checked><label class="form-check-label" for="exportPdf">PDF</label></div><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="export_format" id="exportCsv" value="csv"><label class="form-check-label" for="exportCsv">Excel (CSV)</label></div></div></div>
                            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100"><i class="bi bi-download me-1"></i> Generate</button></div>
                        </div>
                         @if ($errors->any())
                            <div class="alert alert-danger mt-3"><h5 class="alert-heading">Please fix the following:</h5><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection