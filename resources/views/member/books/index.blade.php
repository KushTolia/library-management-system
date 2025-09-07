@extends('layouts.app-layout')

@section('title', '| Browse Books')

@section('content')
<div class="container-fluid p-4">
    {{-- Page Header and Alerts --}}
    <div class="d-sm-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark mb-0">Browse Our Collection</h3>
    </div>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
    @endif
    @if(isset($canBorrow) && !$canBorrow)
         <div class="alert alert-warning">Your borrowing privileges are suspended due to overdue books. You can browse, but you cannot borrow.</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-light py-3">
            <form action="{{ Auth::check() ? route('member.books.index') : route('public.books.index') }}" method="GET" class="d-flex justify-content-end">
                <div class="input-group" style="max-width: 400px;">
                    <input type="text" class="form-control" placeholder="Search by title, author, or genre..." name="search" value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="row g-4">
                @forelse($books as $book)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        {{-- FIX: Added the 'interactive-card-link' class to the <a> tag --}}
                        <a href="{{ Auth::check() ? route('member.books.show', $book['id']) : route('public.books.show', $book['id']) }}" class="text-decoration-none text-dark d-flex flex-column interactive-card-link">
                            <div class="card h-100 shadow-sm">
                                @if($book['cover_image_url'])
                                    <img src="{{ $book['cover_image_url'] }}" class="card-img-top" alt="{{ $book['title'] }}" style="height: 250px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 250px;"><i class="bi bi-image-alt h1"></i></div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">{{ Str::limit($book['title'], 40) }}</h5>
                                    <p class="card-text text-muted small mb-2">by {{ $book['author'] }}</p>
                                    <p class="card-text small"><span class="badge bg-light text-dark border">{{ $book['genre'] }}</span></p>
                                </div>
                                <div class="card-footer bg-white border-0 pt-0 text-end">
                                    @if($book['available_copies'] > 0)
                                        <span class="badge bg-success">Available</span>
                                    @else
                                        <span class="badge bg-danger">Not Available</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-search-heart fs-1 text-muted"></i>
                        <p class="mt-2">No books found matching your search.</p>
                    </div>
                @endforelse
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</div>
@endsection