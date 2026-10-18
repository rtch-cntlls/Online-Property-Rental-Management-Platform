@extends('layouts.admin')
@section('title', 'Global Settings & SEO')

@section('content')
@include('components.sweetAlert')

<div class="px-md-3 px-0">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
            <div>
                <h5 class="fw-bold m-0 text-dark text-uppercase">Brand & Site Settings</h4>
                <p class="text-muted small mb-0 text-secondary">Manage site identity, dynamic page titles, logos, and favicons.</p>
            </div>
            <div>
                <button type="submit" class="btn btn-primary btn-sm px-4 py-2 rounded-3 d-inline-flex align-items-center gap-2 shadow-sm">
                    <span>Save Changes</span>
                </button>
            </div>
        </div><hr>

        <div class="row g-4">
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="fw-bold text-uppercase text-dark mb-0 d-flex align-items-center gap-2">
                            Site Information
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-2">
                            <label for="site_name" class="form-label fw-medium text-dark small">Site Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="site_name" 
                                   id="site_name" 
                                   class="form-control @error('site_name') is-invalid @enderror" 
                                   value="{{ old('site_name', $settings->site_name ?? '') }}" 
                                   placeholder="e.g. Acme Corporation" 
                                   required>
                            <div class="form-text text-muted small mt-1">Displayed in browser tabs, email notifications, and footer elements.</div>
                            @error('site_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="fw-bold text-uppercase text-dark mb-0 d-flex align-items-center gap-2">
                            Brand Assets
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6 mb-5">
                                <label class="form-label fw-medium text-dark small mb-2">Site Logo</label>
                                <div class="p-3 border border-dashed rounded-3 bg-light text-center h-100 d-flex flex-column justify-content-between">
                                    <div class="my-auto py-3">
                                        <div class="d-flex align-items-center justify-content-center bg-white border rounded-3 p-2 mx-auto shadow-sm" style="min-height: 70px; max-width: 180px;">
                                            @if($settings && $settings->site_logo)
                                                <img id="logoPreview" src="{{ asset('settings/'.$settings->site_logo) }}" alt="Site Logo" class="img-fluid object-fit-contain" style="max-height: 48px;">
                                            @else
                                                <div id="logoPlaceholder" class="text-muted small">
                                                    <i class="bi bi-image d-block fs-3 opacity-50 mb-1"></i>
                                                    <span class="small">No logo uploaded</span>
                                                </div>
                                                <img id="logoPreview" src="#" alt="Logo Preview" class="img-fluid object-fit-contain d-none" style="max-height: 48px;">
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <input type="file" 
                                               name="site_logo" 
                                               id="site_logo" 
                                               class="form-control form-control-sm bg-white @error('site_logo') is-invalid @enderror" 
                                               accept="image/png, image/jpeg, image/svg+xml"
                                               onchange="previewAssetImage(event, 'logoPreview', 'logoPlaceholder')">
                                        <div class="form-text text-muted small mt-1">PNG, SVG, or JPG (max 2MB)</div>
                                        @error('site_logo')
                                            <div class="invalid-feedback text-start">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-5">
                                <label class="form-label fw-medium text-dark small mb-2">Browser Favicon</label>
                                <div class="p-3 border border-dashed rounded-3 bg-light text-center h-100 d-flex flex-column justify-content-between">
                                    <div class="my-auto py-3">
                                        <div class="d-flex align-items-center justify-content-center bg-white border rounded-3 p-2 mx-auto shadow-sm" style="width: 60px; height: 60px;">
                                            @if($settings && $settings->favicon)
                                                <img id="faviconPreview" src="{{ asset('settings/'.$settings->favicon) }}" alt="Favicon" class="img-fluid object-fit-contain" style="max-width: 32px; max-height: 32px;">
                                            @else
                                                <div id="faviconPlaceholder" class="text-muted small">
                                                    <i class="bi bi-app d-block fs-4 opacity-50"></i>
                                                </div>
                                                <img id="faviconPreview" src="#" alt="Favicon Preview" class="img-fluid object-fit-contain d-none" style="max-width: 32px; max-height: 32px;">
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <input type="file" 
                                               name="favicon" 
                                               id="favicon" 
                                               class="form-control form-control-sm bg-white @error('favicon') is-invalid @enderror" 
                                               accept="image/png, image/x-icon, image/vnd.microsoft.icon"
                                               onchange="previewAssetImage(event, 'faviconPreview', 'faviconPlaceholder')">
                                        <div class="form-text text-muted small mt-1">PNG or ICO format (max 1MB)</div>
                                        @error('favicon')
                                            <div class="invalid-feedback text-start">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-3 bg-white p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <h6 class="fw-bold text-uppercase text-dark mb-0">Asset Guidelines</h6>
                    </div>
                    <p class="text-muted small mb-3  text-secondary">
                        Keeping your brand assets updated ensures consistent display across your application interface and transactional emails.
                    </p>
                    <hr class="my-3">
                    <ul class="list-unstyled text-secondary small d-flex flex-column gap-2 mb-0" >
                        <li class="d-flex align-items-start gap-2" >
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <span><strong>Transparent Backgrounds:</strong> Use PNG or SVG files with transparent backgrounds for best results on dark or light headers.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <span><strong>Favicon Dimensions:</strong> Standard square ratios (32x32px or 64x64px) work best for browser tab clarity.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewAssetImage(event, previewId, placeholderId) {
    const fileInput = event.target;
    if (fileInput.files && fileInput.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById(previewId);
            const placeholderBlock = document.getElementById(placeholderId);
            
            previewImg.src = e.target.result;
            previewImg.classList.remove('d-none');
            
            if (placeholderBlock) {
                placeholderBlock.classList.add('d-none');
            }
        }
        reader.readAsDataURL(fileInput.files[0]);
    }
}
</script>
@endsection