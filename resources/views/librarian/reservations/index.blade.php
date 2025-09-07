@extends('layouts.app-layout')
@section('title', '| Manage Reservations')

@section('content')
<div class="container-fluid p-4">
    <div class="d-sm-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark mb-0">Book Reservation Queue</h3>
    </div>

    <div class="card shadow-sm">
        {{-- Card Header with Integrated Search and Export Forms --}}
        <div class="card-header bg-light py-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
            <h6 class="m-0 fw-bold text-primary"><i class="bi bi-bookmark-star-fill me-2"></i>Waiting Lists</h6>
            
            <div class="d-flex flex-column flex-sm-row gap-2">
                {{-- Search Form --}}
                <form action="{{ route('librarian.reservations.index') }}" method="GET" class="d-inline-flex">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search by book name..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary" title="Search"><i class="bi bi-search"></i></button>
                    </div>
                </form>

                {{-- Export Form --}}
                <form action="{{ route('librarian.reports.generate') }}" method="POST" class="d-inline-flex">
                    @csrf
                    <input type="hidden" name="report_type" value="reservation_list">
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
                            <th>Book Title</th>
                            <th>Member Name</th>
                            <th>Reserved On</th>
                            <th>Position in Queue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            // Initialize variables to track the queue for each book
                            $currentBookId = null;
                            $queuePosition = 1;
                        @endphp
                        @forelse ($reservations as $reservation)
                            @php
                                // If the book ID changes, it's a new queue, so reset the counter.
                                if ($reservation->book_id !== $currentBookId) {
                                    $queuePosition = 1;
                                    $currentBookId = $reservation->book_id;
                                }
                            @endphp
                            <tr>
                                <td>{{ $reservation->book->title }}</td>
                                <td>{{ $reservation->member->name }}</td>
                                <td>{{ $reservation->created_at->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-primary fs-6">#{{ $queuePosition++ }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="bi bi-bookmark-check fs-1 text-muted"></i>
                                    @if(request('search'))
                                        <p class="mt-2">No reservations found matching your search for "{{ request('search') }}".</p>
                                    @else
                                        <p class="mt-2">There are no active reservations at the moment.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($reservations->hasPages())
                <div class="d-flex justify-content-end mt-3">
                    {{ $reservations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection