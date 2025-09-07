@extends('layouts.app-layout')
@section('title', '| Add New Librarian')

@section('content')
    <div class="container-fluid p-4">
        <div class="d-flex align-items-center mb-4">
            {{-- <a href="{{ route('admin.librarians.index') }}" class="btn btn-secondary btn-sm me-3">
            <i class="bi bi-arrow-left"></i> Back
        </a> --}}
            <h3 class="text-dark mb-0">Add New Librarian</h3>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <p class="text-primary m-0 fw-bold">Librarian Details</p>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.librarians.store') }}" method="POST" novalidate>
                    @include('librarians._form')
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Librarian</button>
                        <a href="{{ route('admin.librarians.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
