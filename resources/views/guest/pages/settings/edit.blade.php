<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-0 text-dark" id="editProfileLabel" style="letter-spacing: -0.5px;">Edit Profile</h4>
                        <p class="text-muted small mb-0">Update your account information</p>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase text-muted mb-1" style="font-size: 0.75rem;">Full Name</label>
                        <div class="input-group bg-light rounded-3 px-2 border">
                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="fas fa-user small"></i></span>
                            <input type="text" name="name" class="form-control bg-transparent border-0 py-2 shadow-none" 
                                   value="{{ auth()->user()->name }}" required placeholder="Enter your name">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase text-muted mb-1" style="font-size: 0.75rem;">Email Address</label>
                        <div class="input-group bg-light rounded-3 px-2 border">
                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="fas fa-envelope small"></i></span>
                            <input type="email" name="email" class="form-control bg-transparent border-0 py-2 shadow-none" 
                                   value="{{ auth()->user()->email }}" required placeholder="name@example.com">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-link text-decoration-none text-muted fw-semibold flex-grow-1" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark fw-semibold px-4 py-2 flex-grow-1" style="border-radius: 0.75rem;">
                        Save Changes
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>