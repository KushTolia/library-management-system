@extends('layouts.app-layout')
@section('title', '| ' . $book['title'])

@section('content')
<div class="container py-5">
    <div class="card shadow-sm mb-4">
        <div class="card-body p-lg-5">
            <div class="row">
                <div class="col-md-4 text-center">
                    @if($book['cover_image_url'])
                        <img src="{{ $book['cover_image_url'] }}" class="img-fluid rounded mb-3 shadow" alt="Cover for {{ $book['title'] }}">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded shadow" style="height: 400px;"><span>No Image</span></div>
                    @endif
                </div>
                <div class="col-md-8">
                    <h2 class="fw-bold">{{ $book['title'] }}</h2>
                    <h5 class="text-muted mb-3">by {{ $book['author'] }}</h5>
                    <dl class="row mt-4">
                        <dt class="col-sm-3">Genre</dt><dd class="col-sm-9">{{ $book['genre'] }}</dd>
                        <dt class="col-sm-3">Publication Year</dt><dd class="col-sm-9">{{ $book['publication_year'] }}</dd>
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            @if($book['available_copies'] > 0)
                                <span class="badge bg-success fs-6">{{ $book['available_copies'] }} Available</span>
                            @else
                                <span class="badge bg-danger fs-6">Not Available</span>
                            @endif
                        </dd>
                    </dl>
                    <div class="mt-4 p-4 bg-light rounded border">
                        <h5 class="fw-bold">Want to read this book?</h5>
                        <p class="mb-3">Please sign in to your account to request or reserve this book.</p>
                        <a href="{{ route('sign-in', ['redirect' => url()->current()]) }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login to Borrow/Reserve
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-4 border-top pt-4">
                <a href="{{ route('public.books.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to Collection</a>
            </div>
        </div>
    </div>
</div>
@endsection