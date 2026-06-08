@extends('layouts.admin')
@section('title', 'Site Settings')

@section('content')
@include('components.sweetAlert')

<div class="">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf      
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1" style="letter-spacing: -0.02em; font-size: 1.25rem;">Global Site Settings</h4>
                <p class="text-muted mb-0" style="font-size: 0.78rem;">Configure your platform brand identities, asset assets metadata, and app communications.</p>
            </div>
            <button type="submit" class="btn btn-dark btn-sm px-3 d-inline-flex align-items-center hover-lift shadow-sm" style="border-radius: 7px; height: 34px; font-weight: 500; font-size: 0.8rem;">
                <i class="bi bi-save2 me-1"></i> Save Configuration
            </button>
        </div>

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px; background: #ffffff;">
                    <div class="card-header bg-white border-0 pt-3 px-3 pb-1">
                        <h6 class="fw-bold m-0 text-dark" style="font-size: 0.9rem;"><i class="bi bi-palette me-2 text-primary"></i>Branding & Identity</h6>
                    </div>
                    <div class="card-body px-3 pb-3">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">Site Name</label>
                            <input type="text" name="site_name" class="form-control @error('site_name') is-invalid @enderror" 
                                   value="{{ old('site_name', $settings->site_name ?? '') }}" 
                                   style="border-radius: 7px; height: 36px; font-size: 0.82rem;" placeholder="e.g. E-Rent App">
                            @error('site_name')
                                <div class="invalid-feedback" style="font-size: 0.75rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">Tagline / Motto</label>
                            <input type="text" name="tagline" class="form-control" 
                                   value="{{ old('tagline', $settings->tagline ?? '') }}" 
                                   style="border-radius: 7px; height: 36px; font-size: 0.82rem;" placeholder="e.g. Modern Real Estate Marketplace">
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">Footer Copyright Line</label>
                            <input type="text" name="copyright_text" class="form-control text-muted" 
                                   value="{{ old('copyright_text', $settings->copyright_text ?? '© '.date('Y').' E-Rent. All rights reserved.') }}" 
                                   style="border-radius: 7px; height: 36px; font-size: 0.82rem;">
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm" style="border-radius: 12px; background: #ffffff;">
                    <div class="card-header bg-white border-0 pt-3 px-3 pb-1">
                        <h6 class="fw-bold m-0 text-dark" style="font-size: 0.9rem;"><i class="bi bi-envelope-gear me-2 text-primary"></i>System Outbound Comms</h6>
                    </div>
                    <div class="card-body px-3 pb-3">
                        <div class="mb-0">
                            <label class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">System Support Contact Email</label>
                            <input type="email" name="support_email" class="form-control" 
                                   value="{{ old('support_email', $settings->support_email ?? 'noreply@e-rent.com') }}" 
                                   style="border-radius: 7px; height: 36px; font-size: 0.82rem;" placeholder="e.g. contact@domain.com">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; background: #ffffff;">
                    <div class="card-header bg-white border-0 pt-3 px-3 pb-1">
                        <h6 class="fw-bold m-0 text-dark" style="font-size: 0.9rem;"><i class="bi bi-images me-2 text-primary"></i>Platform Graphic Assets</h6>
                    </div>
                    <div class="card-body px-3 pb-3 d-flex flex-column gap-3">
                        
                        <div>
                            <label class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">Site Logo Resource</label>
                            <div class="p-3 border border-dashed rounded-3 text-center" style="background-color: #f8fafc; border-style: dashed !important; border-color: #cbd5e1 !important;">
                                <div class="mb-2">
                                    @if($settings && $settings->site_logo)
                                        <img id="logoPreview" src="{{ asset('settings/'.$settings->site_logo) }}" class="img-fluid rounded border p-1 bg-white shadow-sm" style="max-height: 48px; object-fit: contain;">
                                    @else
                                        <div id="logoPlaceholder" class="text-muted py-1">
                                            <i class="bi bi-image-alt d-block opacity-50 mb-1" style="font-size: 1rem;"></i>
                                            <span class="d-block" style="font-size: 0.75rem;">No custom logo configured</span>
                                        </div>
                                        <img id="logoPreview" src="#" class="img-fluid rounded border p-1 bg-white shadow-sm d-none" style="max-height: 48px; object-fit: contain;">
                                    @endif
                                </div>
                                <input type="file" name="site_logo" class="form-control form-control-sm border-light-subtle shadow-sm bg-white" style="border-radius: 6px; font-size: 0.75rem;" onchange="previewAssetImage(event, 'logoPreview', 'logoPlaceholder')">
                                <span class="text-muted d-block mt-1" style="font-size: 0.68rem;">Recommended specs: Transparent PNG (240x60px)</span>
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-semibold text-muted mb-1" style="font-size: 0.78rem;">Browser Favicon Icon</label>
                            <div class="p-3 border border-dashed rounded-3 text-center" style="background-color: #f8fafc; border-style: dashed !important; border-color: #cbd5e1 !important;">
                                <div class="mb-2">
                                    @if($settings && $settings->favicon)
                                        <img id="faviconPreview" src="{{ asset('settings/'.$settings->favicon) }}" class="img-fluid border p-1 bg-white shadow-sm" style="max-height: 28px; width: 28px; object-fit: contain; border-radius: 4px;">
                                    @else
                                        <div id="faviconPlaceholder" class="text-muted py-1">
                                            <i class="bi bi-app-indicator d-block opacity-50 mb-1" style="font-size: 1rem;"></i>
                                            <span class="d-block" style="font-size: 0.75rem;">No favicon configured</span>
                                        </div>
                                        <img id="faviconPreview" src="#" class="img-fluid border p-1 bg-white shadow-sm d-none" style="max-height: 28px; width: 28px; object-fit: contain; border-radius: 4px;">
                                    @endif
                                </div>
                                <input type="file" name="favicon" class="form-control form-control-sm border-light-subtle shadow-sm bg-white" style="border-radius: 6px; font-size: 0.75rem;" onchange="previewAssetImage(event, 'faviconPreview', 'faviconPlaceholder')">
                                <span class="text-muted d-block mt-1" style="font-size: 0.68rem;">Recommended specs: Square ICO / PNG (32x32px)</span>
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