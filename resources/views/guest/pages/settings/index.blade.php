@extends('layouts.guest')
@section('title', 'Account Settings & Profile')

@section('content')
@include('components.sweetAlert')

@php
    $accountUser = $user ?? auth()->user();
    $initial = strtoupper(substr((string) ($accountUser->name ?? 'U'), 0, 1));
    $avatarPath = $accountUser->avatar ?? null;
    $avatarSrc = $avatarPath
        ? (\Illuminate\Support\Str::startsWith($avatarPath, ['http://', 'https://', '/'])
            ? $avatarPath
            : asset($avatarPath))
        : null;
@endphp

<section class="settings-section py-5">
    <div class="container px-3 px-lg-5 my-lg-2">

        <!-- Profile Header Card -->
        <div class="settings-header-card rounded-4 bg-white border p-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                @if($avatarSrc)
                    <img src="{{ $avatarSrc }}"
                         alt="{{ $accountUser->name }} Avatar"
                         class="settings-avatar rounded-circle border object-fit-cover flex-shrink-0">
                @else
                    <div class="settings-avatar settings-avatar-fallback rounded-circle fw-bold d-flex align-items-center justify-content-center flex-shrink-0">
                        {{ $initial }}
                    </div>
                @endif

                <div class="overflow-hidden">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h1 class="settings-name fw-bold text-brand-ink text-truncate mb-0">
                            {{ $accountUser->name }}
                        </h1>

                        @if(!empty($accountUser->is_verified))
                            <span class="settings-verified-pill rounded-pill fw-semibold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-patch-check-fill"></i>
                                <span>Verified</span>
                            </span>
                        @endif
                    </div>

                    <p class="settings-meta text-brand-muted text-truncate mb-0">
                        <span>{{ $accountUser->email }}</span>
                        <span class="mx-1">·</span>
                        <span class="settings-role-tag text-uppercase fw-semibold text-brand-primary">
                            {{ $accountUser->role ?? 'user' }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <button type="button"
                        class="btn btn-brand-primary btn-sm rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 settings-edit-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#editProfileModal">
                    <i class="bi bi-pencil-square"></i>
                    <span>Edit Profile</span>
                </button>
            </div>
        </div>

        <div class="row g-4">

            <!-- Left Column: Account Details -->
            <div class="col-lg-4">
                <div class="settings-panel rounded-4 bg-white border p-4 h-100">
                    <span class="settings-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-1">
                        Profile Summary
                    </span>
                    <h2 class="settings-panel-title fw-bold text-brand-ink mb-3">
                        Account Information
                    </h2>

                    <div class="d-flex flex-column gap-3">
                        <div>
                            <span class="settings-field-label text-uppercase fw-bold text-brand-muted d-block mb-1">Full Name</span>
                            <p class="settings-field-value fw-semibold text-brand-ink mb-0">{{ $accountUser->name }}</p>
                        </div>

                        <div class="border-top pt-3 settings-divider">
                            <span class="settings-field-label text-uppercase fw-bold text-brand-muted d-block mb-1">Email Address</span>
                            <p class="settings-field-value fw-semibold text-brand-ink text-break mb-0">{{ $accountUser->email }}</p>
                        </div>

                        <div class="border-top pt-3 settings-divider">
                            <span class="settings-field-label text-uppercase fw-bold text-brand-muted d-block mb-1">Account Role</span>
                            <p class="settings-field-value fw-semibold text-brand-primary text-capitalize mb-0">
                                {{ $accountUser->role ?? 'user' }}
                            </p>
                        </div>

                        <div class="border-top pt-3 settings-divider">
                            <span class="settings-field-label text-uppercase fw-bold text-brand-muted d-block mb-1">Authentication Type</span>
                            <p class="settings-field-value text-brand-ink mb-0 d-inline-flex align-items-center gap-2">
                                @if(!empty($accountUser->google_id))
                                    <i class="bi bi-google text-brand-primary"></i>
                                    <span>Google Sign-In</span>
                                @else
                                    <i class="bi bi-envelope text-brand-primary"></i>
                                    <span>Email &amp; Password</span>
                                @endif
                            </p>
                        </div>

                        <div class="border-top pt-3 settings-divider">
                            <span class="settings-field-label text-uppercase fw-bold text-brand-muted d-block mb-1">Member Since</span>
                            <p class="settings-field-value text-brand-ink mb-0">
                                {{ optional($accountUser->created_at)->format('F d, Y') ?? '—' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Hosting & Security -->
            <div class="col-lg-8">
                <div class="d-flex flex-column gap-4">

                    @if(($accountUser->role ?? 'user') !== 'host')
                        <div class="settings-host-banner rounded-4 p-4 p-sm-4">
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                <div>
                                    <span class="settings-banner-eyebrow text-uppercase fw-semibold d-block mb-1">
                                        Host Program
                                    </span>
                                    <h2 class="settings-banner-title fw-bold text-white mb-1">Become a Host</h2>
                                    <p class="settings-banner-copy mb-0">
                                        List your properties, manage booking calendars, and earn rental income on your schedule.
                                    </p>
                                </div>

                                <div class="flex-shrink-0">
                                    <a href="{{ route('guest.upgrade.form') }}"
                                       class="btn settings-banner-btn fw-semibold rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2">
                                        <span>Register as Host</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="settings-panel rounded-4 bg-white border p-4">
                        <div class="mb-3">
                            <span class="settings-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-1">
                                Credentials
                            </span>
                            <h2 class="settings-panel-title fw-bold text-brand-ink mb-0">
                                Security &amp; Access
                            </h2>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <a href="#"
                               class="settings-action-row text-decoration-none rounded-3 border p-3 d-flex align-items-center justify-content-between gap-3"
                               data-bs-toggle="modal"
                               data-bs-target="#editProfileModal">
                                <div>
                                    <span class="settings-row-title fw-semibold text-brand-ink d-block">Profile &amp; Sign-In Details</span>
                                    <span class="settings-row-desc text-brand-muted d-block">Update your display name or review account security settings.</span>
                                </div>
                                <i class="bi bi-chevron-right settings-row-chevron"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

@include('guest.pages.settings.edit')
@endsection