@extends('layouts.app-layout')

@section('title', '| Manage Genres & Authors')

@php
    // Determine the correct route name prefix based on the user's role
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp
@section('content')
<div class="container-fluid p-4">
    <h3 class="text-dark mb-4">Manage Genres & Authors</h3>
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="text-primary fw-bold m-0">Genres</h6>
                </div>
                <div class="card-body text-center">
                    <p>Add, edit, search, and delete book genres.</p>
                    <a href="{{ route($routeNamePrefix . 'genres.index') }}" class="btn btn-primary">
                        <i class="bi bi-tags-fill me-2"></i> Manage Genres
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="text-primary fw-bold m-0">Authors</h6>
                </div>
                <div class="card-body text-center">
                    <p>Add, edit, search, and delete book authors.</p>
                    <a href="{{ route($routeNamePrefix . 'authors.index') }}" class="btn btn-primary">
                        <i class="bi bi-people-fill me-2"></i> Manage Authors
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection