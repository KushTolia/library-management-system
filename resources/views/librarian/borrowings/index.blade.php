@extends('layouts.app-layout')

@section('title', '| Manage Borrowings')

@section('content')
    <div class="container-fluid p-4">
        <div class="d-sm-flex justify-content-between align-items-center mb-4">
            <h3 class="text-dark mb-0">Issue & Return Books</h3>
            <a class="btn btn-primary btn-sm d-sm-inline-block shadow-sm" role="button"
                href="{{ route('librarian.borrowings.create') }}">
                <i class="bi bi-plus-circle-fill me-1"></i>Issue New Book
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-light py-3">
                <form action="{{ route('librarian.borrowings.index') }}" method="GET" class="row g-3 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search member or book title..."
                                name="search" value="{{ request('search') }}">
                            <button class="btn btn-outline-primary" type="submit" title="Search"><i
                                    class="bi bi-search"></i></button>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed
                            </option>
                            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('librarian.borrowings.index') }}"
                            class="btn btn-outline-secondary w-100">Clear</a>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive table mt-2" role="grid">
                    <table class="table my-0 table-hover">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Member</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($borrowings as $borrowing)
                                @php
                                    $isOverdue = $borrowing->status == 'borrowed' && $borrowing->due_date?->isPast();
                                    $lateFee = 0;
                                    // Pre-calculate the late fee to pass to the modal
                                    if ($isOverdue) {
                                        $daysLate = now()->diffInDays($borrowing->due_date);
                                        // Ensure at least 1 day's fee is charged for any overdue period
                                        $lateFee =
                                            ($daysLate >= 1 ? $daysLate : 1) *
                                            \App\Http\Controllers\Librarian\BorrowingController::LATE_FEE_PER_DAY;
                                    }
                                @endphp
                                <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                                    <td>{{ $borrowing->book->title }}</td>
                                    <td>{{ $borrowing->member->name }}</td>
                                    <td>{{ $borrowing->issue_date ? $borrowing->issue_date->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td>{{ $borrowing->due_date ? $borrowing->due_date->format('M d, Y') : 'N/A' }}</td>
                                    <td>
                                        @if ($isOverdue)
                                            <span class="badge bg-danger">Overdue</span>
                                        @else
                                            <span
                                                class="badge bg-{{ $borrowing->status == 'borrowed' ? 'info text-dark' : 'success' }}">{{ ucfirst($borrowing->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($borrowing->status == 'borrowed')
                                            {{-- This button now holds all the data needed for the dynamic modal --}}
                                            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#returnModal"
                                                data-bs-form-action="{{ route('librarian.borrowings.return', $borrowing) }}"
                                                data-bs-book-title="{{ $borrowing->book->title }}"
                                                data-bs-is-overdue="{{ $isOverdue ? 'true' : 'false' }}"
                                                data-bs-late-fee="{{ number_format($lateFee, 2) }}">
                                                <i class="bi bi-journal-arrow-down"></i> Return
                                            </button>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No borrowing records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    {{ $borrowings->links() }}
                </div>
            </div>
        </div>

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
                            {{-- Standard Return Confirmation (hidden by default) --}}
                            <div id="standardReturn">
                                Are you sure you want to mark "<strong id="standardBookTitle"></strong>" as returned?
                            </div>

                            {{-- Overdue Return Confirmation (hidden by default) --}}
                            <div id="overdueReturn" class="d-none">
                                <div class="alert alert-warning">
                                    This book is overdue! A late fee must be collected before returning.
                                </div>
                                <p>Book: <strong id="overdueBookTitle"></strong></p>
                                <h5>Late Fee Due: $<span id="lateFeeAmount" class="fw-bold text-danger"></span></h5>
                                <p class="text-muted small">Once payment is received from the member, click the button below
                                    to complete the return.</p>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                            {{-- Standard Return Button (hidden by default) --}}
                            <button type="submit" id="confirmReturnBtn" class="btn btn-success">Confirm Return</button>

                            {{-- Overdue Return Button (hidden by default) --}}
                            <button type="submit" id="paymentReceivedBtn" class="btn btn-primary d-none">
                                <i class="bi bi-cash-stack me-1"></i> Payment Received
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection