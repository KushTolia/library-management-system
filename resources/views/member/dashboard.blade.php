@extends('layouts.app-layout')

@section('title', '| My Dashboard')

@section('content')
    <div class="container-fluid p-4">
        <h3 class="text-dark mb-4">My Dashboard</h3>

        {{-- Overdue Books Warning --}}
        @if($overdueBorrows > 0)
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                <div>
                    You have <strong>{{ $overdueBorrows }} overdue {{ Str::plural('book', $overdueBorrows) }}</strong>. Please return them as soon as possible. Your borrowing privileges have been temporarily suspended.
                </div>
            </div>
        @endif

        {{-- Stats Cards --}}
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="display-4 text-primary fw-bold">{{ $currentBorrows }}</div>
                        <h5 class="card-title mt-2">Currently Borrowed</h5>
                        <p class="card-text text-muted">Books you need to return.</p>
                        <a href="{{ route('member.history.index') }}" class="btn btn-outline-primary mt-2">View Books</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="display-4 text-danger fw-bold">{{ $overdueBorrows }}</div>
                        <h5 class="card-title mt-2">Overdue Books</h5>
                        <p class="card-text text-muted">Books past their due date.</p>
                        <a href="{{ route('member.history.index', ['status' => 'overdue']) }}" class="btn btn-outline-danger mt-2">View Overdue</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="display-4 text-success fw-bold">{{ $historyCount }}</div>
                        <h5 class="card-title mt-2">Returned Books</h5>
                        <p class="card-text text-muted">Your completed borrowing history.</p>
                        <a href="{{ route('member.history.index') }}" class="btn btn-outline-success mt-2">View History</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions Section --}}
        <div class="row mt-5">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="card-title">Quick Actions</h5>
                        <p class="card-text text-muted">Ready to find your next read?</p>
                        <a href="{{ route('member.books.index') }}" class="btn btn-primary"><i class="bi bi-journals me-2"></i>Browse Full Collection</a>
                        <a href="{{ route('member.profile.show') }}" class="btn btn-secondary"><i class="bi bi-person-fill-gear me-2"></i>Manage My Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection