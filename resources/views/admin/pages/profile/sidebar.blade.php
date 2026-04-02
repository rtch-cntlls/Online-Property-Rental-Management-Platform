<div class="col-md-3 bg-white border-end p-4 position-fixed shadow-sm" 
style="top: 10; left: 0; height: 100vh; overflow-y: auto; width: 300px;">
    
    <div class="text-center mb-4 pt-3">
        <div class="position-relative d-inline-block">
            <img id="profilePreview"
                 src="{{ Auth::guard('admin')->user()->profile_image ? asset('admins/' . Auth::guard('admin')->user()->profile_image) : asset('images/admin-avatar.png') }}"
                 alt="Profile Image"
                 class="rounded-circle border border-4 border-white shadow-sm mb-3"
                 style="width: 100px; height: 100px; object-fit: cover;">
            
            <form action="{{ route('admin.profile.updateImage') }}" method="POST" enctype="multipart/form-data" id="imageForm">
                @csrf
                <input type="file" name="profile_image" id="profileImage" class="d-none" accept="image/*">
                <label for="profileImage" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" 
                       style="width: 32px; height: 32px; cursor: pointer; border: 3px solid #fff; margin-bottom: 15px;">
                    <i class="bi bi-camera-fill" style="font-size: 0.8rem;"></i>
                </label>
            </form>
        </div>
        
        <h5 class="fw-bold text-dark m-0">{{ Auth::guard('admin')->user()->name }}</h5>
        <p class="text-muted small mb-0">{{ Auth::guard('admin')->user()->email }}</p>
    </div>

    <hr class="my-4 opacity-50">

    <div class="nav-container">
        <p class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.65rem; letter-spacing: 0.08rem;">Account Management</p>
        
        <ul class="nav nav-pills flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link d-flex align-items-center py-2 px-3 {{ Request::routeIs('admin.profile.index') ? 'active shadow-sm' : 'text-secondary hover-bg' }}" 
                   href="{{ route('admin.profile.index') }}">
                    <i class="bi bi-person-vcard me-3 fs-5"></i> <span>Profile Details</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link d-flex align-items-center py-2 px-3 {{ Request::routeIs('admin.password') ? 'active shadow-sm' : 'text-secondary hover-bg' }}" 
                   href="{{ route('admin.password') }}">
                    <i class="bi bi-shield-lock me-3 fs-5"></i> <span>Security & Password</span>
                </a>
            </li>
            
            <p class="text-uppercase text-muted fw-bold mt-4 mb-3" style="font-size: 0.65rem; letter-spacing: 0.08rem;">System Configuration</p>

            <li class="nav-item mb-2">
                <a class="nav-link d-flex align-items-center py-2 px-3 {{ Request::routeIs('admin.settings.index') ? 'active shadow-sm' : 'text-secondary hover-bg' }}" 
                   href="{{ route('admin.settings.index') }}">
                    <i class="bi bi-sliders2 me-3 fs-5"></i> <span>Site Settings</span>
                </a>
            </li>

            <li class="nav-item mt-5">
                <a class="nav-link d-flex align-items-center py-2 px-3 text-danger logout-link rounded-3" href="{{ route('admin.logout') }}">
                    <i class="bi bi-box-arrow-left me-3 fs-5"></i> <span>Sign Out</span>
                </a>
            </li>
        </ul>
    </div>
</div>

<style>
    /* Custom Sidebar Styling */
    .nav-link {
        transition: all 0.2s ease;
        font-weight: 500;
        font-size: 0.9rem;
        border-radius: 10px;
    }

    .nav-link.active {
        background-color: #3b82f6 !important;
        color: #fff !important;
    }

    .nav-link.hover-bg:hover {
        background-color: #f8fafc;
        color: #3b82f6 !important;
        transform: translateX(5px);
    }

    .logout-link:hover {
        background-color: #fef2f2;
        color: #dc2626 !important;
    }

    .nav-container span {
        letter-spacing: -0.01em;
    }
</style>

<script>
    document.getElementById('profileImage').addEventListener('change', function(){
        const [file] = this.files;
        if(file){
            // Optional: Add a loading spinner here
            document.getElementById('profilePreview').src = URL.createObjectURL(file);
            this.form.submit();
        }
    });
</script>