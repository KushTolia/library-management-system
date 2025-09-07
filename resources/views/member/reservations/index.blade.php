@extends('layouts.app-layout')
@section('title', '| My Reservations')

@section('content')
<div class="container-fluid p-4">
    <div class="d-sm-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark mb-0">My Reserved Books</h3>
    </div>

    <div class="card shadow-sm">
        {{-- NEW: Card Header with Integrated Search Form --}}
        <div class="card-header bg-light py-3 d-flex justify-content-end">
            <form action="{{ route('member.reservations.index') }}" method="GET" class="d-inline-flex">
                <div class="input-group input-group-sm" style="max-width: 300px;">
                    <input type="text" name="search" class="form-control" placeholder="Search by book name..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary" title="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Book Title</th>
                            <th>Reserved On</th>
                            <th>Your Position in Queue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservations as $reservation)
                            <tr>
                                <td>{{ $reservation->book->title }}</td>
                                <td>{{ $reservation->created_at->format('M d, Y') }}</td>
                                <td>
                                    @php
                                        // Calculate the user's position in the queue for this specific book
                                        $position = \App\Models\Borrowing::where('book_id', $reservation->book_id)
                                            ->where('status', 'reserved')
                                            ->where('created_at', '<=', $reservation->created_at)
                                            ->count();
                                    @endphp
                                    <span class="badge bg-primary fs-6">#{{ $position }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <i class="bi bi-bookmark-check fs-1 text-muted"></i>
                                    {{-- NEW: Smart empty state message --}}
                                    @if(request('search'))
                                        <p class="mt-2 mb-2">No active reservations found matching your search for "{{ request('search') }}".</p>
                                    @else
                                        <p class="mt-2 mb-2">You have no active reservations.</p>
                                        <a href="{{ route('member.books.index') }}" class="btn btn-primary">Find a Book to Reserve</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($reservations->hasPages())
            <div class="d-flex justify-content-end mt-3">
                {{-- This appends the search query to the pagination links --}}
                {{ $reservations->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection