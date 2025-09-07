@extends('layouts.app-layout')
@section('title', '| Manage Borrowing Requests')

@section('content')
    <div class="container-fluid p-4">
        <div class="d-sm-flex justify-content-between align-items-center mb-4">
            <h3 class="text-dark mb-0">Manage Borrowing Requests</h3>
        </div>

        {{-- Session Success/Error Alerts --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }} <button
                    type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }} <button
                    type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
        @endif

        {{-- NEW: Display Validation Errors from the Controller --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i>Validation Error</h5>
                <p>There was a problem with the data you submitted. Please check the details below:</p>
                <hr>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Book Title</th>
                                <th>Member</th>
                                <th>Requested On</th>
                                <th>Available Copies</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requests as $request)
                                <tr>
                                    <td>{{ $request->book->title }}</td>
                                    <td>{{ $request->member->name }}</td>
                                    <td>{{ $request->created_at->format('M d, Y h:i A') }}</td>
                                    <td><span
                                            class="badge bg-{{ $request->book->available_copies > 0 ? 'success' : 'danger' }}">{{ $request->book->available_copies }}</span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                            data-bs-target="#approveModal" data-borrowing-id="{{ $request->id }}"
                                            data-book-title="{{ $request->book->title }}">
                                            <i class="bi bi-check-circle-fill me-1"></i> Approve
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#rejectModal" data-borrowing-id="{{ $request->id }}"
                                            data-book-title="{{ $request->book->title }}">
                                            <i class="bi bi-x-circle-fill me-1"></i> Reject
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="bi bi-bell-slash-fill fs-1 text-muted"></i>
                                        <p class="mt-2">No pending requests at the moment.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($requests->hasPages())
                    <div class="d-flex justify-content-end mt-3">
                        {{ $requests->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true"
        data-action-template="{{ route('librarian.requests.approve', ['borrowing' => ':id']) }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approveModalLabel">Approve Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="approveForm" method="POST" novalidate>
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <p>You are approving the request for: <strong id="approveBookTitle"></strong>.</p>
                        <div class="mb-3">
                            <label for="due_date" class="form-label">Set Due Date</label>
                            {{-- FIX: Added the 'min' attribute to prevent selecting past dates --}}
                            <input type="date" class="form-control" id="due_date" name="due_date"
                                value="{{ now()->addWeeks(2)->format('Y-m-d') }}" min="{{ now()->format('Y-m-d') }}"
                                required>
                            <div class="invalid-feedback">Please select a due date that is today or in the future.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Confirm Approval</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal (unchanged and already correct) -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true"
        data-action-template="{{ route('librarian.requests.reject', ['borrowing' => ':id']) }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Reject Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="rejectForm" method="POST" novalidate>
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <p>You are rejecting the request for: <strong id="rejectBookTitle"></strong>.</p>
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Reason for Rejection</label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" required></textarea>
                            <div class="invalid-feedback" id="reasonError">A reason for rejection is required.</div>
                            <small class="form-text text-muted">This reason will be visible to the member.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Confirm Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
