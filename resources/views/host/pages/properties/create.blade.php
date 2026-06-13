@extends('layouts.host')
@section('title', 'Add Property • E-Rent')

@section('content')
@include('components.sweetAlert')

<div class="">
    <form action="{{ route('host.properties.store') }}" method="POST" enctype="multipart/form-data" id="propertyForm">
        @csrf
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1" style="font-size: 0.75rem;">
                        <li class="breadcrumb-item"><a href="{{ route('host.properties') }}" class="text-decoration-none">Properties</a></li>
                        <li class="breadcrumb-item active">New Listing</li>
                    </ol>
                </nav>
                <h5 class="fw-bold text-dark m-0 tracking-tight">Create New Listing</h5>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('host.properties') }}" class="btn btn-light border btn-sm rounded-pill px-3 fw-medium">Cancel</a>
                <button type="button" id="prevBtn" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-medium d-none" onclick="changeStep(-1)">Back</button>
                <button type="button" id="nextBtn" class="btn btn-primary btn-sm rounded-pill px-3 fw-medium border-0" 
                    style="background-color: #df512e; "
                    onclick="changeStep(1)">Next Step</button>
                <button type="submit" id="submitBtn" class="btn btn-success btn-sm rounded-pill px-3 fw-medium shadow-sm d-none">
                    <i class="bi bi-cloud-arrow-up me-1"></i>Publish Listing
                </button>
            </div>
        </div>

        <div class="bg-white border rounded-4 p-3 mb-4" style="border-color: #e2e8f0 !important;">
            <div class="d-flex justify-content-around text-center position-relative">
                <div class="step-indicator active-step" id="ind-0">
                    <div class="indicator-circle mb-1 mx-auto d-flex align-items-center justify-content-center fw-bold" style="font-size: 0.75rem; width: 24px; height: 24px; border-radius: 50%;">1</div>
                    <span class="fw-semibold text-dark" style="font-size: 0.725rem;">Core Info</span>
                </div>
                <div class="step-indicator" id="ind-1">
                    <div class="indicator-circle mb-1 mx-auto d-flex align-items-center justify-content-center fw-bold" style="font-size: 0.75rem; width: 24px; height: 24px; border-radius: 50%;">2</div>
                    <span class="fw-semibold text-muted" style="font-size: 0.725rem;">Logistics</span>
                </div>
                <div class="step-indicator" id="ind-2">
                    <div class="indicator-circle mb-1 mx-auto d-flex align-items-center justify-content-center fw-bold" style="font-size: 0.75rem; width: 24px; height: 24px; border-radius: 50%;">3</div>
                    <span class="fw-semibold text-muted" style="font-size: 0.725rem;">Amenities</span>
                </div>
                <div class="step-indicator" id="ind-3">
                    <div class="indicator-circle mb-1 mx-auto d-flex align-items-center justify-content-center fw-bold" style="font-size: 0.75rem; width: 24px; height: 24px; border-radius: 50%;">4</div>
                    <span class="fw-semibold text-muted" style="font-size: 0.725rem;">Media & Rates</span>
                </div>
            </div>
        </div>

        <div class="row g-3.5">
            <div class="col-12">

                <div class="card border bg-white rounded-4 shadow-sm wizard-step" style="border-color: #e2e8f0 !important;">
                    <div class="card-header bg-white border-0 pt-3.5 px-4">
                        <h6 class="fw-bold text-dark m-0" style="font-size: 0.9rem;"><i class="bi bi-info-circle me-2 text-primary"></i>Basic Information</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem;">Set up your property's foundational search and context terms.</p>
                    </div>
                    <div class="card-body p-4 pt-2.5">
                        <div class="mb-3.5">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Property Title</label>
                            <input type="text" name="title" class="form-control form-control-sm @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="e.g. Modern Minimalist Condo near IT Park" required>
                            @error('title')<div class="invalid-feedback" style="font-size: 0.725rem;">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Description</label>
                            <textarea name="description" rows="5" class="form-control form-control-sm @error('description') is-invalid @enderror" placeholder="Describe the atmosphere, neighborhood, and unique features..." required>{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback" style="font-size: 0.725rem;">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="card border bg-white rounded-4 shadow-sm wizard-step d-none" style="border-color: #e2e8f0 !important;">
                    <div class="card-header bg-white border-0 pt-3.5 px-4">
                        <h6 class="fw-bold text-dark m-0" style="font-size: 0.9rem;"><i class="bi bi-house-gear me-2 text-primary"></i>Logistics & Capacities</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem;">Specify structural taxonomy, operational constraints, and room breakdowns.</p>
                    </div>
                    <div class="card-body p-4 pt-2.5">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Property Type</label>
                                <select name="type" id="type" class="form-select form-select-sm @error('type') is-invalid @enderror" required>
                                    <option value="" selected disabled>Select type...</option>
                                    @foreach($propertyTypes as $category => $types)
                                        <optgroup label="{{ ucfirst($category) }}">
                                            @foreach($types as $type)
                                                <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('type')<div class="invalid-feedback" style="font-size: 0.725rem;">{{ $message }}</div>@enderror
                            </div>
                    
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Location</label>
                                <input type="text" name="full_address" class="form-control form-control-sm @error('full_address') is-invalid @enderror" value="{{ old('full_address') }}" placeholder="City, Region" required>
                                @error('full_address')<div class="invalid-feedback" style="font-size: 0.725rem;">{{ $message }}</div>@enderror
                            </div>
                        </div>
                
                        <div class="row g-3 mb-3.5">
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Max Guests</label>
                                <input type="number" name="max_guests" class="form-control form-control-sm @error('max_guests') is-invalid @enderror" value="{{ old('max_guests', 1) }}" required>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Bedrooms</label>
                                <input type="number" name="bedrooms" class="form-control form-control-sm @error('bedrooms') is-invalid @enderror" value="{{ old('bedrooms', 1) }}" required>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Beds</label>
                                <input type="number" name="beds" class="form-control form-control-sm @error('beds') is-invalid @enderror" value="{{ old('beds', 1) }}" required>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Bathrooms</label>
                                <input type="number" name="bathrooms" class="form-control form-control-sm @error('bathrooms') is-invalid @enderror" value="{{ old('bathrooms', 1) }}" required>
                            </div>
                        </div>
                
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Check-in</label>
                                <input type="time" name="check_in_time" class="form-control form-control-sm" value="{{ old('check_in_time', '14:00') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Check-out</label>
                                <input type="time" name="check_out_time" class="form-control form-control-sm" value="{{ old('check_out_time', '12:00') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Stay (Min. Days)</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="fixed_days" class="form-control form-control-sm" value="{{ old('fixed_days', 1) }}" placeholder="1">
                                    <span class="input-group-text bg-light text-muted" style="font-size: 0.75rem;">Days</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border bg-white rounded-4 shadow-sm wizard-step d-none" style="border-color: #e2e8f0 !important;">
                    <div class="card-header bg-white border-0 pt-3.5 px-4">
                        <h6 class="fw-bold text-dark m-0" style="font-size: 0.9rem;"><i class="bi bi-stars me-2 text-primary"></i>Amenities</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem;">Select inclusions based on your chosen listing type.</p>
                    </div>
                    <div class="card-body p-4 pt-2.5">
                        <div id="amenities-container" class="d-flex flex-wrap gap-1.5 py-2">
                            <div class="text-muted small py-2 italic">Please select a Property Type first to see available amenities.</div>
                        </div>
                        <input type="hidden" name="amenities" id="amenities-input" value="{{ old('amenities', '') }}">
                    </div>
                </div>

                <div class="card border bg-white rounded-4 shadow-sm wizard-step d-none" style="border-color: #e2e8f0 !important;">
                    <div class="card-header bg-white border-0 pt-3.5 px-4">
                        <h6 class="fw-bold text-dark m-0" style="font-size: 0.9rem;"><i class="bi bi-wallet2 me-2 text-primary"></i>Photos & Financial Ratios</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem;">Upload media galleries and configure platform fee margins.</p>
                    </div>
                    <div class="card-body p-4 pt-2.5">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Property Photos</label>
                                <div class="upload-zone border border-2 border-dashed rounded-4 p-4 text-center position-relative mb-3 bg-light" style="border-color: #cbd5e1 !important;">
                                    <input type="file" name="images[]" id="images" class="position-absolute opacity-0 w-100 h-100 start-0 top-0" style="cursor:pointer" multiple accept="image/*" required>
                                    <i class="bi bi-cloud-upload text-primary opacity-70" style="font-size: 1.75rem;"></i>
                                    <h6 class="mt-2 fw-bold mb-0" style="font-size: 0.85rem;">Click to upload photos</h6>
                                    <p class="text-muted small mb-0" style="font-size: 0.7rem;">High-quality JPG or PNG files (Max 10 images)</p>
                                </div>
                                <div id="image-preview-container" class="d-flex flex-wrap gap-2"></div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Base Price per Night</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light border-end-0">₱</span>
                                        <input type="number" name="price_per_night" id="price_per_night" class="form-control border-start-0 ps-0" value="{{ old('price_per_night') }}" placeholder="0.00" required>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Cleaning Fee</label>
                                        <input type="number" name="cleaning_fee" class="form-control form-control-sm" value="{{ old('cleaning_fee', 0) }}" placeholder="0">
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-semibold text-secondary" style="font-size: 0.775rem;">Service Fee</label>
                                        <input type="number" name="service_fee" class="form-control form-control-sm" value="{{ old('service_fee', 0) }}" placeholder="0">
                                    </div>
                                </div>
                                <div class="p-3 bg-light rounded-3 mt-1 border" style="border-color: #e2e8f0 !important;">
                                    <div class="d-flex justify-content-between mb-1.5" style="font-size: 0.75rem;">
                                        <span class="text-secondary">Platform Fee (3%)</span>
                                        <span class="text-danger fw-medium" id="fee-amount">- ₱0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center fw-bold" style="font-size: 0.85rem;">
                                        <span class="text-dark">Your Payout Estimate</span>
                                        <span class="text-success" id="net-earnings">₱0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<style>
    .upload-zone { transition: all 0.2s ease; }
    .upload-zone:hover { border-color: #3b82f6 !important; background-color: #f1f5f9 !important; }
    .btn-amenity { transition: all 0.15s ease; font-size: 0.75rem !important; }
    .preview-img { width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; }
    .form-select, .form-control { border-color: #e2e8f0; font-size: 0.825rem !important; }
    .form-select:focus, .form-control:focus { box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); border-color: #3b82f6; }

    .indicator-circle {
        background-color: #f1f5f9;
        color: #94a3b8;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .active-step .indicator-circle {
        background-color: #3b82f6 !important;
        color: #fff !important;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .active-step span {
        color: #0f172a !important;
        font-weight: 700 !important;
    }
    .completed-step .indicator-circle {
        background-color: #10b981 !important;
        color: #fff !important;
        border-color: #10b981 !important;
    }
</style>

<script>
    let currentStep = 0;
    const steps = document.querySelectorAll('.wizard-step');
    const indicators = document.querySelectorAll('.step-indicator');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');

    function changeStep(n) {
        if (n === 1 && !validateStepForm()) return false;

        steps[currentStep].classList.add('browse-hidden', 'd-none');
        indicators[currentStep].classList.remove('active-step');
        if (n === 1) indicators[currentStep].classList.add('completed-step');

        currentStep += n;
        steps[currentStep].classList.remove('d-none');
        indicators[currentStep].classList.add('active-step');
        indicators[currentStep].classList.remove('completed-step');

        prevBtn.classList.toggle('d-none', currentStep === 0);
        
        if (currentStep === (steps.length - 1)) {
            nextBtn.classList.add('d-none');
            submitBtn.classList.remove('d-none');
        } else {
            nextBtn.classList.remove('d-none');
            submitBtn.classList.add('d-none');
        }
    }

    function validateStepForm() {
        const activeInputs = steps[currentStep].querySelectorAll('[required]');
        let valid = true;
        activeInputs.forEach(input => {
            if (!input.checkValidity()) {
                input.classList.add('is-invalid');
                valid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });
        return valid;
    }

    const amenitiesData = @json($propertyAmenities);
    const typeSelect = document.getElementById('type');
    const amenitiesContainer = document.getElementById('amenities-container');
    const amenitiesInput = document.getElementById('amenities-input');
    const priceInput = document.getElementById('price_per_night');
    const feeDisplay = document.getElementById('fee-amount');
    const netDisplay = document.getElementById('net-earnings');

    priceInput.addEventListener('input', function() {
        const val = parseFloat(this.value) || 0;
        const fee = val * 0.03;
        const net = val - fee;
        feeDisplay.textContent = `- ₱${fee.toLocaleString(undefined, {minimumFractionDigits: 2})}`;
        netDisplay.textContent = `₱${net.toLocaleString(undefined, {minimumFractionDigits: 2})}`;
    });

    document.getElementById('propertyForm').addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Publishing...';
    });

    function renderAmenities(selectedType) {
        amenitiesContainer.innerHTML = '';
        if (!amenitiesData[selectedType]) {
            amenitiesContainer.innerHTML = '<div class="text-muted small py-2 italic">Please select a Property Type first.</div>';
            return;
        }

        amenitiesData[selectedType].forEach(amenity => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-outline-secondary btn-sm rounded-pill px-2.5 py-1 btn-amenity mb-1.5 me-1';
            button.textContent = amenity;

            const updateInput = () => {
                const selected = Array.from(amenitiesContainer.querySelectorAll('.btn-primary'))
                    .map(btn => btn.textContent);
                amenitiesInput.value = selected.join(',');
            };

            button.addEventListener('click', function() {
                this.classList.toggle('btn-primary');
                this.classList.toggle('btn-outline-secondary');
                updateInput();
            });

            if (amenitiesInput.value.split(',').includes(amenity)) {
                button.classList.replace('btn-outline-secondary', 'btn-primary');
            }

            amenitiesContainer.appendChild(button);
        });
    }

    typeSelect.addEventListener('change', function() { renderAmenities(this.value); });
    if (typeSelect.value) renderAmenities(typeSelect.value);

    document.getElementById('images').addEventListener('change', function(e) {
        const container = document.getElementById('image-preview-container');
        container.innerHTML = '';
        Array.from(e.target.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(event) {
                const img = document.createElement('img');
                img.src = event.target.result;
                img.className = 'preview-img shadow-sm';
                container.appendChild(img);
            }
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection