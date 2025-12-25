@extends('layouts.admin')
@section('title', 'Profile Settings')
@section('content')
@include('components.sweetAlert')
<div class="container-fluid">
    <div class="row min-vh-100">
        @include('admin.pages.profile.sidebar')
        <div class="col-md-9 p-4" style="margin-left: 280px;">
            <form action="{{ route('admin.profile.update') }}" method="POST" class="mb-3">
                @csrf
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h4 class="fw-bold m-0"><i class="bi bi-person-circle me-2"></i>Profile Settings</h4>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </div><hr>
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
        </div>
    </div>
</div>
@endsection
