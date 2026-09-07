<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl rounded-2 overflow-hidden">
            
            <div class="modal-header border-bottom border-light bg-white px-4 py-3.5">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-light text-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-shield-lock fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-semibold text-dark mb-0 app-title" id="changePasswordModalLabel">Security Settings</h5>
                        <p class="text-muted small mb-0 app-subtitle">Ensure your account is using a long, random password to stay secure.</p>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.profile.updatePassword') }}" method="POST" class="needs-validation" novalidate>
                @csrf
                <div class="modal-body p-4 bg-body-tertiary bg-opacity-50">
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label small mb-1">Current Password</label>
                        <div class="input-group">
                            <input type="password" name="current_password" id="current_password" class="form-control shadow-none @error('current_password') is-invalid @enderror" placeholder="Enter current password" required>
                            <button class="btn btn-outline-secondary text-muted password-toggle" type="button"><i class="bi bi-eye"></i></button>
                            @error('current_password')
                                <div class="invalid-feedback app-invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label small mb-1">New Password</label>
                        <div class="input-group">
                            <input type="password" name="new_password" id="new_password" class="form-control shadow-none @error('new_password') is-invalid @enderror" placeholder="Enter new password" required>
                            <button class="btn btn-outline-secondary text-muted password-toggle" type="button"><i class="bi bi-eye"></i></button>
                            @error('new_password')
                                <div class="invalid-feedback app-invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text text-muted x-small mt-1 app-subtitle">Must be at least 8 characters long with symbols and numbers.</div>
                    </div>

                    <div class="mb-2">
                        <label for="new_password_confirmation" class="form-label small mb-1">Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control shadow-none" placeholder="Re-enter new password" required>
                            <button class="btn btn-outline-secondary text-muted password-toggle" type="button"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                </div>
                <div class="modal-footer bg-white px-4 py-3 border-top border-light">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-dark px-4 fw-medium shadow-sm">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>