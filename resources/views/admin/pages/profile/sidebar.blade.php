<div class="col-md-3 bg-light border-end p-3 position-fixed text-center" style="top: 10; left: 0; height: 100vh; overflow-y: auto; width: 250px;">
    <img id="profilePreview"
         src="{{ Auth::guard('admin')->user()->profile_image ? asset('admins/' . Auth::guard('admin')->user()->profile_image) : asset('images/admin-avatar.png') }}"
         alt="Profile Image"
         class="rounded-circle border border-3 border-primary mb-3"
         width="70" height="70">
    <form action="{{ route('admin.profile.updateImage') }}" method="POST" enctype="multipart/form-data" class="mb-3">
        @csrf
        <input type="file" name="profile_image" id="profileImage" class="d-none" accept="image/*">
        <label for="profileImage" class="btn btn-outline-primary btn-sm w-100">Change Photo</label>
    </form>
    <h5 class="m-0">{{ Auth::guard('admin')->user()->name }}</h5>
    <p class="text-muted">{{ Auth::guard('admin')->user()->email }}</p>
    <ul class="nav flex-column mt-4">
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center active" href="{{ route('admin.profile.index') }}">
                <i class="fas fa-user-cog me-2"></i> Profile
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center" href="#">
                <i class="fas fa-shield-alt me-2"></i> Security
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center" href="#">
                <i class="fas fa-bell me-2"></i> Notifications
            </a>
        </li>
        <li class="nav-item mt-4">
            <a class="nav-link d-flex align-items-center text-danger" href="{{ route('admin.logout') }}">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </li>
    </ul>
</div>