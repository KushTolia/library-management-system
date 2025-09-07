@extends('layouts.app-layout')
@section('title', '| Edit Librarian')

@section('content')
    <div class="container-fluid p-4">
        <div class="d-flex align-items-center mb-4">
            {{-- <a href="{{ route('admin.librarians.index') }}" class="btn btn-secondary btn-sm me-3" title="Back to list">
            <i class="bi bi-arrow-left"></i> Back
        </a> --}}
            <h3 class="text-dark mb-0">Edit Librarian: {{ $librarian->name }}</h3>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <p class="text-primary m-0 fw-bold">Librarian Details</p>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.librarians.update', $librarian) }}" method="POST" novalidate>
                    @method('PUT')
                    @include('librarians._form', ['librarian' => $librarian])
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Update Librarian</button>
                        <a href="{{ route('admin.librarians.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
