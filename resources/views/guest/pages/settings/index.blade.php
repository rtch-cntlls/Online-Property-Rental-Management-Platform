@extends('layouts.guest')
@section('title', 'Settings')
@section('content')
<div class="min-vh-100 bg-light" style="background: #fafafa;">
    <div class="border-bottom bg-white py-4 mb-5">
        <div class="container" style="max-width: 1000px;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h4 class="fw-bold text-dark tracking-tight mb-1">Account Settings</h4>
                    <p class="text-muted small mb-0">Manage your profile details, hosting preferences, and security options.</p>
                </div>
                <div>
                    <button class="btn btn-dark fw-semibold px-4 py-2 rounded-2" 
                            style="font-size: 12px;"
                            data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="fas fa-user-edit me-2"></i> Edit Profile
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5" style="max-width: 1000px;">
        <div class="row g-4">
            
            <div class="col-lg-4">
                <div class="card bg-white border shadow-sm" style="border-radius: 12px; border-color: rgba(0,0,0,0.06) !important;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-dark mb-3" style="font-size: 0.9rem;">Profile Details</h6>
                        
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <label class="text-uppercase text-muted fw-bold font-monospace tracking-wider d-block mb-1" style="font-size: 0.6rem;">Host Name</label>
                                <p class="mb-0 fw-semibold text-dark" style="font-size: 0.88rem;">{{ auth()->user()->name }}</p>
                            </div>
                            
                            <div class="border-top pt-2" style="border-color: rgba(0,0,0,0.05) !important;">
                                <label class="text-uppercase text-muted fw-bold font-monospace tracking-wider d-block mb-1" style="font-size: 0.6rem;">Email Address</label>
                                <p class="mb-0 fw-semibold text-dark text-break" style="font-size: 0.88rem;">{{ auth()->user()->email }}</p>
                            </div>

                            <div class="border-top pt-2" style="border-color: rgba(0,0,0,0.05) !important;">
                                <label class="text-uppercase text-muted fw-bold font-monospace tracking-wider d-block mb-1" style="font-size: 0.6rem;">Member Since</label>
                                <p class="mb-0 text-secondary" style="font-size: 0.85rem;">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                            </div>

                            <div class="border-top pt-2" style="border-color: rgba(0,0,0,0.05) !important;">
                                <label class="text-uppercase text-muted fw-bold font-monospace tracking-wider d-block mb-1" style="font-size: 0.6rem;">Last Signed In</label>
                                <p class="mb-0 text-secondary" style="font-size: 0.85rem;">{{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : 'Just now' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="d-flex flex-column gap-4">

                    @if(auth()->check() && auth()->user()->role !== 'host')
                        <div class="card border-0 overflow-hidden position-relative shadow-sm" style="border-radius: 12px; background: #0f172a;">
                            <div class="position-absolute top-0 end-0 w-100 h-100" style="background: radial-gradient(circle at 90% 10%, rgba(13, 110, 253, 0.22) 0%, rgba(0,0,0,0) 60%); pointer-events: none;"></div>
                            <div class="card-body p-4 position-relative">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                                    <div class="w-75">
                                        <h5 class="fw-bold text-white mb-1" style="font-size: 1.1rem; letter-spacing: -0.2px;">Start Hosting Today</h5>
                                        <p class="mb-0 text-muted small" style="max-width: 500px; font-size: 0.8rem; line-height: 1.5; color: #94a3b8 !important;">Create property listings, manage your availability calendar, reply to guest bookings, and track your rental earnings.</p>
                                    </div>
                                    <div class="text-sm-end">
                                        <a href="{{ route('guest.upgrade.form') }}" class="btn btn-light fw-bold rounded-2" style="font-size: 0.8rem;">
                                            Create Account
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card bg-white border shadow-sm h-100" style="border-radius: 12px; border-color: rgba(0,0,0,0.06) !important;">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <div class="d-flex align-items-center justify-content-center rounded-2 border text-secondary" style="width: 28px; height: 28px; background: #f8fafc;">
                                            <i class="fas fa-shield-alt" style="font-size: 0.75rem;"></i>
                                        </div>
                                        <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.88rem;">Login & Security</h6>
                                    </div>
                                    <div class="d-flex flex-column gap-2">
                                        <a href="#" class="list-item-link">
                                            <div>
                                                <span class="d-block text-dark fw-medium small">Change Password</span>
                                                <span class="text-muted d-block" style="font-size: 0.7rem;">Update your account password.</span>
                                            </div>
                                            <i class="fas fa-chevron-right icon-arrow"></i>
                                        </a>
                                        <a href="#" class="list-item-link">
                                            <div>
                                                <span class="d-block text-dark fw-medium small">Logged-in Devices</span>
                                                <span class="text-muted d-block" style="font-size: 0.7rem;">View and manage active devices.</span>
                                            </div>
                                            <i class="fas fa-chevron-right icon-arrow"></i>
                                        </a>
                                        <div class="pt-2 border-top mt-1" style="border-color: rgba(0,0,0,0.05) !important;">
                                            <a href="#" class="list-item-link item-link-danger">
                                                <div>
                                                    <span class="d-block fw-semibold small text-danger">Delete Host Account</span>
                                                    <span class="text-muted d-block" style="font-size: 0.7rem;">Permanently remove your account and properties.</span>
                                                </div>
                                                <i class="fas fa-trash-alt" style="font-size: 0.75rem;"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-white border shadow-sm h-100" style="border-radius: 12px; border-color: rgba(0,0,0,0.06) !important;">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <div class="d-flex align-items-center justify-content-center rounded-2 border text-secondary" style="width: 28px; height: 28px; background: #f8fafc;">
                                            <i class="fas fa-sliders-h" style="font-size: 0.75rem;"></i>
                                        </div>
                                        <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.88rem;">Preferences & Help</h6>
                                    </div>
                                    <div class="d-flex flex-column gap-2">
                                        <a href="#" class="list-item-link">
                                            <div>
                                                <span class="d-block text-dark fw-medium small">Email Notifications</span>
                                                <span class="text-muted d-block" style="font-size: 0.7rem;">Choose what alerts and updates you receive.</span>
                                            </div>
                                            <i class="fas fa-chevron-right icon-arrow"></i>
                                        </a>
                                        <a href="#" class="list-item-link">
                                            <div>
                                                <span class="d-block text-dark fw-medium small">Hosting Rules & Terms</span>
                                                <span class="text-muted d-block" style="font-size: 0.7rem;">Review our platform hosting guidelines.</span>
                                            </div>
                                            <i class="fas fa-external-link-alt opacity-50" style="font-size: 0.65rem;"></i>
                                        </a>
                                        <a href="#" class="list-item-link">
                                            <div>
                                                <span class="d-block text-dark fw-medium small">Contact Help Center</span>
                                                <span class="text-muted d-block" style="font-size: 0.7rem;">Get help with your account or listings.</span>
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
    </div>
</div>

@include('guest.pages.settings.edit')

@endsection