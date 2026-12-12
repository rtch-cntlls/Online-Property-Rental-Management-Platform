@extends('layouts.guest')
@section('title', 'Login')
@section('content')
@include('components.sweetAlert')

<div class="auth-wrapper d-flex align-items-center justify-content-center py-4 py-lg-5">
    <div class="container px-3 px-lg-5">
        <div class="row g-0 justify-content-center rounded-4 overflow-hidden bg-white border auth-card">

            <!-- Left Form Column -->
            <div class="col-lg-5 col-md-8 p-4 p-sm-5 d-flex flex-column justify-content-center">

                <div class="mb-4">
                    <h1 class="auth-heading fw-bold text-brand-ink mb-1">Welcome back</h1>
                    <p class="auth-subtext mb-0">Find and manage your rental stays effortlessly.</p>
                </div>

                <div class="mb-3">
                    <a href="{{ route('login.google') }}"
                       class="btn auth-google-btn w-100 d-flex align-items-center justify-content-center gap-2 rounded-3 border py-2 fw-semibold text-brand-ink">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                        </svg>
                        <span>Continue with Google</span>
                    </a>
                </div>

                <div class="d-flex align-items-center my-3">
                    <hr class="flex-grow-1 auth-divider-line">
                    <span class="px-3 fw-bold text-uppercase auth-divider-text">Or email</span>
                    <hr class="flex-grow-1 auth-divider-line">
                </div>

                <form id="loginForm" method="POST" action="{{ route('guest.login.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label text-brand-ink fw-semibold mb-1 auth-label">Email Address</label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control rounded-3 py-2 px-3 auth-input @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="you@example.com"
                               autofocus>
                        @error('email')
                            <div class="text-danger mt-1 fw-medium auth-error-msg">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label text-brand-ink fw-semibold mb-1 auth-label">Password</label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control rounded-3 py-2 px-3 auth-input @error('password') is-invalid @enderror"
                               placeholder="••••••••">
                        @error('password')
                            <div class="text-danger mt-1 fw-medium auth-error-msg">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check d-flex align-items-center gap-2 mb-0">
                            <input class="form-check-input mt-0 auth-checkbox" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label auth-remember-label" for="remember">
                                Remember me
                            </label>
                        </div>
                        <a href="#" class="text-brand-primary text-decoration-none fw-semibold auth-link">Forgot password?</a>
                    </div>

                    <button type="submit"
                            class="btn btn-brand-primary w-100 rounded-3 py-2 fw-semibold auth-submit-btn"
                            id="loginBtn">
                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true" id="loginSpinner"></span>
                        Sign In to Account
                    </button>
                </form>

                <p class="text-center mt-4 mb-0 auth-subtext">
                    New to {{ config('app.name', 'E-Rent') }}?
                    <a href="{{ route('guest.register') }}" class="text-brand-primary text-decoration-none fw-semibold ms-1 auth-link">Create an account</a>
                </p>
            </div>

            <!-- Right Showcase Image -->
            <div class="col-lg-7 d-none d-lg-block p-0 position-relative auth-media-col">
                <div class="position-absolute top-0 start-0 w-100 h-100 auth-image-overlay"></div>
                <img src="{{ asset('images/landing/login.avif') }}"
                     alt="Curated rental residence interior"
                     class="w-100 h-100 object-fit-cover">
            </div>

        </div>
    </div>
</div>

<script src="{{ asset('script/guestloader.js') }}"></script>
@endsection