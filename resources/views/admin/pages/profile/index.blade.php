@extends('layouts.admin')
@section('title', 'Profile Settings')

@section('content')
@include('components.sweetAlert')

<div class="px-md-3 px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h5 class="fw-bold m-0 text-dark text-uppercase">Admin Profile Settings</h5>
            <p class="text-muted small mb-0 text-secondary">
                Manage your administrative profile, contact details, and security credentials.
            </p>
        </div>
        
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm px-3 py-2 d-inline-flex align-items-center gap-2 rounded-3" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                <span>Change Password</span>
            </button>
            <button type="submit" form="profileForm" class="btn btn-primary btn-sm px-4  py-2 d-inline-flex align-items-center gap-2 rounded-3">
                <span>Save Changes</span>
            </button>
        </div>
    </div>
    <hr>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-body p-4 text-center">
                    <form action="{{ route('admin.profile.updateImage') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                        @csrf
                        <div class="position-relative d-inline-block mb-3">
                            <img src="{{ $admin->profile_image ? asset('admins/' . $admin->profile_image) : asset('images/NewLogo.png') }}" 
                                 alt="{{ $admin->name }}" 
                                 width="120" 
                                 height="120"
                                 class="rounded-circle border object-fit-cover shadow-sm"
                                 id="avatarPreview">
                            
                            <label for="profile_image" class="position-absolute bottom-0 end-0 bg-dark text-white rounded-circle p-2 cursor-pointer shadow-sm d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" title="Change Avatar">
                                <i class="bi bi-camera-fill small"></i>
                            </label>
                            <input type="file" name="profile_image" id="profile_image" class="d-none" accept="image/*" onchange="previewAndSubmitAvatar(this)">
                        </div>
                    </form>

                    <h6 class="fw-bold text-dark mb-1">{{ $admin->name }}</h6>
                    <p class="text-muted small mb-3">{{ $admin->email }}</p>

                    <div>
                        @if($admin->is_active)
                            <span class="badge bg-dark-subtle text-dark border border-dark-subtle rounded-pill px-3 py-2 fw-medium d-inline-flex align-items-center gap-2">
                                Active Administrator
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2 fw-medium d-inline-flex align-items-center gap-2">
                                <span class="bg-danger rounded-circle d-inline-block" style="width: 6px; height: 6px;"></span>
                                Inactive Account
                            </span>
                        @endif
                    </div>
                </div>

                <div class="border-top px-4 py-3 bg-light">
                    <div class="d-flex justify-content-between align-items-center small">
                        <span class="text-muted">Member Since</span>
                        <span class="fw-medium text-dark">{{ $admin->created_at ? $admin->created_at->format('M d, Y') : 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center gap-2">
                    <h6 class="fw-semibold text-dark mb-0">Personal Details</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.update') }}" method="POST" id="profileForm" class="needs-validation" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-medium text-dark small">Full Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $admin->name) }}" 
                                       placeholder="e.g. John Doe" 
                                       required 
                                       autocomplete="name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-medium text-dark small">Email Address <span class="text-danger">*</span></label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $admin->email) }}" 
                                       placeholder="admin@domain.com" 
                                       required 
                                       autocomplete="email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-medium text-dark small">Phone Number</label>
                                <input type="tel" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone', $admin->phone) }}" 
                                       placeholder="+63 9XX XXX XXXX"
                                       autocomplete="tel">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="role" class="form-label fw-medium text-dark small">Account Role</label>
                                <input type="text" id="role" class="form-control bg-light text-muted" value="Super Administrator" readonly disabled>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="p-3 rounded-3 bg-light border d-flex align-items-start gap-3">
                                    <p class="small text-muted mb-0 text-secondary">
                                        Your primary email address serves as your system login credential. Keep your contact details updated to ensure account security and receive system notifications.
                                    </p>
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

<script>
    function previewAndSubmitAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
            document.getElementById('avatarForm').submit();
        }
    }
</script>
@endsection