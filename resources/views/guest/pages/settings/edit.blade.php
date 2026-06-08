<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 450px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf

                <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-start">
                    <div>
                        <h4 class="fw-bold mb-1 text-dark" id="editProfileLabel" style="letter-spacing: -0.5px; font-size: 1.35rem;">Edit Profile</h4>
                        <p class="text-muted small mb-0">Keep your personal account information accurate and up to date.</p>
                    </div>
                    <button type="button" class="btn-close shadow-none m-0 p-2" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">

                    <div class="mb-3.5">
                        <label class="form-label small fw-bold text-uppercase text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">Full Name</label>
                        <div class="input-group custom-input-group rounded-3 border px-2">
                            <span class="input-group-text bg-transparent border-0 text-muted pe-1">
                                <i class="fas fa-user style-icon"></i>
                            </span>
                            <input type="text" name="name" class="form-control bg-transparent border-0 py-2.5 shadow-none text-dark fw-medium" 
                                   value="{{ auth()->user()->name }}" required placeholder="Enter your full name" style="font-size: 0.9rem;">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-uppercase text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">Email Address</label>
                        <div class="input-group custom-input-group rounded-3 border px-2">
                            <span class="input-group-text bg-transparent border-0 text-muted pe-1">
                                <i class="fas fa-envelope style-icon"></i>
                            </span>
                            <input type="email" name="email" class="form-control bg-transparent border-0 py-2.5 shadow-none text-dark fw-medium" 
                                   value="{{ auth()->user()->email }}" required placeholder="yourname@example.com" style="font-size: 0.9rem;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 p-4 pt-0 d-flex gap-2">
                    <button type="button" class="btn btn-light text-secondary fw-semibold py-2.5 flex-grow-1 border" 
                            style="border-radius: 10px; font-size: 0.88rem;" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-dark fw-semibold py-2.5 flex-grow-1 shadow-sm" 
                            style="border-radius: 10px; font-size: 0.88rem; background: #0f172a;">
                        Save Changes
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
