@extends('layouts.app-layout')
@section('title', '| Manage Genres')

@php
    // This makes the view reusable for both Admins and Librarians.
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
<div class="container-fluid p-4">
    {{-- 1. Page Header --}}
    <div class="d-sm-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark mb-0">Manage Genres</h3>
        <div class="d-flex">
            <a href="{{ route($routeNamePrefix . 'genre_author.index') }}" class="btn btn-secondary btn-sm me-2" title="Back to Hub">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <a class="btn btn-primary btn-sm d-inline-block shadow-sm" role="button" href="{{ route($routeNamePrefix . 'genres.create') }}">
                <i class="bi bi-plus-circle-fill me-1"></i> Add New Genre
            </a>
        </div>
    </div>

    {{-- 2. Session Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {!! session('error') !!} {{-- Use {!! !!} to render potential HTML in error messages --}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 3. Main Content Card --}}
    <div class="card shadow-sm">
        <div class="card-header bg-light py-3 d-flex justify-content-end">
            <form action="{{ route($routeNamePrefix . 'genres.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search genres..." name="search" value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit" title="Search"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Books Count</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($genres as $genre)
                            <tr>
                                <td>{{ $genre['name'] }}</td>
                                <td><span class="badge bg-secondary">{{ $genre['books_count'] }}</span></td>
                                <td>
                                    <a href="{{ route($routeNamePrefix . 'genres.edit', $genre['id']) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-bs-form-action="{{ route($routeNamePrefix . 'genres.destroy', $genre['id']) }}"
                                        title="Delete">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <i class="bi bi-tags-fill fs-1 text-muted"></i>
                                    @if(request('search'))
                                        <p class="mt-2">No genres found matching your search for "{{ request('search') }}".</p>
                                    @else
                                        <p class="mt-2">No genres have been added yet.</p>
                                        <a href="{{ route($routeNamePrefix . 'genres.create') }}" class="btn btn-sm btn-primary">Add the First Genre</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($genres->hasPages())
            <div class="card-footer">
                {{ $genres->links() }}
            </div>
        @endif
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this genre? If this genre has associated books, they will also be permanently deleted. This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Confirm Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection