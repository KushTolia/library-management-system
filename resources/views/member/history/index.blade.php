@extends('layouts.app-layout')

@section('title', '| My Borrowing History')

@section('content')
<div class="container-fluid p-4">
    {{-- Page Header and Alerts --}}
    <div class="d-sm-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark mb-0">My Borrowing History</h3>
    </div>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
    @endif
    @if(session('error'))
         <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Book Title</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date of Action</th>
                            <th scope="col">Due Date</th>
                            <th scope="col">Librarian Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- NOTE: $borrowing is now an array from the API. --}}
                        @forelse ($borrowings as $borrowing)
                             @php
                                $isOverdue = $borrowing['status'] == 'borrowed' && isset($borrowing['due_date']) && \Carbon\Carbon::parse($borrowing['due_date'])->isPast();
                            @endphp
                            <tr class="{{ $isOverdue ? 'table-warning' : '' }}">
                                {{-- FIX: Changed all data access from '->' to ['...'] --}}
                                <td>{{ $borrowing['book']['title'] }}</td>
                                <td>
                                    @if($isOverdue)
                                        <span class="badge bg-danger">Overdue</span>
                                    @elseif($borrowing['status'] == 'pending')
                                        <span class="badge bg-warning text-dark">Pending Approval</span>
                                    @elseif($borrowing['status'] == 'reserved')
                                        <span class="badge bg-primary">Reserved</span>
                                    @elseif($borrowing['status'] == 'borrowed')
                                        <span class="badge bg-info text-dark">Borrowed</span>
                                    @elseif($borrowing['status'] == 'rejected')
                                         <span class="badge bg-secondary">Rejected / Cancelled</span>
                                    @elseif($borrowing['status'] == 'returned')
                                        <span class="badge bg-success">Returned</span>
                                    @endif
                                </td>
                                <td>
                                    @if($borrowing['status'] == 'returned' && $borrowing['return_date'])
                                        Returned on {{ \Carbon\Carbon::parse($borrowing['return_date'])->format('M d, Y') }}
                                    @elseif($borrowing['issue_date'])
                                        Issued on {{ \Carbon\Carbon::parse($borrowing['issue_date'])->format('M d, Y') }}
                                    @else
                                        Requested on {{ \Carbon\Carbon::parse($borrowing['requested_on'])->format('M d, Y') }}
                                    @endif
                                </td>
                                <td>{{ isset($borrowing['due_date']) ? \Carbon\Carbon::parse($borrowing['due_date'])->format('M d, Y') : 'N/A' }}</td>
                                <td class="small text-muted">{{ $borrowing['librarian_notes'] ?? '---' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-journal-x fs-1 text-muted"></i>
                                    <p class="mb-2 mt-2">You haven't requested any books yet.</p>
                                    <a href="{{ route('member.books.index') }}" class="btn btn-primary">Browse the Collection</a>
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
@endsection