@extends('layouts.guest')
@section('title', 'Account Settings & Profile')
@section('content')
<div class="min-vh-100 container mt-3 py-4">
    <div class="container" style="max-width: 960px;">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-white p-4 rounded-4 border border-light-subtle shadow-sm mb-4 gap-3">
            <div class="d-flex align-items-center gap-3">
                @if(auth()->user()->avatar)
                    <img src="{{ auth()->user()->avatar }}" alt="Avatar" class="rounded-circle border" width="60" height="60" style="object-fit: cover;">
                @else
                    <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 60px; height: 60px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h4 class="fw-bold text-dark mb-0 fs-5">{{ auth()->user()->name }}</h4>
                        @if(auth()->user()->is_verified)
                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-8">Verified</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-0">{{ auth()->user()->email }} · <span class="text-uppercase fw-semibold text-secondary fs-8">{{ auth()->user()->role }}</span></p>
                </div>
            </div>
            <div>
                <button class="btn btn-dark fw-semibold px-4 py-2 rounded-3 fs-7 shadow-sm" 
                        data-bs-toggle="modal" data-bs-target="#editProfileModal">
                    <i class="fas fa-user-edit me-2"></i> Edit Profile
                </button>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card bg-white border border-light-subtle shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-dark mb-3 fs-7 text-uppercase tracking-wider">Account Information</h6>
                        
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <span class="text-uppercase text-muted fw-bold d-block mb-1 fs-8">Full Name</span>
                                <p class="mb-0 fw-semibold text-dark fs-7">{{ auth()->user()->name }}</p>
                            </div>
                            
                            <div class="border-top pt-2 border-light-subtle">
                                <span class="text-uppercase text-muted fw-bold d-block mb-1 fs-8">Email Address</span>
                                <p class="mb-0 fw-semibold text-dark text-break fs-7">{{ auth()->user()->email }}</p>
                            </div>

                            <div class="border-top pt-2 border-light-subtle">
                                <span class="text-uppercase text-muted fw-bold d-block mb-1 fs-8">Account Role</span>
                                <p class="mb-0 text-secondary text-capitalize fs-7 font-monospace fw-semibold">{{ auth()->user()->role }}</p>
                            </div>

                            <div class="border-top pt-2 border-light-subtle">
                                <span class="text-uppercase text-muted fw-bold d-block mb-1 fs-8">Authentication Type</span>
                                <p class="mb-0 text-secondary fs-7">
                                    @if(auth()->user()->google_id)
                                        <i class="fab fa-google text-danger me-1"></i> Google Sign-In
                                    @else
                                        <i class="fas fa-envelope text-dark me-1"></i> Email & Password
                                    @endif
                                </p>
                            </div>

                            <div class="border-top pt-2 border-light-subtle">
                                <span class="text-uppercase text-muted fw-bold d-block mb-1 fs-8">Member Since</span>
                                <p class="mb-0 text-secondary fs-7">{{ auth()->user()->created_at->format('F d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="d-flex flex-column gap-4">

                    @if(auth()->user()->role !== 'host')
                        <div class="card border-0 overflow-hidden position-relative shadow-sm rounded-4" style="background: #0f172a;">
                            <div class="card-body p-4 position-relative">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                    <div>
                                        <h5 class="fw-bold text-white mb-1 fs-6">Become a Host</h5>
                                        <p class="mb-0 text-muted small fs-7" style="color: #94a3b8 !important;">List your properties, manage your availability calendar, and start earning rental income.</p>
                                    </div>
                                    <div>
                                        <a href="{{ route('guest.upgrade.form') }}" class="btn btn-light fw-bold rounded-3 fs-7 px-3 py-2 text-nowrap">
                                            Register as Host
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="card bg-white border border-light-subtle shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="d-flex align-items-center justify-content-center rounded-2 border text-secondary bg-light" style="width: 28px; height: 28px;">
                                    <i class="fas fa-shield-alt fs-8"></i>
                                </div>
                                <h6 class="fw-bold mb-0 text-dark fs-7">Security & Access</h6>
                            </div>
                            
                            <div class="d-flex flex-column gap-2">
                                <a href="#" class="list-item-link text-decoration-none">
                                    <div>
                                        <span class="d-block text-dark fw-medium fs-7">Update Password</span>
                                        <span class="text-muted d-block fs-8">Manage your account sign-in credentials.</span>
                                    </div>
                                    <i class="fas fa-chevron-right icon-arrow"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@include('guest.pages.settings.edit')
@endsection