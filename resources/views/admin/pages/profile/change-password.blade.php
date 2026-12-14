<div class="modal fade"
     id="changePasswordModal"
     tabindex="-1"
     aria-labelledby="changePasswordModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content profile-modal-content rounded-4 border bg-white overflow-hidden">

            <div class="modal-header profile-modal-header border-bottom py-3 px-4">
                <div>
                    <span class="profile-eyebrow text-uppercase fw-bold d-block">
                        Account Security
                    </span>
                    <h5 class="modal-title profile-modal-title fw-bold mb-0" id="changePasswordModalLabel">
                        Change Password
                    </h5>
                </div>
                <button type="button"
                        class="btn-close shadow-none"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.profile.updatePassword') }}" method="POST" id="changePasswordForm">
                @csrf

                <div class="modal-body p-4">
                    <p class="profile-modal-lead mb-3">
                        Enter your current password and choose a strong new password of at least 8 characters.
                    </p>

                    <div class="mb-3">
                        <label for="current_password" class="form-label profile-label fw-semibold">
                            Current Password <span class="profile-req">*</span>
                        </label>
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               class="form-control profile-input rounded-3 py-2 @error('current_password') is-invalid @enderror"
                               placeholder="Enter current password"
                               required
                               autocomplete="current-password">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label profile-label fw-semibold">
                            New Password <span class="profile-req">*</span>
                        </label>
                        <input type="password"
                               id="new_password"
                               name="new_password"
                               class="form-control profile-input rounded-3 py-2 @error('new_password') is-invalid @enderror"
                               placeholder="At least 8 characters"
                               required
                               autocomplete="new-password">
                        @error('new_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label for="new_password_confirmation" class="form-label profile-label fw-semibold">
                            Confirm New Password <span class="profile-req">*</span>
                        </label>
                        <input type="password"
                               id="new_password_confirmation"
                               name="new_password_confirmation"
                               class="form-control profile-input rounded-3 py-2"
                               placeholder="Re-enter new password"
                               required
                               autocomplete="new-password">
                    </div>
                </div>

                <div class="modal-footer profile-modal-footer border-top py-3 px-4 d-flex justify-content-end gap-2">
                    <button type="button"
                            class="btn border-0 btn-sm rounded-3 px-3 py-2 fw-semibold"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit"
                            class="btn profile-btn-primary btn-sm rounded-3 px-4 py-2 fw-semibold">
                        Update Password
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>