@extends('layouts.admin')
@section('title', 'Site Settings')
@section('content')
@include('components.sweetAlert')
<div class="container-fluid">
    <div class="row min-vh-100">
        @include('admin.pages.profile.sidebar')
        <div class="col-md-9 p-4" style="margin-left: 280px;">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf      
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h4 class="m-0 fw-bold"><i class="bi bi-gear-fill me-2"></i>Site Settings</h4>
                    <button type="submit" class="btn btn-primary btn-sm shadow-sm"><i class="bi bi-save me-1"></i>Save Settings</button>
                </div><hr>   
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="">
                            <div class="d-flex align-items-center">
                                <h5 class="m-0"><i class="bi bi-brush-fill me-2"></i>Branding</h5>
                                <span class="badge bg-info ms-2">Info</span>
                            </div>
                            <p class="text-muted small mb-3">Set your website identity, logo, and favicon.</p>
                            <div class="mb-2">
                                <label class="form-label">Site Name</label>
                                <input type="text" name="site_name" class="form-control form-control-sm @error('site_name') is-invalid @enderror" value="{{ old('site_name', $settings->site_name ?? '') }}">
                                @error('site_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Tagline</label>
                                <input type="text" name="tagline" class="form-control form-control-sm" value="{{ old('tagline', $settings->tagline ?? '') }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Site Logo</label>
                                <input type="file" name="site_logo" class="form-control form-control-sm" onchange="previewImage(event, 'logoPreview')">
                                @if($settings && $settings->site_logo)
                                    <img id="logoPreview" src="{{ asset('settings/'.$settings->site_logo) }}" class="img-fluid mt-2 rounded" width="120" alt="Site Logo">
                                @else
                                    <img id="logoPreview" class="img-fluid mt-2 rounded" width="120" style="display:none;">
                                @endif
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Favicon</label>
                                <input type="file" name="favicon" class="form-control form-control-sm" onchange="previewImage(event, 'faviconPreview')">
                                @if($settings && $settings->favicon)
                                    <img id="faviconPreview" src="{{ asset('settings/'.$settings->favicon) }}" class="img-fluid mt-2 rounded" width="32" alt="Favicon">
                                @else
                                    <img id="faviconPreview" class="img-fluid mt-2 rounded" width="32" style="display:none;">
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="">
                            <div class="d-flex align-items-center">
                                <h5 class="m-0"><i class="bi bi-envelope-fill me-2"></i>Contact & Defaults</h5>
                                <span class="badge bg-info ms-2">Info</span>
                            </div>
                            <p class="text-muted small mb-3">Manage contact information, timezone, and currency.</p>
                            <div class="mb-2">
                                <label class="form-label">Contact Email</label>
                                <input type="email" name="contact_email" class="form-control form-control-sm" value="{{ old('contact_email', $settings->contact_email ?? '') }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Contact Phone</label>
                                <input type="text" name="contact_phone" class="form-control form-control-sm" value="{{ old('contact_phone', $settings->contact_phone ?? '') }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Default Timezone</label>
                                <select name="default_timezone" class="form-select form-select-sm">
                                    <option value="Asia/Manila" {{ ($settings->default_timezone ?? '') == 'Asia/Manila' ? 'selected' : '' }}>Asia/Manila</option>
                                    <option value="UTC" {{ ($settings->default_timezone ?? '') == 'UTC' ? 'selected' : '' }}>UTC</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Default Currency</label>
                                <input type="text" name="default_currency" class="form-control form-control-sm" value="{{ old('default_currency', $settings->default_currency ?? 'PHP') }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="">
                            <div class="d-flex align-items-center">
                                <h5 class="m-0"><i class="bi bi-bell-fill me-2"></i>Notifications & Maintenance</h5>
                                <span class="badge bg-warning ms-2">Important</span>
                            </div>
                            <p class="text-muted small mb-3">Manage notifications and site maintenance mode.</p>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="1" name="enable_email_notifications" id="emailNotifications" {{ ($settings->enable_email_notifications ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="emailNotifications"><i class="bi bi-envelope-fill me-1"></i>Email Notifications</label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="1" name="enable_sms_notifications" id="smsNotifications" {{ ($settings->enable_sms_notifications ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="smsNotifications"><i class="bi bi-chat-dots-fill me-1"></i>SMS Notifications</label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" value="1" name="maintenance_mode" id="maintenanceMode" {{ ($settings->maintenance_mode ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="maintenanceMode"><i class="bi bi-tools me-1"></i>Maintenance Mode</label>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-exclamation-triangle-fill me-1"></i>Maintenance Message</label>
                                <textarea class="form-control form-control-sm" name="maintenance_message" rows="3">{{ $settings->maintenance_message ?? '' }}</textarea>
                                <small class="text-muted">This message will appear to users when maintenance mode is active.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    function previewImage(event, id) {
        const input = event.target;
        const preview = document.getElementById(id);
        if(input.files && input.files[0]){
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'inline-block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
