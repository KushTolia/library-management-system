@extends('layouts.app-layout')
@section('title', '| Member Details')
@php
    // Determine the correct route name prefix for links and forms based on the logged-in user's role
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark mb-0">Member Details: {{ $member->name }}</h3>
        <a href="{{ route($routeNamePrefix . 'members.index') }}" class="btn btn-secondary btn-sm d-sm-inline-block shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Member List
        </a>
    </div>

    <div class="row">
        {{-- Left Column: Member Information --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary"><i class="bi bi-person-badge-fill me-2"></i>Member Information</h6>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-5">Name</dt>
                        <dd class="col-sm-7">{{ $member->name }}</dd>

                        <dt class="col-sm-5">Email</dt>
                        <dd class="col-sm-7">{{ $member->email }}</dd>

                        <dt class="col-sm-5">Phone</dt>
                        <dd class="col-sm-7">{{ $member->phone_number }}</dd>

                        <dt class="col-sm-5">Address</dt>
                        <dd class="col-sm-7">{{ $member->address ?? 'N/A' }}</dd>

                        <dt class="col-sm-5">Joined On</dt>
                        <dd class="col-sm-7">{{ $member->created_at->format('M d, Y') }}</dd>

                        <dt class="col-sm-5">Status</dt>
                        <dd class="col-sm-7">
                             @if ($member->can_borrow)
                                <span class="badge bg-success">Allowed to Borrow</span>
                            @else
                                <span class="badge bg-danger">Borrowing Restricted</span>
                            @endif
                        </dd>
                    </dl>
                    <a href="{{ route($routeNamePrefix . 'members.edit', $member) }}" class="btn btn-warning btn-sm mt-2">
                        <i class="bi bi-pencil-fill me-1"></i> Edit Member
                    </a>
                </div>
            </div>
        </div>

        {{-- Right Column: Borrowing History and Actions --}}
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                {{-- Card Header with Integrated Search and Export Forms --}}
                <div class="card-header py-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                    <h6 class="m-0 fw-bold text-primary"><i class="bi bi-clock-history me-2"></i>Borrowing History</h6>
                    
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        {{-- Search Form for on-page viewing --}}
                        <form action="{{ route($routeNamePrefix . 'members.show', $member) }}" method="GET" class="d-inline-flex">
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" class="form-control" placeholder="Search by book name..." value="{{ request('search') }}">
                                <button type="submit" class="btn btn-primary" title="Search">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>

                        {{-- Export Form for downloading the full history --}}
                        <form action="{{ route($routeNamePrefix . 'reports.generate') }}" method="POST" class="d-inline-flex">
                            @csrf
                            <input type="hidden" name="report_type" value="member_history">
                            <input type="hidden" name="member_id" value="{{ $member->id }}">
                            {{-- The hidden search input has been removed --}}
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

                {{-- Card Body with History Table --}}
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Book Title</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th>Returned On</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($borrowings as $borrowing)
                                    @php
                                        $isOverdue = $borrowing->status == 'borrowed' && $borrowing->due_date?->isPast();
                                    @endphp
                                    <tr class="{{ $isOverdue ? 'table-warning' : '' }}">
                                        <td>{{ $borrowing->book->title }}</td>
                                        <td>
                                            @if($isOverdue)
                                                <span class="badge bg-danger">Overdue</span>
                                            @elseif($borrowing->status == 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($borrowing->status == 'borrowed')
                                                <span class="badge bg-info text-dark">Borrowed</span>
                                            @elseif($borrowing->status == 'rejected')
                                                <span class="badge bg-secondary">Rejected</span>
                                            @else
                                                <span class="badge bg-success">Returned</span>
                                            @endif
                                        </td>
                                        <td>{{ $borrowing->due_date ? $borrowing->due_date->format('M d, Y') : 'N/A' }}</td>
                                        <td>{{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            @if(request('search'))
                                                No borrowing records found matching your search for "{{ request('search') }}".
                                            @else
                                                This member has no borrowing history.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination for history --}}
                    @if($borrowings->hasPages())
                        <div class="d-flex justify-content-end pt-3">
                            {{-- This ensures the search query is maintained for on-page navigation --}}
                            {{ $borrowings->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection