@extends('layouts.app-layout')
@section('title', '| Add New Book')

@php
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
<div class="container-fluid p-4">
    <h3 class="text-dark mb-4">Add New Book</h3>
    <div class="card shadow">
        <div class="card-header py-3">
            <p class="text-primary m-0 fw-bold">Book Details</p>
        </div>
        <div class="card-body">
            <form action="{{ route($routeNamePrefix . 'books.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @include('books._form')
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save Book</button>
                    <a href="{{ route($routeNamePrefix . 'books.index') }}"  class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
