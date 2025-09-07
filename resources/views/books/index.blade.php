@extends('layouts.app-layout')

@section('title', '| Manage Books')

@php
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
    <div class="container-fluid p-4">
        <div class="d-sm-flex justify-content-between align-items-center mb-4">
            <h3 class="text-dark mb-0">Manage Books</h3>
            <a class="btn btn-primary btn-sm d-sm-inline-block shadow-sm" role="button"
                href="{{ route($routeNamePrefix . 'books.create') }}">
                <i class="bi bi-plus-circle-fill me-1"></i>Add New Book
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-light py-3">
                <form action="{{ route($routeNamePrefix . 'books.index') }}" method="GET"
                    class="d-flex justify-content-end align-items-center">
                    <div class="input-group" style="max-width: 300px;">
                        <input type="text" class="form-control" placeholder="Search title, author..." name="search"
                            value="{{ request('search') }}">
                        <button class="btn btn-outline-primary" type="submit" title="Search"><i
                                class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive table mt-2" role="grid">
                    <table class="table my-0 table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Genre</th>
                                <th>Year</th>
                                <th>Copies</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($books as $book)
                                <tr>
                                    {{-- FIX: The book title is now a link to its details/history page --}}
                                    <td>
                                        <a
                                            href="{{ route($routeNamePrefix . 'books.show', $book) }}">{{ $book->title }}</a>
                                    </td>
                                    <td>{{ $book->author->name }}</td>
                                    <td>{{ $book->genre->name }}</td>
                                    <td>{{ $book->publication_year }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ $book->available_copies }} Available</span>
                                        <span class="badge bg-secondary">{{ $book->total_copies }} Total</span>
                                    </td>
                                    <td>
                                        <a href="{{ route($routeNamePrefix . 'books.show', $book) }}"
                                            class="btn btn-info btn-sm" title="View"><i class="bi bi-eye-fill"></i></a>
                                        <a href="{{ route($routeNamePrefix . 'books.edit', $book) }}"
                                            class="btn btn-warning btn-sm" title="Edit"><i
                                                class="bi bi-pencil-fill"></i></a>
                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-bs-form-action="{{ route($routeNamePrefix . 'books.destroy', $book) }}"
                                            title="Delete">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No books found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    {{ $books->links() }}
                </div>
            </div>
        </div>
        {{-- Delete Modal --}}
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            {{-- ... modal content ... --}}
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete this book? This action cannot be undone.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
