@php
$propertyAmenities = $propertyAmenities ?? [];
@endphp
<div class="modal fade" id="editPropertyModal" tabindex="-1" aria-labelledby="editPropertyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-sm border-0">
            <form action="{{ route('host.properties.update', $property->id) }}" method="POST" class="create-property" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="editPropertyModalLabel">Edit Property Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="title" class="form-label fw-semibold">Title</label>
                            <input type="text" name="title" id="title" class="form-control rounded-3 @error('title') is-invalid @enderror" 
                                value="{{ old('title', $property->title) }}">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="type" class="form-label fw-semibold">Type</label>
                            <input type="text" name="type" id="type" class="form-control rounded-3 @error('type') is-invalid @enderror" 
                                value="{{ old('type', $property->type) }}">
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label for="full_address" class="form-label fw-semibold">Full Address</label>
                            <input type="text" name="full_address" id="full_address" class="form-control rounded-3 @error('full_address') is-invalid @enderror" 
                                value="{{ old('full_address', $property->full_address) }}">
                            @error('full_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="price_per_night" class="form-label fw-semibold">Price per Night (₱)</label>
                            <input type="number" step="0.01" name="price_per_night" id="price_per_night" class="form-control rounded-3 @error('price_per_night') is-invalid @enderror" 
                                value="{{ old('price_per_night', $property->price_per_night) }}">
                            @error('price_per_night')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="cleaning_fee" class="form-label fw-semibold">Cleaning Fee (₱)</label>
                            <input type="number" step="0.01" name="cleaning_fee" id="cleaning_fee" class="form-control rounded-3 @error('cleaning_fee') is-invalid @enderror" 
                                value="{{ old('cleaning_fee', $property->cleaning_fee) }}">
                            @error('cleaning_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="service_fee" class="form-label fw-semibold">Service Fee (₱)</label>
                            <input type="number" step="0.01" name="service_fee" id="service_fee" class="form-control rounded-3 @error('service_fee') is-invalid @enderror" 
                                value="{{ old('service_fee', $property->service_fee) }}">
                            @error('service_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="fixed_days" class="form-label fw-semibold">Minimum Stay (days)</label>
                            <input type="number" min="1" name="fixed_days" id="fixed_days" class="form-control rounded-3 @error('fixed_days') is-invalid @enderror" 
                                value="{{ old('fixed_days', $property->fixed_days) }}">
                            @error('fixed_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label for="check_in_time" class="form-label fw-semibold">Check-in Time</label>
                            <input type="time" name="check_in_time" id="check_in_time" class="form-control rounded-3 @error('check_in_time') is-invalid @enderror" 
                                value="{{ old('check_in_time', $property->check_in_time) }}">
                            @error('check_in_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label for="check_out_time" class="form-label fw-semibold">Check-out Time</label>
                            <input type="time" name="check_out_time" id="check_out_time" class="form-control rounded-3 @error('check_out_time') is-invalid @enderror" 
                                value="{{ old('check_out_time', $property->check_out_time) }}">
                            @error('check_out_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <h6 class="fw-semibold mb-2">Property Capacity</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label for="max_guests" class="form-label fw-semibold">Max Guests</label>
                            <input type="number" min="1" name="max_guests" id="max_guests" class="form-control rounded-3 @error('max_guests') is-invalid @enderror" 
                                value="{{ old('max_guests', $property->max_guests) }}">
                            @error('max_guests')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label for="bedrooms" class="form-label fw-semibold">Bedrooms</label>
                            <input type="number" min="0" name="bedrooms" id="bedrooms" class="form-control rounded-3 @error('bedrooms') is-invalid @enderror" 
                                value="{{ old('bedrooms', $property->bedrooms) }}">
                            @error('bedrooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label for="bathrooms" class="form-label fw-semibold">Bathrooms</label>
                            <input type="number" min="0" name="bathrooms" id="bathrooms" class="form-control rounded-3 @error('bathrooms') is-invalid @enderror" 
                                value="{{ old('bathrooms', $property->bathrooms) }}">
                            @error('bathrooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label for="beds" class="form-label fw-semibold">Beds</label>
                            <input type="number" min="0" name="beds" id="beds" class="form-control rounded-3 @error('beds') is-invalid @enderror" 
                                value="{{ old('beds', $property->beds) }}">
                            @error('beds')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
