@extends('layouts.app-layout')
{{-- FIX: Use array syntax for the title --}}
@section('title', '| ' . $book['title'])

@section('content')
<div class="container-fluid p-4">
    <h3 class="text-dark mb-4">Book Details</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body p-lg-5">
            <div class="row">
                <div class="col-md-4 text-center">
                    {{-- FIX: Use the full image URL from the API --}}
                    @if($book['cover_image_url'])
                        <img src="{{ $book['cover_image_url'] }}" class="img-fluid rounded mb-3 shadow" alt="Cover for {{ $book['title'] }}" style="max-height: 400px;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded shadow" style="height: 400px;">
                            <span>No Image Available</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-8">
                    {{-- FIX: Changed all data access to array syntax --}}
                    <h2 class="fw-bold">{{ $book['title'] }}</h2>
                    <h5 class="text-muted mb-3">by {{ $book['author'] }}</h5>

                    <dl class="row mt-4">
                        <dt class="col-sm-3">Genre</dt>
                        <dd class="col-sm-9">{{ $book['genre'] }}</dd>

                        <dt class="col-sm-3">Publication Year</dt>
                        <dd class="col-sm-9">{{ $book['publication_year'] }}</dd>

                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            @if($book['available_copies'] > 0)
                                <span class="badge bg-success fs-6">{{ $book['available_copies'] }} {{ Str::plural('Copy', $book['available_copies']) }} Available</span>
                            @else
                                <span class="badge bg-danger fs-6">Not Available</span>
                            @endif
                        </dd>
                    </dl>

                    <div class="mt-4">
                        {{-- NOTE: $activeRecord is still an Eloquent object from a direct DB query --}}
                        @if($activeRecord)
                            @switch($activeRecord->status)
                                @case('borrowed')
                                    @if($activeRecord->due_date->isPast())
                                        <div class="alert alert-danger d-inline-block"><i class="bi bi-exclamation-triangle-fill me-2"></i><strong>This book is overdue.</strong> It was due on {{ $activeRecord->due_date->format('M d, Y') }}.</div>
                                    @else
                                        <div class="alert alert-success d-inline-block"><i class="bi bi-check-circle-fill me-2"></i><strong>You have this book.</strong> It is due on {{ $activeRecord->due_date->format('M d, Y') }}.</div>
                                    @endif
                                    @break
                                @case('pending')
                                    <div class="alert alert-info d-inline-block"><i class="bi bi-clock-fill me-2"></i><strong>Your request is pending approval.</strong></div>
                                    @break
                                @case('reserved')
                                    <div class="alert alert-primary d-inline-block"><i class="bi bi-bookmark-check-fill me-2"></i><strong>You have reserved this book.</strong></div>
                                    @break
                            @endswitch
                        @elseif(!$canBorrow)
                             <div class="alert alert-warning d-inline-block"><i class="bi bi-exclamation-circle-fill me-2"></i>You cannot borrow or reserve books while you have overdue items.</div>
                        @else
                            {{-- If no active record exists and the user can borrow, show the correct button --}}
                            @if ($book['available_copies'] > 0)
                                <form action="{{ route('member.books.borrow', $book['id']) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-send-fill me-2"></i>Request to Borrow</button>
                                </form>
                            @else
                                <form action="{{ route('member.books.reserve', $book['id']) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-lg"><i class="bi bi-bookmark-plus-fill me-2"></i>Reserve a Copy</button>
                                </form>
                                @if($reservationCount > 0)
                                    <p class="text-muted mt-2"><small>{{ $reservationCount }} {{ Str::plural('person', $reservationCount) }} in the queue.</small></p>
                                @endif
                            @endif
                        @endif
                    </div>
                </div>
            </div>
            <div class="mt-4 border-top pt-4">
                <a href="{{ route('member.books.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Collection
                </a>
            </div>
        </div>
    </div>
</div>
@endsection