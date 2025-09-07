@extends('layouts.app-layout')
@section('title', '| Book Details')
@php
    // Determine the correct route name prefix for links and forms based on the logged-in user's role
$routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex justify-content-between align-items-center mb-4">
            <h3 class="text-dark mb-0">Book Details: {{ $book->title }}</h3>
            <a href="{{ route($routeNamePrefix . 'books.index') }}"
                class="btn btn-secondary btn-sm d-sm-inline-block shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Book List
            </a>
        </div>

        <div class="row">
            {{-- Left Column: Book Information --}}
            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 fw-bold text-primary"><i class="bi bi-book-fill me-2"></i>Book Information</h6>
                    </div>
                    <div class="card-body">
                        @if ($book->cover_image_path)
                            <img src="{{ asset('storage/' . $book->cover_image_path) }}"
                                class="img-fluid rounded mb-3 shadow-sm" alt="Cover for {{ $book->title }}">
                        @endif
                        <dl class="row">
                            <dt class="col-sm-4">Author</dt>
                            <dd class="col-sm-8">{{ $book->author->name }}</dd>

                            <dt class="col-sm-4">Genre</dt>
                            <dd class="col-sm-8">{{ $book->genre->name }}</dd>

                            <dt class="col-sm-4">Year</dt>
                            <dd class="col-sm-8">{{ $book->publication_year }}</dd>

                            <dt class="col-sm-4">Copies</dt>
                            <dd class="col-sm-8">
                                <span class="badge bg-success">{{ $book->available_copies }} Available</span>
                                <span class="badge bg-secondary">{{ $book->total_copies }} Total</span>
                            </dd>
                        </dl>
                        <a href="{{ route($routeNamePrefix . 'books.edit', $book) }}" class="btn btn-warning btn-sm mt-2">
                            <i class="bi bi-pencil-fill me-1"></i> Edit Book
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right Column: Borrowing History --}}
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    {{-- Card Header with Integrated Search and Export Forms --}}
                    <div
                        class="card-header py-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                        <h6 class="m-0 fw-bold text-primary"><i class="bi bi-clock-history me-2"></i>Borrowing History</h6>

                        <div class="d-flex flex-column flex-sm-row gap-2">
                            {{-- Search Form --}}
                            <form action="{{ route($routeNamePrefix . 'books.show', $book) }}" method="GET"
                                class="d-inline-flex">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Search by member name..." value="{{ request('search') }}">
                                    <button type="submit" class="btn btn-primary" title="Search"><i
                                            class="bi bi-search"></i></button>
                                </div>
                            </form>

                            {{-- Export Form --}}
                            <form action="{{ route($routeNamePrefix . 'reports.generate') }}" method="POST"
                                class="d-inline-flex">
                                @csrf
                                <input type="hidden" name="report_type" value="book_history">
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <input type="hidden" name="search" value="{{ request('search') }}">

                                <div class="input-group input-group-sm">
                                    <select name="export_format" class="form-select">
                                        <option value="pdf">Export PDF</option>
                                        <option value="csv">Export Excel (CSV)</option>
                                    </select>
                                    <button type="submit" class="btn btn-success" title="Download Report">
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
                                        <th>Member Name</th>
                                        <th>Status</th>
                                        <th>Issue Date</th>
                                        <th>Due Date</th>
                                        <th>Return Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($borrowings as $borrowing)
                                        @php
                                            $isOverdue =
                                                $borrowing->status == 'borrowed' && $borrowing->due_date?->isPast();
                                        @endphp
                                        <tr class="{{ $isOverdue ? 'table-warning' : '' }}">
                                            <td>{{ $borrowing->member->name }}</td>
                                            <td>
                                                {{-- FIX: Added the 'reserved' status and made the final 'else' more specific --}}
                                                @if ($isOverdue)
                                                    <span class="badge bg-danger">Overdue</span>
                                                @elseif($borrowing->status == 'pending')
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @elseif($borrowing->status == 'reserved')
                                                    <span class="badge bg-primary">Reserved</span>
                                                @elseif($borrowing->status == 'borrowed')
                                                    <span class="badge bg-info text-dark">Borrowed</span>
                                                @elseif($borrowing->status == 'rejected')
                                                    <span class="badge bg-secondary">Rejected</span>
                                                @elseif($borrowing->status == 'returned')
                                                    <span class="badge bg-success">Returned</span>
                                                @endif
                                            </td>
                                            <td>{{ $borrowing->issue_date ? $borrowing->issue_date->format('M d, Y') : 'N/A' }}
                                            </td>
                                            <td>{{ $borrowing->due_date ? $borrowing->due_date->format('M d, Y') : 'N/A' }}
                                            </td>
                                            <td>{{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : 'N/A' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                @if (request('search'))
                                                    No records found for a member named "{{ request('search') }}".
                                                @else
                                                    This book has not been borrowed by any members yet.
                                                @endif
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
        </div>
    </div>
@endsection
