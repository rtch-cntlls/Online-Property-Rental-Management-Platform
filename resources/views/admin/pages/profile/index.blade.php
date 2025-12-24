@extends('layouts.admin')
@section('title', 'Profile Settings • E-rent')
@section('content')
<div class="container-fluid">
    <div class="row min-vh-100">
        @include('admin.pages.profile.sidebar')
        <div class="col-md-9 p-4" style="margin-left: 280px; overflow-y:auto; max-height:100vh;">
            <form action="{{ route('admin.profile.update') }}" method="POST" class="mb-3">
                @csrf
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="m-0">Profile Settings</h3>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>                    
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="{{ Auth::guard('admin')->user()->name }}" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="{{ Auth::guard('admin')->user()->email }}" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   value="{{ Auth::guard('admin')->user()->phone }}">
                        </div>
                    </div>
                </div>
            </form>
            <hr>
            <form action="{{ route('admin.profile.updatePassword') }}" method="POST">
                @csrf
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 class="m-0">Change Password</h4>
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-key me-1"></i> Update Password
                    </button>                    
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="new_password" class="form-label">New Password</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                            <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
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
@endsection
