@extends('layouts.app')

@push('styles')
<style>
    body,
    html {
        height: 100%;
        margin: 0;
        background-color: #f8f9fa;
    }

    #app {
        height: 100%;
    }

    /* Hide default navbar for login page if you prefer a cleaner look. */
    .navbar {
        display: none !important;
    }

    .split-layout {
        display: flex;
        min-height: 100vh;
    }

    .split-image {
        flex: 1;
        background: linear-gradient(135deg, rgba(30, 64, 175, 0.9), rgba(126, 34, 206, 0.8)),
            url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2670&auto=format&fit=crop') center center / cover no-repeat;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        padding: 4rem;
        text-align: center;
    }

    .split-image h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        letter-spacing: -1px;
    }

    .split-image p {
        font-size: 1.25rem;
        opacity: 0.9;
        max-width: 500px;
    }

    .split-form {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: white;
        padding: 2rem;
    }

    .login-container {
        width: 100%;
        max-width: 450px;
    }

    .login-header {
        margin-bottom: 2.5rem;
    }

    .login-header h2 {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .login-header p {
        color: #6b7280;
    }

    /* Floating Labels */
    .form-floating>label {
        color: #6b7280;
    }

    .form-floating>.form-control:focus~label,
    .form-floating>.form-control:not(:placeholder-shown)~label {
        color: #4f46e5;
        transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
    }

    .form-control {
        border-radius: 0.75rem;
        border: 1px solid #d1d5db;
        padding: 1rem 1rem;
        height: calc(3.5rem + 2px);
        line-height: 1.25;
    }

    .form-control:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.25);
    }

    .btn-login {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: white;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 0.75rem;
        width: 100%;
        transition: all 0.2s;
    }

    .btn-login:hover {
        background-color: #4338ca;
        border-color: #4338ca;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
    }

    @media (max-width: 991.98px) {
        .split-image {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<div class="split-layout">
    <!-- Left Side: Image & Branding -->
    <div class="split-image">
        <h1>{{ config('app.name', 'SRS-FUEZ') }}</h1>
        <p class="mb-5">A unified portal for students, lecturers, and administrators to manage academic excellence and scholarship opportunities seamlessly.</p>

        <div class="mt-5 text-start p-4 rounded-3 w-100" style="background: rgba(0, 0, 0, 0.3); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); max-width: 450px;">
            <h5 class="fw-bold mb-3 text-uppercase" style="letter-spacing: 1px; color: rgba(255,255,255,0.9);">Project Details</h5>
            <p class="mb-1 text-sm"><strong style="color: #93c5fd;">University:</strong> Federal University of Education Zaria</p>
            <p class="mb-1 text-sm"><strong style="color: #93c5fd;">Course:</strong> Software Engineering (CSC 403)</p>
            <p class="mb-1 text-sm"><strong style="color: #93c5fd;">Project:</strong> Students Record System Development</p>
            <p class="mb-0 text-sm"><strong style="color: #93c5fd;">Team:</strong> Group Seven (7)</p>
        </div>
    </div>

    <!-- Right Side: Login Form -->
    <div class="split-form">
        <div class="login-container">
            <div class="login-header">
                <h2>Welcome Back</h2>
                <p>Please enter your credentials to login to your account.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-floating mb-4">
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    <label for="email">{{ __('Email Address') }}</label>
                    @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="form-floating mb-4">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Password" required autocomplete="current-password">
                    <label for="password">{{ __('Password') }}</label>
                    @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-muted" for="remember">
                            {{ __('Remember Me') }}
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-login btn-lg">
                    {{ __('Sign In') }}
                </button>

            </form>
        </div>
    </div>
</div>
@endsection