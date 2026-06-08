@extends('layouts.admin')
@section('title', 'Security Settings')

@section('content')
@include('components.sweetAlert')

<div class="">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            
            <form action="{{ route('admin.profile.updatePassword') }}" method="POST">
                @csrf
                
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="letter-spacing: -0.02em; font-size: 1.25rem;">
                            <i class="bi bi-shield-lock me-2 text-primary"></i>Security Settings
                        </h4>
                        <p class="text-muted mb-0" style="font-size: 0.78rem;">Ensure your account stays secure by using a strong, unique password.</p>
                    </div>
                    <button type="submit" class="btn btn-dark btn-sm px-3 d-inline-flex align-items-center hover-lift shadow-sm" style="border-radius: 7px; height: 34px; font-weight: 500; font-size: 0.8rem;">
                        <i class="bi bi-key me-1"></i> Update Password
                    </button>
                </div>

                <div class="card border-0 shadow-sm" style="border-radius: 12px; background: #ffffff;">
                    <div class="card-body p-4">
                        <div class="row g-3">
                            
                            <div class="col-12">
                                <label for="current_password" class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">Current Password</label>
                                <div class="input-group custom-group-focus">
                                    <span class="input-group-text bg-white border-end-0 text-muted px-2" style="border-radius: 7px 0 0 7px; border-color: #cbd5e1; font-size: 0.82rem;">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" class="form-control border-start-0 border-end-0 ps-1 @error('current_password') is-invalid @enderror" 
                                           id="current_password" name="current_password" style="height: 36px; font-size: 0.82rem;" placeholder="••••••••" required>
                                    <button class="btn bg-white border border-start-0 text-muted toggle-password px-2" type="button" style="border-radius: 0 7px 7px 0; border-color: #cbd5e1; font-size: 0.82rem;">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('current_password')
                                        <div class="invalid-feedback" style="font-size: 0.75rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="new_password" class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">New Password</label>
                                <div class="input-group custom-group-focus">
                                    <span class="input-group-text bg-white border-end-0 text-muted px-2" style="border-radius: 7px 0 0 7px; border-color: #cbd5e1; font-size: 0.82rem;">
                                        <i class="bi bi-key"></i>
                                    </span>
                                    <input type="password" class="form-control border-start-0 border-end-0 ps-1 @error('new_password') is-invalid @enderror" 
                                           id="new_password" name="new_password" style="height: 36px; font-size: 0.82rem;" placeholder="Create new password" required>
                                    <button class="btn bg-white border border-start-0 text-muted toggle-password px-2" type="button" style="border-radius: 0 7px 7px 0; border-color: #cbd5e1; font-size: 0.82rem;">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('new_password')
                                        <div class="invalid-feedback" style="font-size: 0.75rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="new_password_confirmation" class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">Confirm New Password</label>
                                <div class="input-group custom-group-focus">
                                    <span class="input-group-text bg-white border-end-0 text-muted px-2" style="border-radius: 7px 0 0 7px; border-color: #cbd5e1; font-size: 0.82rem;">
                                        <i class="bi bi-check2-circle"></i>
                                    </span>
                                    <input type="password" class="form-control border-start-0 ps-1" 
                                           id="new_password_confirmation" name="new_password_confirmation" style="border-radius: 0 7px 7px 0; height: 36px; font-size: 0.82rem;" placeholder="Repeat new password" required>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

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