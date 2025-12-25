<div class="col-md-3 bg-light border-end p-3 position-fixed text-center small" 
style="top: 10; left: 0; height: 100vh; overflow-y: auto; width: 250px;">
    <img id="profilePreview"
         src="{{ Auth::guard('admin')->user()->profile_image ? asset('admins/' . Auth::guard('admin')->user()->profile_image) : asset('images/admin-avatar.png') }}"
         alt="Profile Image"
         class="rounded-circle border border-3 border-primary mb-3"
         width="70" height="70">
    <form action="{{ route('admin.profile.updateImage') }}" method="POST" enctype="multipart/form-data" class="mb-3">
        @csrf
        <input type="file" name="profile_image" id="profileImage" class="d-none" accept="image/*">
        <label for="profileImage" class="btn btn-outline-secondary btn-sm w-100" style="font-size: 12px;">
            <i class="bi bi-upload me-2"></i>Change Photo
        </label>
    </form>
    <h5 class="m-0">{{ Auth::guard('admin')->user()->name }}</h5>
    <p class="text-muted">{{ Auth::guard('admin')->user()->email }}</p><hr>
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center text-dark {{ Request::routeIs('admin.profile.index') ? 'active' : '' }}" 
               href="{{ route('admin.profile.index') }}">
                 Profile
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center text-dark {{ Request::routeIs('admin.password') ? 'active' : '' }}" 
               href="{{ route('admin.password') }}">
                 Change Password
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center text-dark {{ Request::routeIs('admin.notifications') ? 'active' : '' }}" 
               href="#">
                 Notifications
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link d-flex align-items-center text-dark {{ Request::routeIs('admin.settings') ? 'active' : '' }}" 
            href="{{ route('admin.settings.index') }}">
                 Site Settings
            </a>
        </li>
        <li class="nav-item mt-4">
            <a class="nav-link d-flex align-items-center text-danger" href="{{ route('admin.logout') }}">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </li>        
    </ul>
</div>
<script>
    document.getElementById('profileImage').addEventListener('change', function(){
        const [file] = this.files;
        if(file){
            document.getElementById('profilePreview').src = URL.createObjectURL(file);
            this.form.submit();
        }
    });
</script>