@extends('layouts.admin')
@section('title', 'Profile Settings')
@section('content')
@include('components.sweetAlert')
<div class="container-fluid">
    <div class="row min-vh-100">
        @include('admin.pages.profile.sidebar')
        <div class="col-md-9 p-4" style="margin-left: 280px;">
            <form action="{{ route('admin.profile.updatePassword') }}" method="POST">
                @csrf
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h4 class="fw-bold m-0"><i class="fas fa-lock me-2"></i>Change Password</h4>
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-key me-1"></i> Update Password
                    </button>                    
                </div><hr>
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
@endsection
