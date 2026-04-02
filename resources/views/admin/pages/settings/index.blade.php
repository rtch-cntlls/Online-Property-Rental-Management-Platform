@extends('layouts.admin')
@section('title', 'Site Settings')

@section('content')
@include('components.sweetAlert')

<div class="container-fluid">
    <div class="row min-vh-100">
        @include('admin.pages.profile.sidebar')
        <div class="col-md-9 p-5" style="margin-left: 300px;">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf      
                
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="fw-bold mb-1 text-dark">
                            <i class="bi bi-sliders2-vertical me-2 text-primary"></i>Global Site Settings
                        </h4>
                        <p class="text-muted small mb-0">Configure your website's identity, contact details, and system behavior.</p>
                    </div>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm transition-all hover-lift">
                        <i class="bi bi-save2 me-1"></i> Save Configuration
                    </button>
                </div>

                <div class="row g-4">
                    
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-header bg-white border-0 pt-4 px-4">
                                <h6 class="fw-bold m-0"><i class="bi bi-palette me-2 text-primary"></i>Branding</h6>
                            </div>
                            <div class="card-body px-4 pb-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-secondary">Site Name</label>
                                    <input type="text" name="site_name" class="form-control @error('site_name') is-invalid @enderror" value="{{ old('site_name', $settings->site_name ?? '') }}" placeholder="e.g. My Awesome App">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-secondary">Tagline</label>
                                    <input type="text" name="tagline" class="form-control" value="{{ old('tagline', $settings->tagline ?? '') }}" placeholder="e.g. Real Estate Marketplace">
                                </div>
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-semibold small text-secondary">Site Logo</label>
                                        <div class="upload-placeholder p-2 border rounded-3 text-center bg-light">
                                            <img id="logoPreview" src="{{ ($settings && $settings->site_logo) ? asset('settings/'.$settings->site_logo) : '#' }}" class="img-fluid rounded mb-2" style="max-height: 60px; {{ ($settings && $settings->site_logo) ? '' : 'display:none;' }}">
                                            <input type="file" name="site_logo" class="form-control form-control-sm" onchange="previewImage(event, 'logoPreview')">
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-semibold small text-secondary">Favicon</label>
                                        <div class="upload-placeholder p-2 border rounded-3 text-center bg-light">
                                            <img id="faviconPreview" src="{{ ($settings && $settings->favicon) ? asset('settings/'.$settings->favicon) : '#' }}" class="img-fluid rounded mb-2" style="max-height: 32px; {{ ($settings && $settings->favicon) ? '' : 'display:none;' }}">
                                            <input type="file" name="favicon" class="form-control form-control-sm" onchange="previewImage(event, 'faviconPreview')">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-header bg-white border-0 pt-4 px-4">
                                <h6 class="fw-bold m-0"><i class="bi bi-geo-alt me-2 text-primary"></i>Localization & Defaults</h6>
                            </div>
                            <div class="card-body px-4 pb-4">
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-semibold small text-secondary">Currency</label>
                                        <input type="text" name="default_currency" class="form-control" value="{{ old('default_currency', $settings->default_currency ?? 'PHP') }}">
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-semibold small text-secondary">Timezone</label>
                                        <select name="default_timezone" class="form-select">
                                            <option value="Asia/Manila" {{ ($settings->default_timezone ?? '') == 'Asia/Manila' ? 'selected' : '' }}>Asia/Manila</option>
                                            <option value="UTC" {{ ($settings->default_timezone ?? '') == 'UTC' ? 'selected' : '' }}>UTC</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-header bg-white border-0 pt-4 px-4">
                                <h6 class="fw-bold m-0"><i class="bi bi-cpu me-2 text-primary"></i>System Control</h6>
                            </div>
                            <div class="card-body px-4 pb-4">
                                <label class="form-label fw-semibold small text-secondary d-block mb-3">Notification Channels</label>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" role="switch" name="enable_email_notifications" id="emailSwitch" {{ ($settings->enable_email_notifications ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label ms-2" for="emailSwitch">Enable Email Alerts</label>
                                </div>
                                <div class="form-check form-switch mb-4">
                                    <input class="form-check-input" type="checkbox" role="switch" name="enable_sms_notifications" id="smsSwitch" {{ ($settings->enable_sms_notifications ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label ms-2" for="smsSwitch">Enable SMS Alerts</label>
                                </div>

                                <hr class="my-4 opacity-50">

                                <div class="d-flex align-items-center mb-3">
                                    <label class="form-label fw-semibold small text-secondary m-0">Maintenance Mode</label>
                                    <div class="form-check form-switch ms-auto">
                                        <input class="form-check-input" type="checkbox" role="switch" name="maintenance_mode" id="maintenanceSwitch" {{ ($settings->maintenance_mode ?? false) ? 'checked' : '' }}>
                                    </div>
                                </div>
                                
                                <div class="p-3 bg-warning bg-opacity-10 rounded-3 border border-warning border-opacity-25">
                                    <label class="form-label fw-bold text-warning small mb-2">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Maintenance Message
                                    </label>
                                    <textarea class="form-control border-0 bg-transparent p-0" name="maintenance_message" rows="4" placeholder="Briefly explain the downtime to your users...">{{ $settings->maintenance_message ?? '' }}</textarea>
                                </div>
                                <p class="text-muted mt-2" style="font-size: 0.75rem;">When active, users will see this message instead of the website homepage.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .form-control, .form-select {
        border-color: #e2e8f0;
        padding: 0.6rem 0.8rem;
        font-size: 0.9rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: none;
    }
    .form-check-input:checked {
        background-color: #3b82f6;
        border-color: #3b82f6;
    }
    .hover-lift { transition: all 0.2s ease; }
    .hover-lift:hover { transform: translateY(-2px); }
</style>
@endsection