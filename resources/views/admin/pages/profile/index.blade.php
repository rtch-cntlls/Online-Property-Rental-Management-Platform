@extends('layouts.admin')
@section('title', 'Profile Settings')
@section('content')
@include('components.sweetAlert')
<div class="container-fluid">
    <div class="row min-vh-100">
        @include('admin.pages.profile.sidebar')

        <div class="col-md-9 p-5" style="margin-left: 280px;">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    
                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <h4 class="fw-bold mb-1 text-dark">
                                    <i class="bi bi-person-gear me-2 text-primary"></i>Account Information
                                </h4>
                                <p class="text-muted small mb-0">Update your personal details and contact information.</p>
                            </div>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm transition-all hover-lift">
                                <i class="bi bi-check2-circle me-1"></i> Save Changes
                            </button>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4 p-lg-5">
                                <div class="row g-4">
                                    
                                    <div class="col-md-6">
                                        <label for="name" class="form-label fw-semibold text-secondary small">Full Name</label>
                                        <div class="input-group custom-input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="bi bi-person text-muted"></i>
                                            </span>
                                            <input type="text" class="form-control border-start-0 ps-0" id="name" name="name" 
                                                   value="{{ Auth::guard('admin')->user()->name }}" placeholder="Enter full name" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-semibold text-secondary small">Email Address</label>
                                        <div class="input-group custom-input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="bi bi-envelope text-muted"></i>
                                            </span>
                                            <input type="email" class="form-control border-start-0 ps-0" id="email" name="email" 
                                                   value="{{ Auth::guard('admin')->user()->email }}" placeholder="name@example.com" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone" class="form-label fw-semibold text-secondary small">Phone Number</label>
                                        <div class="input-group custom-input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="bi bi-telephone text-muted"></i>
                                            </span>
                                            <input type="text" class="form-control border-start-0 ps-0" id="phone" name="phone" 
                                                   value="{{ Auth::guard('admin')->user()->phone }}" placeholder="+63 XXX XXX XXXX">
                                        </div>
                                    </div>

                                    <div class="col-12 mt-4">
                                        <div class="p-3 bg-light rounded-3 border border-light-subtle">
                                            <div class="d-flex">
                                                <i class="bi bi-info-circle text-primary me-2 mt-1"></i>
                                                <p class="small text-muted mb-0">
                                                    Your email address is used for administrative notifications and security alerts. 
                                                    Ensure it remains up to date to avoid losing access to your account.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection