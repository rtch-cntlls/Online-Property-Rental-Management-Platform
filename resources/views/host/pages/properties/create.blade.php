@extends('layouts.host')
@section('title', 'Add Property • E-Rent')
@section('content')
@include('components.sweetAlert')
<div class="container create-property">
    <div class="card shadow-sm border-0 p-4">
        <form action="{{ route('host.properties.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h4 class="fw-semibold text-primary">
                    <i class="fas fa-plus-circle me-2"></i> Add New Property
                </h4>
                <div>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus fa-sm me-2"></i><span class="text-uppercase fw-semibold small">Add Property</span>
                    </button>
                    <a href="{{ route('host.properties') }}" class="btn btn-outline-secondary btn-sm">
                        <span class="text-uppercase fw-semibold small">Cancel</span>
                    </a>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-12">
                    <div>
                        <label for="title" class="form-label fw-semibold small">Title</label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="Property Title">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-12">
                    <div>
                        <label for="description" class="form-label fw-semibold small">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-control form-control-lg rounded-3 @error('description') is-invalid @enderror" placeholder="Write a brief description">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div>
                        <label for="type" class="form-label fw-semibold small">Property Type</label>
                        <select name="type" id="type" class="form-select rounded-3 @error('type') is-invalid @enderror">
                            <option value="" selected disabled>Select a property type</option>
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
                </div>
                <div class="col-md-6">
                    <div>
                        <label for="full_address" class="form-label fw-semibold small">Full Address</label>
                        <div class="input-group rounded-3">
                            <span class="input-group-text bg-light"><i class="fas fa-map-marker-alt"></i></span>
                            <input type="text" name="full_address" id="full_address" class="form-control rounded-end @error('full_address') is-invalid @enderror" value="{{ old('full_address') }}" placeholder="123 Street, City, Country">
                            @error('full_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <label for="price_per_night" class="form-label fw-semibold small">Price (₱)</label>
                        <div class="input-group rounded-3">
                            <span class="input-group-text bg-light">₱</span>
                            <input type="number" step="0.01" name="price_per_night" id="price_per_night" class="form-control rounded-end @error('price_per_night') is-invalid @enderror" value="{{ old('price_per_night') }}">
                            @error('price_per_night')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <label for="cleaning_fee" class="form-label fw-semibold small">Cleaning Fee (₱)</label>
                        <div class="input-group rounded-3">
                            <span class="input-group-text bg-light">₱</span>
                            <input type="number" step="0.01" name="cleaning_fee" id="cleaning_fee" class="form-control rounded-end @error('cleaning_fee') is-invalid @enderror" value="{{ old('cleaning_fee') }}">
                            @error('cleaning_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <label for="service_fee" class="form-label fw-semibold small">Service Fee (₱)</label>
                        <div class="input-group rounded-3">
                            <span class="input-group-text bg-light">₱</span>
                            <input type="number" step="0.01" name="service_fee" id="service_fee" class="form-control rounded-end @error('service_fee') is-invalid @enderror" value="{{ old('service_fee') }}">
                            @error('service_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div>
                        <label for="max_guests" class="form-label fw-semibold small">Max Guests</label>
                        <div class="input-group rounded-3">
                            <span class="input-group-text bg-light"><i class="fas fa-users"></i></span>
                            <input type="number" name="max_guests" id="max_guests" class="form-control rounded-end @error('max_guests') is-invalid @enderror" value="{{ old('max_guests') }}">
                            @error('max_guests')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div>
                        <label for="bedrooms" class="form-label fw-semibold small">Bedrooms</label>
                        <div class="input-group rounded-3">
                            <span class="input-group-text bg-light"><i class="fas fa-bed"></i></span>
                            <input type="number" name="bedrooms" id="bedrooms" class="form-control rounded-end @error('bedrooms') is-invalid @enderror" value="{{ old('bedrooms') }}">
                            @error('bedrooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div>
                        <label for="bathrooms" class="form-label fw-semibold small">Bathrooms</label>
                        <div class="input-group rounded-3">
                            <span class="input-group-text bg-light"><i class="fas fa-shower"></i></span>
                            <input type="number" name="bathrooms" id="bathrooms" class="form-control rounded-end @error('bathrooms') is-invalid @enderror" value="{{ old('bathrooms') }}">
                            @error('bathrooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div>
                        <label for="beds" class="form-label fw-semibold small">Beds</label>
                        <div class="input-group rounded-3">
                            <span class="input-group-text bg-light"><i class="fas fa-bed-pulse"></i></span>
                            <input type="number" name="beds" id="beds" class="form-control rounded-end @error('beds') is-invalid @enderror" value="{{ old('beds') }}">
                            @error('beds')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <label for="fixed_days" class="form-label fw-semibold small">Fixed Days (optional)</label>
                        <div class="input-group rounded-3">
                            <span class="input-group-text bg-light"><i class="fas fa-calendar-days"></i></span>
                            <input type="number" name="fixed_days" id="fixed_days" class="form-control rounded-end @error('fixed_days') is-invalid @enderror" value="{{ old('fixed_days') }}">
                            @error('fixed_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <label for="check_in_time" class="form-label fw-semibold small">Check-in Time</label>
                        <input type="time" name="check_in_time" id="check_in_time" class="form-control @error('check_in_time') is-invalid @enderror" value="{{ old('check_in_time') }}">
                        @error('check_in_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <label for="check_out_time" class="form-label fw-semibold small">Check-out Time</label>
                        <input type="time" name="check_out_time" id="check_out_time" class="form-control @error('check_out_time') is-invalid @enderror" value="{{ old('check_out_time') }}">
                        @error('check_out_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-12">
                    <div>
                        <label for="images" class="form-label fw-semibold small">Property Images</label>
                        <input type="file" name="images[]" id="images" class="form-control @error('images.*') is-invalid @enderror" multiple accept="image/*">
                        <small class="text-muted">You can select multiple images</small>
                        @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-12">
                    <div>
                        <label class="form-label fw-semibold small">Amenities</label>
                        <div id="amenities-container" class="d-flex flex-wrap gap-2"></div>
                        <input type="hidden" name="amenities" id="amenities-input" value="{{ old('amenities', '') }}">
                        @error('amenities')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const amenitiesData = @json($propertyAmenities);
    const typeSelect = document.getElementById('type');
    const amenitiesContainer = document.getElementById('amenities-container');
    const amenitiesInput = document.getElementById('amenities-input');

    function renderAmenities(selectedType) {
        amenitiesContainer.innerHTML = '';
        if (!amenitiesData[selectedType]) return;

        amenitiesData[selectedType].forEach(amenity => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-outline-secondary btn-sm';
            button.textContent = amenity;

            button.addEventListener('click', function() {
                this.classList.toggle('btn-success');
                this.classList.toggle('btn-outline-secondary');

                const selected = Array.from(amenitiesContainer.querySelectorAll('.btn-success'))
                    .map(btn => btn.textContent);
                amenitiesInput.value = selected.join(',');
            });

            const oldAmenities = amenitiesInput.value.split(',');
            if (oldAmenities.includes(amenity)) {
                button.classList.remove('btn-outline-secondary');
                button.classList.add('btn-success');
            }

            amenitiesContainer.appendChild(button);
        });
    }

    typeSelect.addEventListener('change', function() {
        renderAmenities(this.value);
    });

    if (typeSelect.value) {
        renderAmenities(typeSelect.value);
    }
</script>
@endsection
