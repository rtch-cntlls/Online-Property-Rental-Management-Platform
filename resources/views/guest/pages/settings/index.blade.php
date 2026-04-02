@extends('layouts.guest')
@section('title', 'Settings')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="mb-5">
                <h2 class="fw-bold text-dark mb-1" style="letter-spacing: -1px;">Account Settings</h2>
                <p class="text-muted">Manage your profile, security, and preferences.</p>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <h5 class="fw-bold mb-1">Profile Information</h5>
                                    <p class="text-muted small">Your personal details and account status.</p>
                                </div>
                                <button class="btn btn-dark btn-sm px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                    Edit Profile
                                </button>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Full Name</label>
                                    <p class="mb-0 fw-semibold">{{ auth()->user()->name }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Email Address</label>
                                    <p class="mb-0 fw-semibold">{{ auth()->user()->email }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Member Since</label>
                                    <p class="mb-0 text-muted">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Last Activity</label>
                                    <p class="mb-0 text-muted">{{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : 'Just now' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if(auth()->check() && auth()->user()->role !== 'host')
                        <div class="card border-0 mb-4 text-white overflow-hidden" style="border-radius: 1rem; background: linear-gradient(45deg, #0d6efd, #00d2ff);">
                            <div class="card-body p-4 position-relative">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h5 class="fw-bold mb-2">Become a Property Owner</h5>
                                        <p class="mb-md-0 opacity-75 small">List your property on E-rent and start earning. Gain access to advanced management tools and booking analytics.</p>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <a href="{{ route('guest.upgrade.form') }}" class="btn btn-light fw-bold px-4 rounded-pill shadow-sm">Upgrade Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3"><i class="fas fa-shield-alt me-2 text-primary"></i>Security</h6>
                                    <div class="list-group list-group-flush">
                                        <a href="#" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center small">
                                            Change Password <i class="fas fa-chevron-right opacity-25"></i>
                                        </a>
                                        <a href="#" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center small">
                                            Active Sessions <i class="fas fa-chevron-right opacity-25"></i>
                                        </a>
                                        <a href="#" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center small text-danger">
                                            Delete Account <i class="fas fa-trash-alt opacity-50"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3"><i class="fas fa-question-circle me-2 text-primary"></i>Help & Preferences</h6>
                                    <div class="list-group list-group-flush">
                                        <a href="#" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center small">
                                            Notification Settings <i class="fas fa-chevron-right opacity-25"></i>
                                        </a>
                                        <a href="#" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center small">
                                            Visit Help Center <i class="fas fa-external-link-alt opacity-25"></i>
                                        </a>
                                        <a href="#" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center small">
                                            Contact Support <i class="fas fa-envelope opacity-25"></i>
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