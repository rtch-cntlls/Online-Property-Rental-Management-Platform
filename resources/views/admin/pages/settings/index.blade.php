@extends('layouts.admin')
@section('title', 'Global Site Settings')

@section('content')
@include('components.sweetAlert')

<div class="container-fluid px-0 max-w-1050">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf      
        
        <!-- SaaS Page Header / Stripe Style -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-4 mb-4 border-bottom border-light">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1 rounded-pill" style="font-size: 0.68rem; letter-spacing: 0.03em;">CORE CONFIGURATION</span>
                    <span class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-shield-check text-success me-1"></i> Live Environment</span>
                </div>
                <h1 class="h4 fw-bold text-dark mb-1" style="letter-spacing: -0.03em;">Global Site Settings</h1>
                <p class="text-secondary mb-0 small">Manage your platform brand identity, localized SEO metadata, asset graphics, and system communications.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="reset" class="btn btn-sm btn-light border px-3 fw-medium text-secondary shadow-none" style="border-radius: 6px; font-size: 0.8rem;">Discard</button>
                <button type="submit" class="btn btn-sm btn-dark px-4 fw-medium shadow-sm d-inline-flex align-items-center gap-2" style="border-radius: 6px; font-size: 0.8rem;">
                    <i class="bi bi-cloud-arrow-up"></i> Save Changes
                </button>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Branding, SEO & Comms -->
            <div class="col-lg-7">
                
                <!-- Card: Branding & Identity -->
                <div class="card border border-light shadow-2xs rounded-3 mb-4 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom border-light px-4 py-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-2 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                <i class="bi bi-palette fs-6"></i>
                            </div>
                            <h6 class="fw-semibold text-dark m-0 fs-6">Branding & Identity</h6>
                        </div>
                        <span class="text-muted small" style="font-size: 0.72rem;">Public Facing</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-medium text-dark small mb-1">Site Name</label>
                            <input type="text" name="site_name" class="form-control form-control-sm shadow-none @error('site_name') is-invalid @enderror" 
                                   value="{{ old('site_name', $settings->site_name ?? '') }}" 
                                   placeholder="e.g. E-Rent App">
                            @error('site_name')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted x-small mt-1">Appears across browser titles, transactional emails, and invoices.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-medium text-dark small mb-1">Tagline / Motto</label>
                            <input type="text" name="tagline" class="form-control form-control-sm shadow-none" 
                                   value="{{ old('tagline', $settings->tagline ?? '') }}" 
                                   placeholder="e.g. Modern Real Estate Marketplace">
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-medium text-dark small mb-1">Footer Copyright Line</label>
                            <input type="text" name="copyright_text" class="form-control form-control-sm shadow-none text-muted" 
                                   value="{{ old('copyright_text', $settings->copyright_text ?? '© '.date('Y').' E-Rent. All rights reserved.') }}">
                        </div>
                    </div>
                </div>

                <!-- SEO / Meta Description Settings Card (Added for SaaS/SEO Inspiration) -->
                <div class="card border border-light shadow-2xs rounded-3 mb-4 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom border-light px-4 py-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-2 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                <i class="bi bi-search fs-6"></i>
                            </div>
                            <h6 class="fw-semibold text-dark m-0 fs-6">SEO & Search Visibility</h6>
                        </div>
                        <span class="text-muted small" style="font-size: 0.72rem;">Search Engines</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-medium text-dark small mb-1">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control form-control-sm shadow-none" 
                                   value="{{ old('meta_keywords', $settings->meta_keywords ?? 'rental, property, real estate, booking') }}" 
                                   placeholder="rental, properties, apartments">
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-medium text-dark small mb-1">Meta Description</label>
                            <textarea name="meta_description" class="form-control form-control-sm shadow-none" rows="2" placeholder="Brief site summary for search engines...">{{ old('meta_description', $settings->meta_description ?? '') }}</textarea>
                            <div class="form-text text-muted x-small mt-1">Recommended length is under 160 characters.</div>
                        </div>
                    </div>
                </div>

                <!-- Card: System Outbound Comms -->
                <div class="card border border-light shadow-2xs rounded-3 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom border-light px-4 py-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-2 bg-info-subtle text-info d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                <i class="bi bi-envelope-at fs-6"></i>
                            </div>
                            <h6 class="fw-semibold text-dark m-0 fs-6">System Outbound Comms</h6>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-0">
                            <label class="form-label fw-medium text-dark small mb-1">System Support Contact Email</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="support_email" class="form-control border-start-0 shadow-none" 
                                       value="{{ old('support_email', $settings->support_email ?? 'noreply@e-rent.com') }}" 
                                       placeholder="support@domain.com">
                            </div>
                            <div class="form-text text-muted x-small mt-1">Sender address used for account password resets and email notifications.</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Platform Graphic Assets -->
            <div class="col-lg-5">
                <div class="card border border-light shadow-2xs rounded-3 bg-white h-100 overflow-hidden">
                    <div class="card-header bg-white border-bottom border-light px-4 py-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-2 bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                <i class="bi bi-images fs-6"></i>
                            </div>
                            <h6 class="fw-semibold text-dark m-0 fs-6">Platform Graphic Assets</h6>
                        </div>
                        <span class="text-muted small" style="font-size: 0.72rem;">Branding Files</span>
                    </div>
                    
                    <div class="card-body p-4 d-flex flex-column gap-4">
                        
                        <!-- Site Logo Upload Section -->
                        <div class="asset-dropzone-wrapper">
                            <label class="form-label fw-medium text-dark small mb-1">Site Logo Resource</label>
                            <div class="p-3 border border-2 border-dashed rounded-3 text-center bg-body-tertiary bg-opacity-50 transition-all hover-border-dark">
                                <div class="mb-3 d-flex justify-content-center align-items-center" style="min-height: 50px;">
                                    @if($settings && $settings->site_logo)
                                        <img id="logoPreview" src="{{ asset('settings/'.$settings->site_logo) }}" class="img-fluid rounded border p-1 bg-white shadow-sm" style="max-height: 44px; object-fit: contain;">
                                    @else
                                        <div id="logoPlaceholder" class="text-muted py-1">
                                            <i class="bi bi-cloud-arrow-up d-block opacity-50 mb-1 fs-4"></i>
                                            <span class="d-block small text-secondary fw-medium">Upload logo asset</span>
                                        </div>
                                        <img id="logoPreview" src="#" class="img-fluid rounded border p-1 bg-white shadow-sm d-none" style="max-height: 44px; object-fit: contain;">
                                    @endif
                                </div>
                                <input type="file" name="site_logo" class="form-control form-control-sm bg-white shadow-none cursor-pointer" accept="image/png, image/jpeg, image/svg+xml" onchange="previewAssetImage(event, 'logoPreview', 'logoPlaceholder')">
                                <span class="text-muted d-block mt-2" style="font-size: 0.7rem;"><i class="bi bi-info-circle me-1"></i>Transparent PNG or SVG, max 2MB (240x60px)</span>
                            </div>
                        </div>

                        <!-- Browser Favicon Upload Section -->
                        <div class="asset-dropzone-wrapper">
                            <label class="form-label fw-medium text-dark small mb-1">Browser Favicon Icon</label>
                            <div class="p-3 border border-2 border-dashed rounded-3 text-center bg-body-tertiary bg-opacity-50 transition-all hover-border-dark">
                                <div class="mb-3 d-flex justify-content-center align-items-center" style="min-height: 40px;">
                                    @if($settings && $settings->favicon)
                                        <img id="faviconPreview" src="{{ asset('settings/'.$settings->favicon) }}" class="img-fluid border p-1 bg-white shadow-sm" style="max-height: 32px; width: 32px; object-fit: contain; border-radius: 4px;">
                                    @else
                                        <div id="faviconPlaceholder" class="text-muted py-1">
                                            <i class="bi bi-app-indicator d-block opacity-50 mb-1 fs-5"></i>
                                            <span class="d-block small text-secondary fw-medium">Upload favicon icon</span>
                                        </div>
                                        <img id="faviconPreview" src="#" class="img-fluid border p-1 bg-white shadow-sm d-none" style="max-height: 32px; width: 32px; object-fit: contain; border-radius: 4px;">
                                    @endif
                                </div>
                                <input type="file" name="favicon" class="form-control form-control-sm bg-white shadow-none cursor-pointer" accept="image/png, image/x-icon, image/vnd.microsoft.icon" onchange="previewAssetImage(event, 'faviconPreview', 'faviconPlaceholder')">
                                <span class="text-muted d-block mt-2" style="font-size: 0.7rem;"><i class="bi bi-info-circle me-1"></i>Square PNG/ICO, 32x32px recommended</span>
                            </div>
                        </div>

                    </div>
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