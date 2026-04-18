@extends('layouts.host')
@section('title', 'Add Property • E-Rent')

@section('content')
@include('components.sweetAlert')

<div class="container">
    <form action="{{ route('host.properties.store') }}" method="POST" enctype="multipart/form-data" id="propertyForm">
        @csrf
        
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ route('host.properties') }}" class="text-decoration-none">Properties</a></li>
                        <li class="breadcrumb-item active">New Listing</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark m-0">Create New Listing</h3>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('host.properties') }}" class="btn btn-light border rounded-pill px-4">Cancel</a>
                <button type="submit" id="submitBtn" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    <i class="bi bi-cloud-arrow-up me-2"></i>Publish Property
                </button>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold m-0"><i class="bi bi-info-circle me-2 text-primary"></i>Basic Information</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-secondary">Property Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="e.g. Modern Minimalist Condo near IT Park" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold small text-secondary">Description</label>
                            <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Describe the atmosphere, neighborhood, and unique features..." required>{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold m-0"><i class="bi bi-images me-2 text-primary"></i>Property Photos</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="upload-zone border border-2 border-dashed rounded-4 p-5 text-center position-relative mb-3">
                            <input type="file" name="images[]" id="images" class="position-absolute opacity-0 w-100 h-100 start-0 top-0" style="cursor:pointer" multiple accept="image/*" required>
                            <i class="bi bi-cloud-upload fs-1 text-primary opacity-50"></i>
                            <h6 class="mt-3 fw-bold">Click to upload photos</h6>
                            <p class="text-muted small">High-quality JPG or PNG files (Max 10 images)</p>
                        </div>
                        <div id="image-preview-container" class="d-flex flex-wrap gap-2">
                            </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold m-0"><i class="bi bi-stars me-2 text-primary"></i>Amenities</h6>
                        <p class="text-muted small mb-0">Select amenities based on your property type.</p>
                    </div>
                    <div class="card-body p-4">
                        <div id="amenities-container" class="d-flex flex-wrap gap-2">
                            <div class="text-muted small py-3 italic">Please select a Property Type first to see available amenities.</div>
                        </div>
                        <input type="hidden" name="amenities" id="amenities-input" value="{{ old('amenities', '') }}">
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold m-0"><i class="bi bi-currency-dollar me-2 text-primary"></i>Pricing (₱)</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary">Base Price per Night</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">₱</span>
                                <input type="number" name="price_per_night" id="price_per_night" class="form-control border-start-0 ps-0" value="{{ old('price_per_night') }}" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label fw-semibold small text-secondary">Cleaning Fee</label>
                                <input type="number" name="cleaning_fee" class="form-control" value="{{ old('cleaning_fee', 0) }}" placeholder="0">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label fw-semibold small text-secondary">Service Fee</label>
                                <input type="number" name="service_fee" class="form-control" value="{{ old('service_fee', 0) }}" placeholder="0">
                            </div>
                        </div>
                        <div class="p-3 bg-light rounded-3 mt-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-secondary">Platform Fee (10%)</span>
                                <span class="text-danger" id="fee-amount">- ₱0.00</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Your Earnings</span>
                                <span class="text-success" id="net-earnings">₱0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold m-0"><i class="bi bi-house-gear me-2 text-primary"></i>Logistics</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary">Property Type</label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="" selected disabled>Select type...</option>
                                @foreach($propertyTypes as $category => $types)
                                    <optgroup label="{{ ucfirst($category) }}">
                                        @foreach($types as $type)
                                            <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary">Location</label>
                            <input type="text" name="full_address" class="form-control @error('full_address') is-invalid @enderror" value="{{ old('full_address') }}" placeholder="City, Region" required>
                            @error('full_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold small text-secondary">Max Guests</label>
                                <input type="number" name="max_guests" class="form-control @error('max_guests') is-invalid @enderror" value="{{ old('max_guests', 1) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold small text-secondary">Bedrooms</label>
                                <input type="number" name="bedrooms" class="form-control @error('bedrooms') is-invalid @enderror" value="{{ old('bedrooms', 1) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold small text-secondary">Beds</label>
                                <input type="number" name="beds" class="form-control @error('beds') is-invalid @enderror" value="{{ old('beds', 1) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold small text-secondary">Bathrooms</label>
                                <input type="number" name="bathrooms" class="form-control @error('bathrooms') is-invalid @enderror" value="{{ old('bathrooms', 1) }}" required>
                            </div>
                        </div>
                
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold small text-secondary">Check-in</label>
                                <input type="time" name="check_in_time" class="form-control" value="{{ old('check_in_time', '14:00') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold small text-secondary">Check-out</label>
                                <input type="time" name="check_out_time" class="form-control" value="{{ old('check_out_time', '12:00') }}">
                            </div>
                        </div>
                
                        <div class="mb-0">
                            <label class="form-label fw-semibold small text-secondary">Stay (Min. Days)</label>
                            <div class="input-group">
                                <input type="number" name="fixed_days" class="form-control" value="{{ old('fixed_days', 1) }}" placeholder="1">
                                <span class="input-group-text bg-light text-muted small">Days</span>
                            </div>
                            <div class="form-text text-muted small">Minimum nights required per booking.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .upload-zone { transition: all 0.2s ease; border-color: #dee2e6 !important; }
    .upload-zone:hover { border-color: #3b82f6 !important; background-color: #f8fafc; }
    .btn-amenity { transition: all 0.2s ease; }
    .preview-img { width: 80px; height: 80px; object-fit: cover; border-radius: 12px; border: 2px solid #fff; }
    .form-select, .form-control { border-color: #e2e8f0; }
    .form-select:focus, .form-control:focus { box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); border-color: #3b82f6; }
</style>

<script>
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
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Publishing...';
    });

    function renderAmenities(selectedType) {
        amenitiesContainer.innerHTML = '';
        if (!amenitiesData[selectedType]) {
            amenitiesContainer.innerHTML = '<div class="text-muted small py-3 italic">Please select a Property Type first.</div>';
            return;
        }

        amenitiesData[selectedType].forEach(amenity => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-outline-secondary btn-sm rounded-pill px-3 py-1 btn-amenity mb-2 me-1';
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