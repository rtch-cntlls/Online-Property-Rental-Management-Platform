@php
    $modalUser = $user ?? auth()->user();
@endphp

<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered profile-modal-dialog">
        <div class="modal-content rounded-4 border shadow-sm profile-modal-content">
            <form action="{{ route('profile.update') }}" method="POST" novalidate>
                @csrf

                <div class="modal-header border-bottom px-4 pt-4 pb-3 d-flex justify-content-between align-items-start profile-modal-header">
                    <div>
                        <span class="profile-modal-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-1">
                            Account Details
                        </span>
                        <h4 class="modal-title fw-bold text-brand-ink mb-1 profile-modal-title" id="editProfileLabel">
                            Edit Profile
                        </h4>
                        <p class="text-brand-muted mb-0 profile-modal-subtitle">
                            Keep your personal account information accurate and up to date.
                        </p>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="profile_name" class="form-label fw-semibold text-brand-ink profile-modal-label">
                            Full Name
                        </label>
                        <input type="text"
                               id="profile_name"
                               name="name"
                               class="form-control rounded-3 py-2 px-3 profile-modal-input @error('name') is-invalid @enderror"
                               value="{{ old('name', $modalUser->name ?? '') }}"
                               required
                               placeholder="Enter your full name">
                        @error('name')
                            <div class="text-danger mt-1 fw-medium profile-modal-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label for="profile_email" class="form-label fw-semibold text-brand-ink profile-modal-label">
                            Email Address
                        </label>
                        <input type="email"
                               id="profile_email"
                               name="email"
                               class="form-control rounded-3 py-2 px-3 profile-modal-input @error('email') is-invalid @enderror"
                               value="{{ old('email', $modalUser->email ?? '') }}"
                               required
                               placeholder="yourname@example.com">
                        @error('email')
                            <div class="text-danger mt-1 fw-medium profile-modal-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer border-top px-4 py-3 d-flex gap-2 profile-modal-footer">
                    <button type="button"
                            class="btn btn-brand-outline fw-semibold py-2 flex-grow-1 rounded-3 profile-modal-btn"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit"
                            class="btn btn-brand-primary fw-semibold py-2 flex-grow-1 rounded-3 profile-modal-btn">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>