@extends('layouts.app-layout')
@section('title', '| Edit Member')

@php
    $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
@endphp

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex align-items-center mb-4">
        <h3 class="text-dark mb-0">Edit Member: {{ $member->name }}</h3>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <p class="text-primary m-0 fw-bold">Member Details</p>
        </div>
        <div class="card-body">
            <form action="{{ route($routeNamePrefix . 'members.update', $member) }}" method="POST" novalidate>
                @method('PUT')
                @include('members._form', ['member' => $member])
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Member</button>
                    <a href="{{ route($routeNamePrefix . 'members.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection