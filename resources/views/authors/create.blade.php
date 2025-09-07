@extends('layouts.app-layout')
@section('title', '| Add New Author')

@php
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
<div class="container-fluid p-4">
    <h3 class="text-dark mb-4">Add New Author</h3>
    <div class="card shadow">
        <div class="card-header py-3">
            <p class="text-primary m-0 fw-bold">Author Details</p>
        </div>
        <div class="card-body">
            <form action="{{ route($routeNamePrefix . 'authors.store') }}" method="POST" novalidate>
                @include('authors._form')
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save Author</button>
                    <a href="{{ route($routeNamePrefix . 'authors.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection