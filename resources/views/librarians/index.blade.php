@extends('layouts.app-layout')
@section('title', '| Manage Librarians')

@section('content')
    <div class="container-fluid p-4">
        <div class="d-sm-flex justify-content-between align-items-center mb-4">
            <h3 class="text-dark mb-0">Manage Librarians</h3>
            <a class="btn btn-primary btn-sm d-sm-inline-block shadow-sm" role="button"
                href="{{ route('admin.librarians.create') }}">
                <i class="bi bi-plus-circle-fill me-1"></i>Add New Librarian
            </a>
        </div>

        {{-- Session Alerts --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-light py-3">
                <form action="{{ route('admin.librarians.index') }}" method="GET"
                    class="d-flex justify-content-end align-items-center">
                    <div class="input-group" style="max-width: 300px;">
                        <input type="text" class="form-control" placeholder="Search name or email..." name="search"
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
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Joined Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($librarians as $librarian)
                                <tr>
                                    <td>{{ $librarian->name }}</td>
                                    <td>{{ $librarian->email }}</td>
                                    <td>{{ $librarian->phone_number }}</td>
                                    <td>{{ $librarian->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.librarians.edit', $librarian) }}"
                                            class="btn btn-warning btn-sm" title="Edit"><i
                                                class="bi bi-pencil-fill"></i></a>
                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-bs-form-action="{{ route('admin.librarians.destroy', $librarian) }}"
                                            title="Delete">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No librarians found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Pagination --}}
                <div class="d-flex justify-content-end mt-3">
                    {{ $librarians->links() }}
                </div>
            </div>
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
                        Are you sure you want to delete this librarian? This action cannot be undone.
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