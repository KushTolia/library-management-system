@extends('layouts.app-layout')
@section('title', '| Add New Member')

@php
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex align-items-center mb-4">
        <h3 class="text-dark mb-0">Add New Member</h3>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <p class="text-primary m-0 fw-bold">Member Details</p>
        </div>
        <div class="card-body">
            <form action="{{ route($routeNamePrefix . 'members.store') }}" method="POST" novalidate>
                @include('members._form')
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save Member</button>
                    <a href="{{ route($routeNamePrefix . 'members.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection