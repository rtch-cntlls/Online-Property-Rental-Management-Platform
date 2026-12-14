@extends('layouts.admin')

@section('title', 'Global Settings & SEO')
@section('page_heading', 'Global Settings & SEO')

@section('content')
@include('components.sweetAlert')

@php
    $siteNameValue = (string) old('site_name', $settings->site_name ?? '');
    $logoRaw = $settings->site_logo ?? null;
    $faviconRaw = $settings->favicon ?? null;

    $logoUrl = !empty($logoRaw)
        ? (\Illuminate\Support\Str::startsWith($logoRaw, ['http://', 'https://', '/'])
            ? $logoRaw
            : asset('settings/' . ltrim($logoRaw, '/')))
        : null;

    $faviconUrl = !empty($faviconRaw)
        ? (\Illuminate\Support\Str::startsWith($faviconRaw, ['http://', 'https://', '/'])
            ? $faviconRaw
            : asset('settings/' . ltrim($faviconRaw, '/')))
        : null;
@endphp

<div class="admin-settings-page">
    <form action="{{ route('admin.settings.update') }}"
          method="POST"
          enctype="multipart/form-data"
          id="settingsForm"
          novalidate>
        @csrf

        <!-- Page Header -->
        <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-end justify-content-between gap-3 pb-3 mb-4 border-bottom dash-header">
            <div>
                <h2 class="dash-heading fw-bold mb-1">
                    Brand &amp; Site Settings
                </h2>
                <p class="dash-subtitle mb-0">
                    Configure site identity, brand logo, browser favicon, and live tab preview.
                </p>
            </div>

            <div class="flex-shrink-0">
                <button type="submit"
                        class="btn settings-save-btn btn-sm rounded-3 px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                    <i class="bi bi-check2-circle"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </div>

        <div class="row g-4">

            <!-- Left Column: Site Identity & Brand Assets -->
            <div class="col-12 col-lg-8">
                <div class="d-flex flex-column gap-4">

                    <!-- Site Information Card -->
                    <section class="settings-card rounded-4 bg-white border p-4">
                        <div class="pb-3 mb-4 border-bottom settings-card-header">
                            <span class="settings-eyebrow text-uppercase fw-bold d-block">
                                Identity
                            </span>
                            <h3 class="settings-section-title fw-bold mb-0">
                                Site Information
                            </h3>
                        </div>

                        <div class="mb-0">
                            <label for="site_name" class="form-label settings-label fw-semibold">
                                Site Name <span class="settings-req">*</span>
                            </label>
                            <input type="text"
                                   id="site_name"
                                   name="site_name"
                                   value="{{ $siteNameValue }}"
                                   class="form-control settings-input rounded-3 py-2 @error('site_name') is-invalid @enderror"
                                   placeholder="e.g. Veranda Stays"
                                   required>
                            <div class="settings-help mt-2">
                                Displayed in browser tabs, email notifications, and footer branding.
                            </div>
                            @error('site_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </section>

                    <!-- Brand Assets Card -->
                    <section class="settings-card rounded-4 bg-white border p-4">
                        <div class="pb-3 mb-4 border-bottom settings-card-header">
                            <span class="settings-eyebrow text-uppercase fw-bold d-block">
                                Visual Marks
                            </span>
                            <h3 class="settings-section-title fw-bold mb-0">
                                Brand Assets
                            </h3>
                        </div>

                        <div class="row g-4">

                            <!-- Site Logo -->
                            <div class="col-12 col-md-6">
                                <div class="settings-asset-box rounded-3 border p-3 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <label for="site_logo" class="form-label settings-label fw-semibold d-block mb-3">
                                            Site Logo
                                        </label>

                                        <div class="settings-preview-stage rounded-3 border p-3 mb-3 d-flex align-items-center justify-content-center">
                                            <img src="{{ $logoUrl ?? '' }}"
                                                 alt="Site Logo Preview"
                                                 id="logoPreview"
                                                 class="settings-logo-img {{ $logoUrl ? '' : 'd-none' }}">

                                            <div id="logoPlaceholder"
                                                 class="settings-empty-preview text-center {{ $logoUrl ? 'd-none' : '' }}">
                                                <i class="bi bi-image d-block mb-1"></i>
                                                <span>No logo uploaded</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <input type="file"
                                               id="site_logo"
                                               name="site_logo"
                                               class="form-control settings-file-input rounded-3 @error('site_logo') is-invalid @enderror"
                                               accept="image/png,image/jpeg,image/jpg,image/gif,image/svg+xml,image/webp"
                                               data-preview="logoPreview"
                                               data-placeholder="logoPlaceholder"
                                               data-tab-favicon="0">
                                        <div class="settings-help mt-2">
                                            PNG, SVG, JPG, or WebP (max 2 MB).
                                        </div>
                                        @error('site_logo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Browser Favicon -->
                            <div class="col-12 col-md-6">
                                <div class="settings-asset-box rounded-3 border p-3 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <label for="favicon" class="form-label settings-label fw-semibold d-block mb-3">
                                            Browser Favicon
                                        </label>

                                        <div class="settings-preview-stage rounded-3 border p-3 mb-3 d-flex align-items-center justify-content-center">
                                            <div class="settings-favicon-frame rounded-3 border bg-white d-flex align-items-center justify-content-center">
                                                <img src="{{ $faviconUrl ?? '' }}"
                                                     alt="Favicon Preview"
                                                     id="faviconPreview"
                                                     class="settings-favicon-img {{ $faviconUrl ? '' : 'd-none' }}">

                                                <div id="faviconPlaceholder"
                                                     class="settings-empty-favicon {{ $faviconUrl ? 'd-none' : '' }}">
                                                    <i class="bi bi-app"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <input type="file"
                                               id="favicon"
                                               name="favicon"
                                               class="form-control settings-file-input rounded-3 @error('favicon') is-invalid @enderror"
                                               accept="image/png,image/x-icon,image/vnd.microsoft.icon"
                                               data-preview="faviconPreview"
                                               data-placeholder="faviconPlaceholder"
                                               data-tab-favicon="1">
                                        <div class="settings-help mt-2">
                                            PNG or ICO square icon (max 1 MB).
                                        </div>
                                        @error('favicon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                        </div>
                    </section>

                </div>
            </div>

            <!-- Right Column: Live Browser Preview & Asset Guidelines -->
            <div class="col-12 col-lg-4">
                <div class="d-flex flex-column gap-4">

                    <!-- Browser Tab Preview Card -->
                    <section class="settings-card rounded-4 bg-white border p-4">
                        <span class="settings-eyebrow text-uppercase fw-bold d-block mb-1">
                            Live Preview
                        </span>
                        <h3 class="settings-section-title fw-bold mb-3">
                            Browser Tab Appearance
                        </h3>

                        <div class="settings-browser-mock rounded-3 border overflow-hidden">
                            <div class="settings-browser-bar px-3 py-2 border-bottom d-flex align-items-center gap-2">
                                <span class="settings-browser-dot"></span>
                                <span class="settings-browser-dot"></span>
                                <span class="settings-browser-dot"></span>

                                <div class="settings-tab-chip rounded-top px-3 py-1 ms-2 d-flex align-items-center gap-2 text-truncate">
                                    <img src="{{ $faviconUrl ?? '' }}"
                                         alt=""
                                         id="tabFaviconPreview"
                                         class="settings-tab-icon {{ $faviconUrl ? '' : 'd-none' }}">
                                    <i class="bi bi-globe2 settings-tab-fallback {{ $faviconUrl ? 'd-none' : '' }}"
                                       id="tabFaviconFallback"></i>
                                    <span id="liveSiteNamePreview" class="text-truncate">
                                        {{ $siteNameValue !== '' ? $siteNameValue : 'Your Site Name' }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-3 bg-white">
                                <span class="settings-preview-caption d-block">
                                    Updates live as you type your site name or select a new favicon.
                                </span>
                            </div>
                        </div>
                    </section>

                    <!-- Asset Guidelines Card -->
                    <section class="settings-card rounded-4 bg-white border p-4">
                        <span class="settings-eyebrow text-uppercase fw-bold d-block mb-1">
                            Best Practices
                        </span>
                        <h3 class="settings-section-title fw-bold mb-3">
                            Asset Guidelines
                        </h3>

                        <ul class="list-unstyled d-flex flex-column gap-3 mb-0 settings-guidelines">
                            <li>
                                <strong class="d-block">Transparent Logos</strong>
                                <span>Use crisp PNG or SVG files so your logo blends cleanly against light and dark surfaces.</span>
                            </li>
                            <li>
                                <strong class="d-block">Square Favicons</strong>
                                <span>Choose a 32x32 px or 64x64 px square icon so browser tabs stay sharp and legible.</span>
                            </li>
                            <li>
                                <strong class="d-block">File Size Limits</strong>
                                <span>Keep logos under 2 MB and favicons under 1 MB for fast admin and public page loads.</span>
                            </li>
                        </ul>
                    </section>

                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('script/admin/settings.js') }}"></script>
@endpush