@extends('layouts.app-layout')
@section('title', '| Overdue Books')

@section('content')
    <div class="container-fluid p-4">
        {{-- Page Header --}}
        <div class="d-sm-flex justify-content-between align-items-center mb-4">
            <h3 class="text-dark mb-0">Overdue Books</h3>
        </div>

        {{-- Main Content Card --}}
        <div class="card shadow-sm">
            <div
                class="card-header bg-light py-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                <h6 class="m-0 fw-bold text-primary"><i class="bi bi-calendar-x-fill me-2"></i>All Overdue Records</h6>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    {{-- Form actions now use the dynamic route prefix --}}
                    <form action="{{ route($routeNamePrefix . 'overdue.index') }}" method="GET" class="d-inline-flex">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" placeholder="Search member or book..." name="search"
                                value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit" title="Search"><i
                                    class="bi bi-search"></i></button>
                        </div>
                    </form>
                    <form action="{{ route($routeNamePrefix . 'reports.generate') }}" method="POST" class="d-inline-flex">
                        @csrf
                        <input type="hidden" name="report_type" value="overdue">
                        <div class="input-group input-group-sm">
                            <select name="export_format" class="form-select">
                                <option value="pdf">Export PDF</option>
                                <option value="csv">Export Excel (CSV)</option>
                            </select>
                            <button type="submit" class="btn btn-success" title="Download Full Report">
                                <i class="bi bi-download"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Book Title</th>
                                <th>Member</th>
                                <th>Due Date</th>
                                <th>Days Overdue</th>
                                {{-- FIX: Only show the 'Actions' header for Librarians --}}
                                @if (auth()->user()->role_id == 2)
                                    <th>Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($borrowings as $borrowing)
                                @php
                                    $daysLate = $borrowing->due_date->startOfDay()->diffInDays(now()->startOfDay());
                                    $daysLate = $daysLate < 1 ? 1 : $daysLate;
                                    $lateFee =
                                        $daysLate *
                                        \App\Http\Controllers\Librarian\BorrowingController::LATE_FEE_PER_DAY;
                                @endphp
                                <tr>
                                    <td>{{ $borrowing->book->title }}</td>
                                    <td>{{ $borrowing->member->name }}</td>
                                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge bg-danger">{{ $daysLate }}
                                            {{ Str::plural('day', $daysLate) }}</span>
                                    </td>
                                    {{-- FIX: Only show the 'Actions' cell for Librarians --}}
                                    @if (auth()->user()->role_id == 2)
                                        <td>
                                            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#returnModal"
                                                data-bs-form-action="{{ route('librarian.borrowings.return', $borrowing) }}"
                                                data-bs-book-title="{{ $borrowing->book->title }}" data-bs-is-overdue="true"
                                                data-bs-late-fee="{{ number_format($lateFee, 2) }}">
                                                <i class="bi bi-journal-arrow-down"></i> Return
                                            </button>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    {{-- Adjust colspan based on the user's role --}}
                                    <td colspan="{{ auth()->user()->role_id == 2 ? '5' : '4' }}" class="text-center py-5">
                                        <i class="bi bi-check2-circle fs-1 text-success"></i>
                                        <p class="mt-2">Excellent! There are no overdue books at the moment.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($borrowings->hasPages())
                    <div class="d-flex justify-content-end mt-3">
                        {{ $borrowings->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    @if (auth()->user()->role_id == 2)
        <!-- Return Modal -->
        <div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="returnModalLabel">Confirm Book Return</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="returnForm" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div id="overdueReturn">
                                <div class="alert alert-warning">
                                    This book is overdue! A late fee must be collected before returning.
                                </div>
                                <p>Book: <strong id="overdueBookTitle"></strong></p>
                                <h5>Late Fee Due: $<span id="lateFeeAmount" class="fw-bold text-danger"></span></h5>
                                <p class="text-muted small">Once payment is received, click the button below to complete the
                                    return.</p>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-cash-stack me-1"></i> Payment Received
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
