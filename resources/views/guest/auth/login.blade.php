@extends('layouts.guest')
@section('title', 'Login')
@section('content')
@include('components.sweetAlert')

<div class=" d-flex align-items-center justify-content-center position-relative overflow-hidden">

    <div class="container m-4">
        <div class="row g-0 justify-content-center rounded-4 overflow-hidden bg-white border shadow-lg">
            
            <div class="col-lg-5 col-md-8 p-4 p-sm-5 d-flex flex-column justify-content-center">

                <div class="mb-4">
                    <h4 class="fw-bold text-dark tracking-tight mb-1" style="letter-spacing: -0.8px; font-size: 1.6rem;">Welcome back</h4>
                    <p class="text-muted mb-0 small" style="font-size: 0.8rem; color: #64748b !important;">Find and manage your perfect rental space.</p>
                </div>

                <div class="mb-3">
                    <a href="{{ route('login.google') }}" 
                       class="btn btn-light w-100 d-flex align-items-center justify-content-center gap-2 rounded-3 border py-2.5 fw-semibold text-dark transition-auth-btn"
                       style="font-size: 0.82rem; background: #ffffff; border-color: rgba(0,0,0,0.08) !important; box-shadow: 0 2px 4px rgba(0,0,0,0.015);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                        </svg>
                        Continue with Google
                    </a>                 
                </div>

                <div class="d-flex align-items-center my-3.5">
                    <hr class="flex-grow-1 opacity-25" style="color: #64748b;">
                    <span class="px-3 text-muted fw-bold tracking-wider font-monospace" style="font-size: 0.65rem; color: #94a3b8 !important;">OR SECURE EMAIL</span>
                    <hr class="flex-grow-1 opacity-25" style="color: #64748b;">
                </div>

                <form id="loginForm" method="POST" action="{{ route('guest.login.submit') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="email" class="form-label text-dark fw-semibold mb-1.5" style="font-size: 0.78rem; letter-spacing: -0.1px;">Email Address</label>
                        <input type="email" name="email" id="email" 
                               class="form-control rounded-3 py-2 px-3 text-dark transition-input @error('email') is-invalid @enderror"
                               style="font-size: 0.85rem; border-color: rgba(0,0,0,0.1); background: #ffffff;"
                               value="{{ old('email') }}" placeholder="you@example.com" autofocus>
                        @error('email')
                            <div class="text-danger small mt-1.5 fw-medium" style="font-size: 0.75rem;"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label text-dark fw-semibold mb-1.5" style="font-size: 0.78rem; letter-spacing: -0.1px;">Password</label>
                        <div class="position-relative">
                            <input type="password" name="password" id="password"
                                   class="form-control rounded-3 py-2 px-3 text-dark transition-input pe-5 @error('password') is-invalid @enderror"
                                   style="font-size: 0.85rem; border-color: rgba(0,0,0,0.1); background: #ffffff;"
                                   placeholder="••••••••">
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1.5 fw-medium" style="font-size: 0.75rem;"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check d-flex align-items-center gap-1">
                            <input class="form-check-input mt-0 custom-checkbox" type="checkbox" name="remember" id="remember" style="width: 14px; height: 14px;">
                            <label class="form-check-label text-secondary" for="remember" style="font-size: 0.78rem; color: #64748b !important; user-select: none;">
                                Remember me
                            </label>
                        </div>
                        <a href="" class="text-primary text-decoration-none fw-medium" style="font-size: 0.78rem;">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-orange w-100 rounded-3 py-2.5 fw-bold text-white transition-submit shadow-sm" 
                            id="loginBtn" style="font-size: 0.85rem;">
                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true" id="loginSpinner"></span>
                        Sign In to Account
                    </button>
                </form>

                <p class="text-center mt-4 mb-0 text-secondary small" style="font-size: 0.8rem; color: #64748b !important;">
                    New to {{ config('app.name', 'E-Rent') }}? 
                    <a href="{{ route('guest.register') }}" class="text-primary text-decoration-none fw-bold ms-1">Create an account</a>
                </p>
            </div>

            <div class="col-lg-7 d-none d-lg-block p-0 position-relative">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(220deg, rgba(253, 126, 20, 0.1) 0%, rgba(13, 110, 253, 0.05) 100%); mix-blend-mode: multiply; pointer-events: none;"></div>
                <img src="{{ asset('images/login.avif')}}" alt="Authentication context panel view"
                     class="img-fluid h-100 w-100 object-fit-cover">
            </div>

        </div>
    </div>
</div>

<script src="{{ asset('script/guestloader.js')}}"></script>

@endsection