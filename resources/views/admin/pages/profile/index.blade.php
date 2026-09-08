@extends('layouts.admin')
@section('title', 'Profile Settings')

@section('content')
@include('components.sweetAlert')

<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold m-0 tracking-tight app-title">Admin Account Settings</h4>
            </div>
            <p class="m-0 app-subtitle">
                Manage your administrative profile credentials, contact info, and security credentials.
            </p>
        </div>
        
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm px-3 d-inline-flex align-items-center app-btn-action-outline" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                <i class="bi bi-shield-lock me-1"></i> Change Password
            </button>
            <button type="submit" form="profileForm" class="btn btn-dark btn-sm px-3 d-inline-flex align-items-center app-btn-save">
                <i class="bi bi-check2-circle me-1"></i> Save Changes
            </button>
        </div>
    </div>

    <div class="row g-3 g-sm-4">
        <div class="col-lg-4">
            <div class="card border-0 rounded bg-white shadow-sm mb-sm-4">
                <div class="card-body p-4 text-center">
                    <form action="{{ route('admin.profile.updateImage') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                        @csrf
                        <div class="position-relative d-inline-block mb-3">
                            <img src="{{ $admin->profile_image ? asset('admins/' . $admin->profile_image) : asset('images/NewLogo.png') }}" 
                                 alt="{{ $admin->name }}"  width="126" height="126"
                                 class="rounded-circle border object-fit-cover profile-avatar"
                                 id="avatarPreview">
                            
                            <label for="profile_image" class="position-absolute bottom-0 end-0 rounded-circle bg-dark text-white px-2 py-1 border border-white cursor-pointer" title="Change Avatar">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                            <input type="file" name="profile_image" id="profile_image" class="d-none" accept="image/*" onchange="document.getElementById('avatarForm').submit();">
                        </div>
                    </form>

                    <h6 class="fw-bold text-dark mb-0 app-profile-name">{{ $admin->name }}</h6>
                    <p class="text-muted mb-2 app-subtext">{{ $admin->email }}</p>

                    <div class="d-flex align-items-center justify-content-center gap-2 mt-3">
                        @if($admin->is_active)
                            <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 app-status-badge app-badge-success">
                                <span class="d-inline-block rounded-circle app-status-dot app-dot-success"></span>
                                Active Administrator
                            </span>
                        @else
                            <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 app-status-badge app-badge-danger">
                                <span class="d-inline-block rounded-circle app-status-dot app-dot-danger"></span>
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>

                <div class="border-top px-4 py-3 bg-light-subtle rounded-bottom-3">
                    <div class="d-flex justify-content-between align-items-center py-1">
                        <span class="app-subtext text-secondary">Joined Date</span>
                        <span class="fw-medium app-info-value small">{{ $admin->created_at ? $admin->created_at->format('M d, Y') : 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8 ">
            <div class="card border-0 shadow-sm rounded bg-white overflow-hidden">
                <div class="card-header bg-white border-bottom border-light px-4 py-3 d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge text-primary"></i>
                    <h6 class="fw-semibold text-dark m-0 sub-head">Personal Details</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.update') }}" method="POST" id="profileForm" class="needs-validation" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-medium text-dark small mb-1">Full Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control profile-form-control shadow-none @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $admin->name) }}" 
                                       placeholder="e.g. John Doe" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-medium text-dark small mb-1">Email Address <span class="text-danger">*</span></label>
                                <input type="email" 
                                       class="form-control profile-form-control shadow-none @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $admin->email) }}" 
                                       placeholder="admin@domain.com" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-medium text-dark small mb-1">Phone Number</label>
                                <input type="text" 
                                       class="form-control profile-form-control shadow-none @error('phone') is-invalid @enderror" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone', $admin->phone) }}" 
                                       placeholder="+63 9XX XXX XXXX">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark small mb-1">Account Role</label>
                                <input type="text" class="form-control profile-form-control bg-light text-muted shadow-none" value="Super Administrator" readonly>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="p-3 rounded-3 bg-light-subtle border border-light d-flex align-items-start gap-2">
                                    <i class="bi bi-shield-check text-primary"></i>
                                    <div class="small text-secondary profile-info-text">
                                        Your email address serves as your system login credential. Ensure your phone number is updated for account recovery and critical system alerts.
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
@include('admin.pages.profile.change-password')
@endsection