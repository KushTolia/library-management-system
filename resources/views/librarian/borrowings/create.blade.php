@extends('layouts.app-layout')
@section('title', '| Issue New Book')

@section('content')
<div class="container-fluid p-4">
    <h3 class="text-dark mb-4">Issue a New Book</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-header py-3">
            <p class="text-primary m-0 fw-bold">Borrowing Details</p>
        </div>
        <div class="card-body">
            {{-- FIX: Added 'novalidate' to enable custom Bootstrap validation feedback --}}
            <form action="{{ route('librarian.borrowings.store') }}" method="POST" novalidate>
                @csrf
                <div class="row g-3">
                    {{-- Book Dropdown --}}
                    <div class="col-md-6">
                        <label for="book_id" class="form-label">Book</label>
                        {{-- FIX: Added validation class and required attribute --}}
                        <select id="book_id" name="book_id" class="form-select @error('book_id') is-invalid @enderror" required>
                            <option value="" disabled {{ old('book_id') ? '' : 'selected' }}>Choose a book...</option>
                             @foreach ($books as $book)
                                 <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                     {{ $book->title }} ({{ $book->author->name }})
                                 </option>
                             @endforeach
                        </select>
                        {{-- FIX: Added error message display --}}
                        @error('book_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <div class="invalid-feedback">Please select a book.</div>
                        @enderror
                        <div id="pendingAlert" class="alert alert-info mt-2 d-none">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            This book has a pending request.
                        </div>
                    </div>
                    
                    {{-- Member Dropdown --}}
                    <div class="col-md-6">
                        <label for="user_id" class="form-label">Member</label>
                        {{-- FIX: Added validation class and required attribute --}}
                        <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                            <option value="" disabled {{ old('user_id') ? '' : 'selected' }}>Choose a member...</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" {{ old('user_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }} ({{ $member->email }})
                                </option>
                            @endforeach
                        </select>
                        {{-- FIX: Added error message display --}}
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <div class="invalid-feedback">Please select a member.</div>
                        @enderror
                    </div>

                    {{-- Due Date --}}
                    <div class="col-md-6">
                        <label for="due_date" class="form-label">Due Date</label>
                        {{-- FIX: Added validation class and required attribute --}}
                        <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date', now()->addWeeks(2)->format('Y-m-d')) }}" required>
                        {{-- FIX: Added error message display --}}
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <div class="invalid-feedback">Please select a valid due date.</div>
                        @enderror
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Issue Book</button>
                    <a href="{{ route('librarian.borrowings.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection