@extends('layouts.admin')
@section('title', 'Profile Settings')

@section('content')
@include('components.sweetAlert')

<div class="">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="letter-spacing: -0.02em; font-size: 1.25rem;">
                            <i class="bi bi-person-gear me-2 text-primary"></i>Account Information
                        </h4>
                        <p class="text-muted mb-0" style="font-size: 0.78rem;">Update your primary administrative identification profile metrics and contact nodes.</p>
                    </div>
                    <button type="submit" class="btn btn-dark btn-sm px-3 d-inline-flex align-items-center hover-lift shadow-sm" style="border-radius: 7px; height: 34px; font-weight: 500; font-size: 0.8rem;">
                        <i class="bi bi-check2-circle me-1"></i> Save Changes
                    </button>
                </div>

                <div class="card border-0 shadow-sm" style="border-radius: 12px; background: #ffffff;">
                    <div class="card-body p-4">
                        <div class="row g-3">
                            
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">Full Name</label>
                                <div class="input-group custom-group-focus">
                                    <span class="input-group-text bg-white border-end-0 text-muted px-2" style="border-radius: 7px 0 0 7px; border-color: #cbd5e1; font-size: 0.82rem;">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-1 @error('name') is-invalid @enderror" 
                                           id="name" name="name" style="border-radius: 0 7px 7px 0; height: 36px; font-size: 0.82rem;"
                                           value="{{ old('name', Auth::guard('admin')->user()->name) }}" placeholder="Enter full name" required>
                                    @error('name')
                                        <div class="invalid-feedback" style="font-size: 0.75rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">Email Address</label>
                                <div class="input-group custom-group-focus">
                                    <span class="input-group-text bg-white border-end-0 text-muted px-2" style="border-radius: 7px 0 0 7px; border-color: #cbd5e1; font-size: 0.82rem;">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" class="form-control border-start-0 ps-1 @error('email') is-invalid @enderror" 
                                           id="email" name="email" style="border-radius: 0 7px 7px 0; height: 36px; font-size: 0.82rem;"
                                           value="{{ old('email', Auth::guard('admin')->user()->email) }}" placeholder="name@example.com" required>
                                    @error('email')
                                        <div class="invalid-feedback" style="font-size: 0.75rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">Phone Number</label>
                                <div class="input-group custom-group-focus">
                                    <span class="input-group-text bg-white border-end-0 text-muted px-2" style="border-radius: 7px 0 0 7px; border-color: #cbd5e1; font-size: 0.82rem;">
                                        <i class="bi bi-telephone"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-1 @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" style="border-radius: 0 7px 7px 0; height: 36px; font-size: 0.82rem;"
                                           value="{{ old('phone', Auth::guard('admin')->user()->phone) }}" placeholder="+63 XXX XXX XXXX">
                                    @error('phone')
                                        <div class="invalid-feedback" style="font-size: 0.75rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <div class="p-3 border-0 rounded-3 d-flex align-items-start" style="background-color: #f8fafc; border: 1px solid #e2e8f0 !important;">
                                    <i class="bi bi-info-circle-fill text-primary me-2 mt-0" style="font-size: 0.95rem;"></i>
                                    <div class="text-muted" style="line-height: 1; font-size: 0.78rem;">
                                        Your primary administrative email address serves as your secure account credential conduit. 
                                        Critical transaction notifications, authentication validation metrics, and configuration 
                                        override verification signals will routinely route to this mailbox identity. Keep it current.
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection