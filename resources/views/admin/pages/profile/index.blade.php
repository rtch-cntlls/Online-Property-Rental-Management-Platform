@extends('layouts.admin')

@section('title', 'Profile Settings')
@section('page_heading', 'Profile Settings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/profile.css') }}">
@endpush

@section('content')
@include('components.sweetAlert')

@php
    $adminName = trim((string) ($admin->name ?? 'Administrator'));
    $initial = mb_strtoupper(mb_substr($adminName !== '' ? $adminName : 'A', 0, 1));
    $imageRaw = $admin->profile_image ?? null;
    $avatarUrl = !empty($imageRaw)
        ? (\Illuminate\Support\Str::startsWith($imageRaw, ['http://', 'https://', '/'])
            ? $imageRaw
            : asset('admins/' . ltrim($imageRaw, '/')))
        : null;
    $isActive = (bool) ($admin->is_active ?? true);
    $hasPhone = !empty($admin->phone);
    $hasAvatar = !empty($avatarUrl);
    $profileCompleteness = 2 + (int) $hasPhone + (int) $hasAvatar;
@endphp

<div class="admin-profile-page">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-end justify-content-between gap-3 pb-3 mb-4 border-bottom dash-header">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h2 class="dash-heading fw-bold mb-0">
                    Admin Profile Settings
                </h2>
                <span class="profile-status-pill rounded-pill fw-semibold {{ $isActive ? 'is-active' : 'is-inactive' }}">
                    {{ $isActive ? 'Active Account' : 'Inactive Account' }}
                </span>
            </div>
            <p class="dash-subtitle mb-0">
                Manage your administrator identity, primary contact info, avatar, and password security.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <button type="button"
                    class="btn profile-btn-secondary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal"
                    data-bs-target="#changePasswordModal">
                <span>Change Password</span>
            </button>

            <button type="submit"
                    form="profileForm"
                    class="btn profile-btn-primary btn-sm rounded-3 px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <span>Save Changes</span>
            </button>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="row g-4">

        <!-- Left Column: Identity Card & Security Readiness -->
        <div class="col-12 col-lg-4">
            <div class="d-flex flex-column gap-4">

                <!-- Identity Card -->
                <section class="profile-card rounded-4 bg-white border overflow-hidden">
                    <div class="profile-banner"></div>

                    <div class="px-4 pb-4 text-center profile-identity-body">
                        <form action="{{ route('admin.profile.updateImage') }}"
                              method="POST"
                              enctype="multipart/form-data"
                              id="avatarForm">
                            @csrf

                            <div class="position-relative d-inline-block mb-3">
                                @if($avatarUrl)
                                    <img src="{{ $avatarUrl }}"
                                         alt="{{ $adminName }}"
                                         width="104"
                                         height="104"
                                         id="avatarPreview"
                                         class="profile-avatar shadow-sm rounded-circle object-fit-cover">
                                @else
                                    <span id="avatarInitial"
                                          class="profile-avatar shadow-sm-fallback rounded-circle fw-bold"
                                          aria-hidden="true">
                                        {{ $initial }}
                                    </span>
                                    <img src=""
                                         alt="{{ $adminName }}"
                                         width="104"
                                         height="104"
                                         id="avatarPreview"
                                         class="profile-avatar shadow-sm rounded-circle object-fit-cover d-none">
                                @endif

                                <label for="profile_image"
                                       class="profile-camera-btn rounded-circle d-flex align-items-center justify-content-center"
                                       title="Upload profile photo"
                                       aria-label="Upload profile photo">
                                    <i class="bi bi-camera-fill"></i>
                                </label>

                                <input type="file"
                                       name="profile_image"
                                       id="profile_image"
                                       class="d-none"
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                            </div>
                        </form>

                        @error('profile_image')
                            <div class="profile-inline-error mb-2">
                                {{ $message }}
                            </div>
                        @enderror

                        <h3 class="profile-name fw-bold mb-1">
                            {{ $adminName }}
                        </h3>
                        <span class="profile-email d-block mb-3">
                            {{ $admin->email }}
                        </span>

                        <div class="d-flex justify-content-center flex-wrap gap-2">
                            <span class="profile-role-pill rounded-pill fw-semibold">
                                Super Administrator
                            </span>
                            <span class="profile-id-pill rounded-pill fw-semibold">
                                Admin #{{ $admin->id }}
                            </span>
                        </div>
                    </div>

                    <div class="profile-meta-footer px-4 py-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2 profile-meta-row">
                            <span>Member Since</span>
                            <strong class="profile-meta-val">
                                {{ optional($admin->created_at)->format('M d, Y') ?? 'N/A' }}
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center profile-meta-row">
                            <span>Profile Completeness</span>
                            <strong class="profile-meta-val">
                                {{ $profileCompleteness }}/4 Sections
                            </strong>
                        </div>
                    </div>
                </section>

                <!-- Account Checklist -->
                <section class="profile-card rounded-4 bg-white border p-4">
                    <span class="profile-eyebrow text-uppercase fw-bold d-block mb-1">
                        Account Posture
                    </span>
                    <h4 class="profile-section-title fw-bold mb-3">
                        Credential Checklist
                    </h4>

                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 profile-checklist">
                        <li class="d-flex align-items-center justify-content-between">
                            <span>Verified Primary Email</span>
                            <span class="profile-check-badge is-ok rounded-pill fw-semibold">Active</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between">
                            <span>Contact Phone Number</span>
                            <span class="profile-check-badge {{ $hasPhone ? 'is-ok' : 'is-warn' }} rounded-pill fw-semibold">
                                {{ $hasPhone ? 'Set' : 'Missing' }}
                            </span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between">
                            <span>Administrator Avatar</span>
                            <span class="profile-check-badge {{ $hasAvatar ? 'is-ok' : 'is-muted' }} rounded-pill fw-semibold">
                                {{ $hasAvatar ? 'Uploaded' : 'Initial Only' }}
                            </span>
                        </li>
                    </ul>
                </section>

            </div>
        </div>

        <!-- Right Column: Personal Details Form -->
        <div class="col-12 col-lg-8">
            <section class="profile-card rounded-4 bg-white border p-4">
                <div class="pb-3 mb-4 border-bottom profile-card-header">
                    <span class="profile-eyebrow text-uppercase fw-bold d-block">
                        Account Information
                    </span>
                    <h3 class="profile-section-title fw-bold mb-0">
                        Personal Details
                    </h3>
                </div>

                <form action="{{ route('admin.profile.update') }}"
                      method="POST"
                      id="profileForm"
                      novalidate>
                    @csrf

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label profile-label fw-semibold">
                                Full Name <span class="profile-req">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $admin->name) }}"
                                   class="form-control profile-input rounded-3 py-2 @error('name') is-invalid @enderror"
                                   placeholder="Enter full name"
                                   required
                                   autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label profile-label fw-semibold">
                                Email Address <span class="profile-req">*</span>
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $admin->email) }}"
                                   class="form-control profile-input rounded-3 py-2 @error('email') is-invalid @enderror"
                                   placeholder="admin@example.com"
                                   required
                                   autocomplete="email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="phone" class="form-label profile-label fw-semibold">
                                Phone Number
                            </label>
                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone', $admin->phone) }}"
                                   class="form-control profile-input rounded-3 py-2 @error('phone') is-invalid @enderror"
                                   placeholder="+63 9XX XXX XXXX"
                                   autocomplete="tel">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="role" class="form-label profile-label fw-semibold">
                                Account Role
                            </label>
                            <input type="text"
                                   id="role"
                                   value="Super Administrator"
                                   class="form-control profile-input is-readonly rounded-3 py-2"
                                   readonly
                                   disabled>
                        </div>

                        <div class="col-12 mt-3">
                            <div class="profile-notice-box rounded-3 border p-3">
                                <span class="profile-notice-title fw-semibold d-block mb-1">
                                    Security &amp; Sign-In Notice
                                </span>
                                <p class="profile-notice-text mb-0">
                                    Your email address is used for administrator sign-in and account recovery alerts. Keep your phone number current if you need fast verification or support follow-up.
                                </p>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        </div>

    </div>
</div>

@include('admin.pages.profile.change-password')
@endsection

@push('scripts')
    <script src="{{ asset('script/admin/profile.js') }}"></script>
@endpush