@extends('layouts.app-layout')
@section('title', '| Edit Genre')

@php
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
<div class="container-fluid p-4">
    <h3 class="text-dark mb-4">Edit Genre: {{ $genre->name }}</h3>
    <div class="card shadow">
        <div class="card-header py-3">
            <p class="text-primary m-0 fw-bold">Genre Details</p>
        </div>
        <div class="card-body">
            {{-- FIX: Added 'novalidate' to the form to enable custom BS validation --}}
            <form action="{{ route($routeNamePrefix . 'genres.update', $genre) }}" method="POST" novalidate>
                @method('PUT')
                @include('genres._form', ['genre' => $genre])
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Genre</button>
                    <a href="{{ route($routeNamePrefix . 'genres.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection