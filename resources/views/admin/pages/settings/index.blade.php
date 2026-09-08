@extends('layouts.admin')
@section('title', 'Global Settings & SEO')

@section('content')
@include('components.sweetAlert')

<div>
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf      
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
            <div class="d-flex align-items-center gap-3">
                <div>
                    <h4 class=" fw-bold text-dark mb-1 tracking-tight app-title">Brand Identity & Presentation</h4>
                    <p class="text-secondary small mb-0 app-subtitle">Manage core site naming configurations, brand vector logs, and platform browser metadata.</p>
                </div>
            </div>
            <div class="mt-3 mt-md-0 d-flex align-items-center gap-2">
                <button type="submit" class="btn btn-sm btn-dark px-4 fw-medium shadow-sm d-inline-flex align-items-center gap-2">
                    <i class="bi bi-check2-circle fs-6"></i> Save Changes
                </button>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
            
                <div class="card border-0 shadow-sm rounded mb-4 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom border-light px-4 py-3">
                        <h6 class="fw-semibold text-dark m-0 d-flex align-items-center gap-2 sub-head">
                            <i class="bi bi-window-sidebar text-primary"></i> Core Identification
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="site_name" class="form-label fw-medium text-dark small mb-1">Site Name <span class="text-danger">*</span></label>
                            <input type="text" name="site_name" id="site_name" 
                                   class="form-control settings-form-control shadow-none @error('site_name') is-invalid @enderror" 
                                   value="{{ old('site_name', $settings->site_name ?? '') }}" 
                                   placeholder="e.g. Acme Corporation" required>
                            <div class="form-text text-muted small mt-1">This name appears across email titles, page meta headers, and system alerts.</div>
                            @error('site_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom border-light px-4 py-3">
                        <h6 class="fw-semibold text-dark m-0 d-flex align-items-center gap-2 sub-head">
                            <i class="bi bi-collection text-primary"></i> Design Resources & Files
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark small mb-1">Site Logo Resource</label>
                                <div class="p-3 border border-dashed rounded bg-light-subtle text-center position-relative h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="mb-3 d-flex align-items-center justify-content-center bg-white border rounded p-2 mx-auto" style="min-height: 60px; max-width: 180px;">
                                            @if($settings && $settings->site_logo)
                                                <img id="logoPreview" src="{{ asset('settings/'.$settings->site_logo) }}" class="img-fluid object-fit-contain" style="max-height: 40px;">
                                            @else
                                                <div id="logoPlaceholder" class="text-muted small py-2">
                                                    <i class="bi bi-image d-block fs-4 opacity-50 mb-1"></i>
                                                    <span class="x-small">No asset loaded</span>
                                                </div>
                                                <img id="logoPreview" src="#" class="img-fluid object-fit-contain d-none" style="max-height: 40px;">
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <input type="file" name="site_logo" id="site_logo" class="form-control settings-form-control form-control settings-form-control-sm bg-white shadow-none @error('site_logo') is-invalid @enderror" onchange="previewAssetImage(event, 'logoPreview', 'logoPlaceholder')">
                                        <div class="form-text text-muted x-small mt-1">PNG, SVG, JPG up to 2MB</div>
                                        @error('site_logo')
                                            <div class="invalid-feedback text-start">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark small mb-1">Browser Favicon</label>
                                <div class="p-3 border border-dashed rounded bg-light-subtle text-center position-relative h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="mb-3 d-flex align-items-center justify-content-center bg-white border rounded p-2 mx-auto" style="width: 50px; height: 50px;">
                                            @if($settings && $settings->favicon)
                                                <img id="faviconPreview" src="{{ asset('settings/'.$settings->favicon) }}" class="img-fluid object-fit-contain" style="max-width: 28px; max-height: 28px;">
                                            @else
                                                <div id="faviconPlaceholder" class="text-muted small py-1">
                                                    <i class="bi bi-app d-block fs-5 opacity-50"></i>
                                                </div>
                                                <img id="faviconPreview" src="#" class="img-fluid object-fit-contain d-none" style="max-width: 28px; max-height: 28px;">
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <input type="file" name="favicon" id="favicon" class="form-control settings-form-control form-control settings-form-control-sm bg-white shadow-none @error('favicon') is-invalid @enderror" onchange="previewAssetImage(event, 'faviconPreview', 'faviconPlaceholder')">
                                        <div class="form-text text-muted x-small mt-1">PNG or ICO format (max 1MB)</div>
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
                <div class="card border-0 shadow-sm rounded bg-white p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-info-circle text-primary fs-5"></i>
                        <h6 class="fw-semibold text-dark mb-0 sub-head">Configuration Guide</h6>
                    </div>
                    <p class="text-muted small mb-3 settings-info-text">
                        Keeping your baseline site metadata current ensures structural consistency across dynamic email templates and dashboard layouts.
                    </p>
                    <hr class="text-light my-3">
                    <ul class="list-unstyled text-secondary small d-flex flex-column gap-2 mb-0">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-0"></i>
                            <span><strong>Site Name:</strong> Controls platform identity across page titles.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-0"></i>
                            <span><strong>Vector Logos:</strong> Transparent PNGs or SVGs render best on retina displays.</span>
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