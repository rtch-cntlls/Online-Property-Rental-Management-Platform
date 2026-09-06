@extends('layouts.host')
@section('title', 'Payout Settings')
@section('page_heading', 'Payout Settings')

@section('content')
<div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-2 py-2 px-3 mb-3 fs-7 text-success bg-success-subtle d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="row g-3">

        <div class="col-12 col-md-7">
            <div class="card border rounded-3 bg-white shadow-sm p-3">
                <div class="card-header bg-white border-bottom-0 pt-3 px-3 pb-0">
                    <h6 class="fw-bold text-dark mb-1"><i class="bi bi-wallet2 text-secondary me-1"></i> Merchant Channel Gateway</h6>
                    <p class="text-muted small mb-0">Select your default configuration channel to receive automated direct guest payout values.</p>
                </div>

                <form action="{{ route('payout.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body p-3">

                        <div class="d-flex flex-column gap-2 mb-3">

                            <label class="channel-card border rounded-3 p-2 d-flex align-items-center justify-content-between cursor-pointer bg-white m-0" onclick="togglePlatformInputs('gcash')">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="brand-badge d-flex align-items-center justify-content-center rounded-2" style="width: 36px; height: 36px; background: #e0f2fe;">
                                        <i class="bi bi-phone-fill text-primary fs-6"></i>
                                    </div>
                                    <span class="fw-bold text-dark small">GCash e-Wallet Channel</span>
                                </div>
                                <input type="radio" name="payout_method" value="gcash" {{ $profile->payout_method == 'gcash' ? 'checked' : '' }} class="form-check-input border-secondary custom-radio">
                            </label>

                            <label class="channel-card border rounded-3 p-2 d-flex align-items-center justify-content-between cursor-pointer bg-white m-0" onclick="togglePlatformInputs('maya')">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="brand-badge d-flex align-items-center justify-content-center rounded-2" style="width: 36px; height: 36px; background: #f0fdf4;">
                                        <i class="bi bi-lightning-charge-fill text-success fs-6"></i>
                                    </div>
                                    <span class="fw-bold text-dark small">Maya Pay Digital Channel</span>
                                </div>
                                <input type="radio" name="payout_method" value="maya" {{ $profile->payout_method == 'maya' ? 'checked' : '' }} class="form-check-input border-secondary custom-radio">
                            </label>
                        </div>

                        <div id="gcash-field-group" class="mb-3 target-input-panel">
                            <label class="form-label text-dark fw-bold small mb-1">GCash Account Mobile Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted border-end-0" style="border-color: #cbd5e1;"><i class="bi bi-phone"></i></span>
                                <input type="text" name="gcash_number" value="{{ old('gcash_number', $profile->gcash_number) }}" placeholder="e.g., 0917XXXXXXX" class="form-control border-start-0 fs-7 py-2" style="border-color: #cbd5e1;">
                            </div>
                        </div>

                        <div id="maya-field-group" class="mb-3 target-input-panel d-none">
                            <label class="form-label text-dark fw-bold small mb-1">Maya Account Mobile Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted border-end-0" style="border-color: #cbd5e1;"><i class="bi bi-phone-vibrate"></i></span>
                                <input type="text" name="maya_number" value="{{ old('maya_number', $profile->maya_number) }}" placeholder="e.g., 0918XXXXXXX" class="form-control border-start-0 fs-7 py-2" style="border-color: #cbd5e1;">
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label text-dark fw-bold small mb-1">Upload Updated Personal Merchant QR Code</label>
                            <input type="file" name="payout_qr_image" accept="image/*" class="form-file-input form-control fs-7 py-2" style="border-color: #cbd5e1;" onchange="previewSelectedImage(this)">
                            <div class="form-text text-muted" style="font-size: 0.7rem;">Supported image formats: JPG, JPEG, PNG. Max file size limit: 2MB.</div>
                        </div>

                    </div>
                    <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-sm fw-semibold rounded-2 px-3 py-1 border-0 shadow-sm" style="background: #18181b;">
                            <i class="bi bi-shield-check me-1 small"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-md-5">
            <div class="card border rounded-3 bg-light shadow-sm text-center p-4 d-flex flex-column align-items-center justify-content-center h-100" style="border-color: #e4e4e7 !important; min-height: 280px;">
                <div class="mb-2 text-dark small fw-bold text-uppercase tracking-wider" style="font-size: 0.72rem; color: #71717a !important;">Live Display Asset</div>
                
                <div class="position-relative bg-white border p-3 rounded-3 shadow-sm d-inline-block mb-2" style="border-color: #cbd5e1 !important;">
                    @if($profile->payout_qr_image)
                        <img id="dashboard-qr-preview-element" 
                             src="{{ asset($profile->payout_qr_image) }}" 
                             alt="Active Host QR Code" 
                             class="img-fluid object-fit-contain rounded" 
                             style="width: 170px; height: 170px;">
                    @else
                        <div id="dashboard-qr-preview-element" class="d-flex flex-column align-items-center justify-content-center border border-dashed rounded text-muted" style="width: 170px; height: 170px; background: #fafafa; border-color: #cbd5e1 !important;">
                            <i class="bi bi-qr-code fs-1 text-secondary opacity-50 mb-1"></i>
                            <span style="font-size: 0.68rem;" class="px-2">No QR Uploaded Yet</span>
                        </div>
                    @endif
                </div>

                <p class="text-muted small mb-0 px-2" style="font-size: 0.7rem; line-height: 1.35;">
                    This code image matrix will be presented to guests on the reservation confirmation modal screen to complete their payments.
                </p>
            </div>
        </div>
    </div>
</div>

<script>

    function togglePlatformInputs(channel) {
        const gcashBlock = document.getElementById('gcash-field-group');
        const mayaBlock  = document.getElementById('maya-field-group');

        if(channel === 'gcash') {
            gcashBlock.classList.remove('d-none');
            mayaBlock.classList.add('d-none');
        } else {
            mayaBlock.classList.remove('d-none');
            gcashBlock.classList.add('d-none');
        }
    }

    function previewSelectedImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgContainer = document.getElementById('dashboard-qr-preview-element');

                if(imgContainer.tagName === 'DIV') {
                    const realImg = document.createElement('img');
                    realImg.id = "dashboard-qr-preview-element";
                    realImg.className = "img-fluid object-fit-contain rounded";
                    realImg.style.width = "170px";
                    realImg.style.height = "170px";
                    realImg.src = e.target.result;
                    imgContainer.parentNode.replaceChild(realImg, imgContainer);
                } else {
                    imgContainer.src = e.target.result;
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        const selectedMethod = "{{ old('payout_method', $profile->payout_method) }}";
        togglePlatformInputs(selectedMethod);
    });
</script>

<style>
    .cursor-pointer { cursor: pointer; }
    .channel-card {
        border-color: #e4e4e7 !important;
        transition: all 0.15s ease-in-out;
    }
    .channel-card:hover {
        background-color: #fafafa !important;
        border-color: #cbd5e1 !important;
    }

    .channel-card:has(.custom-radio:checked) {
        border-color: #18181b !important;
        background-color: #f8fafc !important;
        box-shadow: 0 0 0 1px #18181b;
    }
    .custom-radio:checked {
        background-color: #18181b !important;
        border-color: #18181b !important;
        box-shadow: none !important;
    }
</style>
@endsection