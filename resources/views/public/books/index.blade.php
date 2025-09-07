@extends('layouts.app-layout')
@section('title', '| Browse Our Collection')

@section('content')
<div class="container py-5">
    {{-- 1. Polished Page Header --}}
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">Our Digital Shelves</h1>
        <p class="lead text-muted">Browse our extensive collection of books. Sign in to borrow or reserve a copy!</p>
    </div>
    
    {{-- 2. Main Content Card with Integrated Search --}}
    <div class="card shadow-sm">
        <div class="card-header bg-light py-3">
            <form action="{{ route('public.books.index') }}" method="GET" class="d-flex justify-content-end">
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
                        <a href="{{ route('public.books.show', $book['id']) }}" class="text-decoration-none text-dark d-flex flex-column interactive-card-link">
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
                        @if(request('search'))
                            <p class="mt-2">No books were found matching your search for "{{ request('search') }}".</p>
                        @else
                            <p class="mt-2">The book collection is currently empty.</p>
                        @endif
                    </div>
                @endforelse
            </div>
            
            @if($books->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $books->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection