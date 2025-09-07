@extends('layouts.app-layout')
@section('title', '| Verify Your Email')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">

                {{-- Display All Messages --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {!! session('error') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
                        <h4 class="mb-0">Check Your Email</h4>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <p class="text-center text-muted mb-4">
                            We've sent a 6-digit verification code to the email address
                            <br><strong>{{ session('email') }}</strong>.
                        </p>

                        <form method="POST" action="{{ route('otp.verify') }}" novalidate>
                            @csrf

                            {{-- OTP Input --}}
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('otp') is-invalid @enderror" id="otp"
                                    name="otp" placeholder="123456" required autofocus inputmode="numeric"
                                    pattern="[0-9]{6}">
                                <label for="otp">6-Digit Code</label>
                                @error('otp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Submit Button --}}
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill">Verify Email</button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted">Didn't receive the code?</p>
                            {{-- Resend OTP Form --}}
                            <form method="POST" action="{{ route('otp.resend') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link p-0">Resend Code</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
