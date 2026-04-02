@extends('layouts.admin')
@section('title', 'Security Settings')

@section('content')
@include('components.sweetAlert')

<div class="container-fluid">
    <div class="row min-vh-100">
        @include('admin.pages.profile.sidebar')

        <div class="col-md-9 p-5" style="margin-left: 280px;">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    
                    <form action="{{ route('admin.profile.updatePassword') }}" method="POST">
                        @csrf
                        
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <h4 class="fw-bold mb-1 text-dark">
                                    <i class="bi bi-shield-lock me-2 text-primary"></i>Security Settings
                                </h4>
                                <p class="text-muted small mb-0">Ensure your account stays secure by using a strong, unique password.</p>
                            </div>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm transition-all hover-lift">
                                <i class="bi bi-key me-1"></i> Update Password
                            </button>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4 p-lg-5">
                                <div class="row g-4">
                                    
                                    <div class="col-12">
                                        <label for="current_password" class="form-label fw-semibold text-secondary small">Current Password</label>
                                        <div class="input-group custom-input-group shadow-none">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="bi bi-lock text-muted"></i>
                                            </span>
                                            <input type="password" class="form-control border-start-0 ps-0" id="current_password" name="current_password" placeholder="••••••••" required>
                                            <button class="btn bg-white border border-start-0 text-muted toggle-password" type="button">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="new_password" class="form-label fw-semibold text-secondary small">New Password</label>
                                        <div class="input-group custom-input-group shadow-none">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="bi bi-key text-muted"></i>
                                            </span>
                                            <input type="password" class="form-control border-start-0 ps-0" id="new_password" name="new_password" placeholder="Create new password" required>
                                            <button class="btn bg-white border border-start-0 text-muted toggle-password" type="button">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="new_password_confirmation" class="form-label fw-semibold text-secondary small">Confirm New Password</label>
                                        <div class="input-group custom-input-group shadow-none">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="bi bi-check2-circle text-muted"></i>
                                            </span>
                                            <input type="password" class="form-control border-start-0 ps-0" id="new_password_confirmation" name="new_password_confirmation" placeholder="Repeat new password" required>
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

<style>
    .custom-input-group .form-control, .custom-input-group .input-group-text, .custom-input-group .btn {
        border-color: #e2e8f0;
        padding-top: 0.6rem;
        padding-bottom: 0.6rem;
    }
    .form-control:focus { box-shadow: none; border-color: #3b82f6; }
    .hover-lift { transition: transform 0.2s ease; }
    .hover-lift:hover { transform: translateY(-2px); }
</style>

<script>
document.querySelectorAll('.toggle-password').forEach(button => {
    button.addEventListener('click', function() {
        const input = this.parentElement.querySelector('input');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
});
</script>
@endsection