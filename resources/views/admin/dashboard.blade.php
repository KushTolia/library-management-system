@extends('layouts.app-layout')
@section('title', '| Admin Dashboard')

@section('content')
    {{-- The navbar is included in the main app-layout, so it's not needed here --}}

    <div class="container-fluid p-4">
        <h3 class="text-dark mb-4">Admin Dashboard</h3>

        {{-- Dynamic & Clickable Stats Cards --}}
        <div class="row">
            {{-- Total Books --}}
            <div class="col-md-6 col-xl-3 mb-4">
                <a href="{{ route('admin.books.index') }}" class="text-decoration-none interactive-card-link">
                    {{-- FIX: Changed 'card-admin' back to the standard Bootstrap 'card' class --}}
                    <div class="card shadow border-start-primary py-2 h-100">
                        <div class="card-body">
                            <div class="row align-items-center no-gutters">
                                <div class="col me-2">
                                    <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span>Total Books</span></div>
                                    <div class="text-dark fw-bold h5 mb-0"><span>{{ $stats['total_books'] }}</span></div>
                                </div>
                                <div class="col-auto"><i class="bi bi-book-half fs-2 text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            {{-- Total Members --}}
            <div class="col-md-6 col-xl-3 mb-4">
                <a href="{{ route('admin.members.index') }}" class="text-decoration-none interactive-card-link">
                    <div class="card shadow border-start-success py-2 h-100">
                         <div class="card-body">
                            <div class="row align-items-center no-gutters">
                                <div class="col me-2">
                                    <div class="text-uppercase text-success fw-bold text-xs mb-1"><span>Total Members</span></div>
                                    <div class="text-dark fw-bold h5 mb-0"><span>{{ $stats['total_members'] }}</span></div>
                                </div>
                                <div class="col-auto"><i class="bi bi-people-fill fs-2 text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            {{-- Total Librarians --}}
            <div class="col-md-6 col-xl-3 mb-4">
                <a href="{{ route('admin.librarians.index') }}" class="text-decoration-none interactive-card-link">
                    <div class="card shadow border-start-info py-2 h-100">
                        <div class="card-body">
                            <div class="row align-items-center no-gutters">
                                <div class="col me-2">
                                    <div class="text-uppercase text-info fw-bold text-xs mb-1"><span>Total Librarians</span></div>
                                    <div class="text-dark fw-bold h5 mb-0"><span>{{ $stats['total_librarians'] }}</span></div>
                                </div>
                                <div class="col-auto"><i class="bi bi-person-workspace fs-2 text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            {{-- Overdue Books --}}
            <div class="col-md-6 col-xl-3 mb-4">
                <a href="{{ route('admin.overdue.index') }}" class="text-decoration-none interactive-card-link">
                    <div class="card shadow border-start-danger py-2 h-100">
                         <div class="card-body">
                            <div class="row align-items-center no-gutters">
                                <div class="col me-2">
                                    <div class="text-uppercase text-danger fw-bold text-xs mb-1"><span>Overdue Books</span></div>
                                    <div class="text-dark fw-bold h5 mb-0"><span>{{ $stats['overdue_books'] }}</span></div>
                                </div>
                                <div class="col-auto"><i class="bi bi-exclamation-triangle-fill fs-2 text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        {{-- Charts and Recent Activity --}}
        <div class="row">
            <div class="col-lg-7 col-xl-8">
                <div class="card shadow mb-4">
                    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <h6 class="text-primary fw-bold m-0 mb-2 mb-md-0">Books Issued</h6>
                        <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex gap-2">
                            <select name="month" class="form-select form-select-sm" aria-label="Select Month">
                                @foreach (range(1, 12) as $month)
                                    <option value="{{ $month }}" {{ $selectedMonth == $month ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($month)->format('F') }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="year" class="form-select form-select-sm" aria-label="Select Year">
                                @for ($year = now()->year; $year >= now()->year - 5; $year--)
                                    <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endfor
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                        </form>
                    </div>
                    <div class="card-body">
                        <div class="chart-area" style="height: 320px;">
                            <canvas id="borrowingsChart" data-chart-data="{{ json_encode($chartJsData) }}"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-xl-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="text-primary fw-bold m-0">Recent Activity</h6>
                    </div>
                    <div class="card-body">
                        @forelse ($recentActivity as $activity)
                            <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                                <div class="me-3">
                                    @if($activity->status == 'returned')
                                        <div class="bg-success text-white p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-check-lg"></i></div>
                                    @elseif($activity->status == 'borrowed')
                                        <div class="bg-info text-white p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-arrow-up-right"></i></div>
                                    @elseif($activity->status == 'pending')
                                        <div class="bg-warning text-dark p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-bell"></i></div>
                                    @else
                                        <div class="bg-primary text-white p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-bookmark-plus"></i></div>
                                    @endif
                                </div>
                                <div>
                                    <small class="text-muted">{{ $activity->updated_at->diffForHumans() }}</small>
                                    <p class="mb-0 fw-bold">
                                        {{ $activity->member->name }}
                                        <span class="fw-normal">{{ $activity->status }} the book</span>
                                        "{{ Str::limit($activity->book->title, 30) }}"
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-muted mt-3">No recent activity to display.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
