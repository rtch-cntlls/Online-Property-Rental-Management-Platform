@extends('layouts.admin')
@section('title', 'Profile Settings')

@section('content')
@include('components.sweetAlert')

<div class="app-container pe-2">
    <!-- Header Section -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold m-0 tracking-tight app-title">Admin Account Settings</h4>
                <span class="badge fw-semibold rounded-pill px-2.5 py-1 app-badge-count">
                    ID: {{ $admin->id }}
                </span>
            </div>
            <p class="m-0 app-subtitle">
                Manage your administrative profile credentials, contact info, and security credentials.
            </p>
        </div>
        
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm px-3 d-inline-flex align-items-center app-btn-action-outline" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                <i class="bi bi-shield-lock me-1.5"></i> Change Password
            </button>
            <button type="submit" form="profileForm" class="btn btn-dark btn-sm px-3 d-inline-flex align-items-center app-btn-save">
                <i class="bi bi-check2-circle me-1.5"></i> Save Changes
            </button>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sidebar Column: Profile Overview & Avatar Upload -->
        <div class="col-lg-4">
            <div class="card border-0 rounded-3 bg-white app-card-shadow mb-4">
                <div class="card-body p-4 text-center">
                    <form action="{{ route('admin.profile.updateImage') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                        @csrf
                        <div class="position-relative d-inline-block mb-3 app-avatar-wrapper">
                            <img src="{{ $admin->profile_image ? asset('admins/' . $admin->profile_image) : asset('images/NewLogo.png') }}" 
                                 alt="{{ $admin->name }}" 
                                 class="rounded-circle border app-profile-avatar object-fit-cover"
                                 id="avatarPreview">
                            
                            <label for="profile_image" class="position-absolute bottom-0 end-0 rounded-circle bg-dark text-white p-2 border border-white cursor-pointer app-avatar-upload-btn" title="Change Avatar">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                            <input type="file" name="profile_image" id="profile_image" class="d-none" accept="image/*" onchange="document.getElementById('avatarForm').submit();">
                        </div>
                    </form>

                    <h6 class="fw-bold text-dark mb-0 app-profile-name">{{ $admin->name }}</h6>
                    <p class="text-muted mb-2 app-subtext">{{ $admin->email }}</p>

                    <div class="d-flex align-items-center justify-content-center gap-2 mt-3">
                        @if($admin->is_active)
                            <span class="badge border rounded-pill px-2.5 py-1 d-inline-flex align-items-center gap-1.5 app-status-badge app-badge-success">
                                <span class="d-inline-block rounded-circle app-status-dot app-dot-success"></span>
                                Active Administrator
                            </span>
                        @else
                            <span class="badge border rounded-pill px-2.5 py-1 d-inline-flex align-items-center gap-1.5 app-status-badge app-badge-danger">
                                <span class="d-inline-block rounded-circle app-status-dot app-dot-danger"></span>
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>

                <div class="border-top px-4 py-3 bg-light-subtle rounded-bottom-3">
                    <div class="d-flex justify-content-between align-items-center py-1">
                        <span class="app-subtext text-secondary">Joined Date</span>
                        <span class="fw-medium font-monospace app-info-value">{{ $admin->created_at ? $admin->created_at->format('M d, Y') : 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Form Column: Editable Fields -->
        <div class="col-lg-8">
            <div class="card border-0 rounded-3 bg-white app-card-shadow">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold text-dark m-0 app-card-header-title">Personal Details</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.update') }}" method="POST" id="profileForm">
                        @csrf
                        <div class="row g-3">
                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold app-label mb-1">Full Name</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white text-secondary border-end-0 ps-2.5 app-input-icon">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-start-0 ps-1 shadow-none app-form-input @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $admin->name) }}" 
                                           placeholder="e.g. John Doe" 
                                           required>
                                </div>
                                @error('name')
                                    <div class="invalid-feedback d-block app-invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email Address -->
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold app-label mb-1">Email Address</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white text-secondary border-end-0 ps-2.5 app-input-icon">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control border-start-0 ps-1 shadow-none app-form-input @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email', $admin->email) }}" 
                                           placeholder="admin@domain.com" 
                                           required>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback d-block app-invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone Number -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold app-label mb-1">Phone Number</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white text-secondary border-end-0 ps-2.5 app-input-icon">
                                        <i class="bi bi-telephone"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-start-0 ps-1 shadow-none app-form-input @error('phone') is-invalid @enderror" 
                                           id="phone" 
                                           name="phone" 
                                           value="{{ old('phone', $admin->phone) }}" 
                                           placeholder="+63 9XX XXX XXXX">
                                </div>
                                @error('phone')
                                    <div class="invalid-feedback d-block app-invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- System Status (Read-Only) -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold app-label mb-1">Account Role</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-secondary border-end-0 ps-2.5 app-input-icon">
                                        <i class="bi bi-shield-check"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-1 bg-light text-secondary app-form-input" value="Super Administrator" readonly>
                                </div>
                            </div>

                            <!-- Info Box -->
                            <div class="col-12 mt-4">
                                <div class="p-3 rounded-2 d-flex align-items-start gap-2.5 app-info-box">
                                    <i class="bi bi-info-circle-fill text-primary mt-0.5 app-info-box-icon"></i>
                                    <div class="app-info-box-text">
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

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-3 shadow-lg">
            <div class="modal-header border-bottom px-4 py-3">
                <h6 class="modal-title fw-bold text-dark app-card-header-title" id="changePasswordModalLabel">
                    <i class="bi bi-key me-1.5 text-secondary"></i> Change Password
                </h6>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.profile.updatePassword') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold app-label mb-1">Current Password</label>
                        <input type="password" name="current_password" id="current_password" class="form-control form-control-sm shadow-none app-form-input @error('current_password') is-invalid @enderror" required>
                        @error('current_password')
                            <div class="invalid-feedback app-invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label fw-semibold app-label mb-1">New Password</label>
                        <input type="password" name="new_password" id="new_password" class="form-control form-control-sm shadow-none app-form-input @error('new_password') is-invalid @enderror" required>
                        @error('new_password')
                            <div class="invalid-feedback app-invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label for="new_password_confirmation" class="form-label fw-semibold app-label mb-1">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control form-control-sm shadow-none app-form-input" required>
                    </div>
                </div>
                <div class="modal-footer bg-light-subtle px-4 py-2.5 rounded-bottom-3 border-top">
                    <button type="button" class="btn btn-sm btn-light border px-3 fw-medium app-btn-action-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-dark px-3 fw-medium app-btn-save">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection