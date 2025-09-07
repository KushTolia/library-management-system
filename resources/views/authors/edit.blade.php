@extends('layouts.app-layout')
@section('title', '| Edit Author')

@php
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
<div class="container-fluid p-4">
    <h3 class="text-dark mb-4">Edit Author: {{ $author->name }}</h3>
    <div class="card shadow">
        <div class="card-header py-3">
            <p class="text-primary m-0 fw-bold">Author Details</p>
        </div>
        <div class="card-body">
            <form action="{{ route($routeNamePrefix . 'authors.update', $author) }}" method="POST" novalidate>
                @method('PUT')
                @include('authors._form', ['author' => $author])
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Author</button>
                    <a href="{{ route($routeNamePrefix . 'authors.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection