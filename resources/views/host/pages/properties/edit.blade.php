@php
    $propertyAmenities = $propertyAmenities ?? [];
@endphp

<div class="modal fade" id="editPropertyModal" tabindex="-1" aria-labelledby="editPropertyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 shadow border-0">
            <form action="{{ route('host.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold fs-4" id="editPropertyModalLabel">Edit Listing Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase text-secondary tracking-wider" style="font-size: 11px;">Property Photos</label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="position-relative rounded-3 overflow-hidden shadow-sm border" style="height: 120px;">
                                    @if($property->images->isNotEmpty())
                                        <img src="{{ asset($property->images->first()->image_path) }}" class="w-100 h-100 object-fit-cover" alt="Current Cover">
                                        <div class="position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-50 text-white text-center py-1 small">Current Cover</div>
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted small">No Image</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="upload-zone position-relative d-flex flex-column align-items-center justify-content-center border border-dashed rounded-3 p-3 bg-light-subtle" style="height: 120px;">
                                    <i class="bi bi-cloud-arrow-up fs-2 text-primary"></i>
                                    <p class="mb-1 small fw-semibold">Add more photos</p>
                                    
                                    <input type="file" name="images[]" multiple class="form-control opacity-0 position-absolute top-0 start-0 w-100 h-100" style="cursor: pointer; z-index: 2;">
                                    
                                    <span class="text-muted" style="font-size: 10px;">JPG, PNG, WEBP (Max 5MB)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase text-secondary tracking-wider" style="font-size: 11px;">Description & Details</label>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="title" class="form-label small fw-semibold">Listing Title</label>
                                <input type="text" name="title" id="title" class="form-control form-control-lg fs-6 rounded-3 @error('title') is-invalid @enderror" 
                                    value="{{ old('title', $property->title) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="type" class="form-label small fw-semibold">Property Type</label>
                                <select name="type" id="type" class="form-select form-select-lg fs-6 rounded-3">
                                    @foreach($propertyTypes as $category => $types)
                                        <optgroup label="{{ ucfirst($category) }}">
                                            @foreach($types as $type)
                                                <option value="{{ $type }}" {{ old('type', $property->type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label small fw-semibold">Description</label>
                                <textarea name="description" id="description" rows="4" class="form-control rounded-3 fs-6 @error('description') is-invalid @enderror" 
                                    placeholder="Tell guests what makes your place special...">{{ old('description', $property->description) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label for="full_address" class="form-label small fw-semibold">Full Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" name="full_address" id="full_address" class="form-control form-control-lg fs-6 border-start-0 rounded-end-3" 
                                        value="{{ old('full_address', $property->full_address) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded-4 border">
                        <label class="form-label fw-bold small text-uppercase text-secondary tracking-wider" style="font-size: 11px;">Pricing (PHP)</label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Price / Night</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-white border-end-0 small text-muted">₱</span>
                                    <input type="number" step="0.01" name="price_per_night" class="form-control border-start-0 fs-6" 
                                        value="{{ old('price_per_night', $property->price_per_night) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Cleaning Fee</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-white border-end-0 small text-muted">₱</span>
                                    <input type="number" step="0.01" name="cleaning_fee" class="form-control border-start-0 fs-6" 
                                        value="{{ old('cleaning_fee', $property->cleaning_fee) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Service Fee</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-white border-end-0 small text-muted">₱</span>
                                    <input type="number" step="0.01" name="service_fee" class="form-control border-start-0 fs-6" 
                                        value="{{ old('service_fee', $property->service_fee) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase text-secondary tracking-wider" style="font-size: 11px;">Stay Logistics</label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Min Stay (Days)</label>
                                <input type="number" name="fixed_days" class="form-control fs-6 rounded-3" value="{{ old('fixed_days', $property->fixed_days) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Check-in</label>
                                <input type="time" name="check_in_time" class="form-control fs-6 rounded-3" value="{{ \Carbon\Carbon::parse($property->check_in_time)->format('H:i') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Check-out</label>
                                <input type="time" name="check_out_time" class="form-control fs-6 rounded-3" value="{{ \Carbon\Carbon::parse($property->check_out_time)->format('H:i') }}">
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold small text-uppercase text-secondary tracking-wider" style="font-size: 11px;">Space & Capacity</label>
                        <div class="row g-3 text-center">
                            <div class="col-3">
                                <div class="border rounded-4 p-2 bg-white shadow-sm">
                                    <label class="d-block small text-muted mb-1" style="font-size: 10px;">GUESTS</label>
                                    <input type="number" name="max_guests" class="form-control form-control-sm border-0 text-center fw-bold fs-5" value="{{ old('max_guests', $property->max_guests) }}">
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="border rounded-4 p-2 bg-white shadow-sm">
                                    <label class="d-block small text-muted mb-1" style="font-size: 10px;">ROOMS</label>
                                    <input type="number" name="bedrooms" class="form-control form-control-sm border-0 text-center fw-bold fs-5" value="{{ old('bedrooms', $property->bedrooms) }}">
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="border rounded-4 p-2 bg-white shadow-sm">
                                    <label class="d-block small text-muted mb-1" style="font-size: 10px;">BEDS</label>
                                    <input type="number" name="beds" class="form-control form-control-sm border-0 text-center fw-bold fs-5" value="{{ old('beds', $property->beds) }}">
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="border rounded-4 p-2 bg-white shadow-sm">
                                    <label class="d-block small text-muted mb-1" style="font-size: 10px;">BATHS</label>
                                    <input type="number" name="bathrooms" class="form-control form-control-sm border-0 text-center fw-bold fs-5" value="{{ old('bathrooms', $property->bathrooms) }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-semibold shadow-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .tracking-wider { letter-spacing: 0.05em; }
    .object-fit-cover { object-fit: cover; }
    .upload-zone { border: 2px dashed #e2e8f0 !important; transition: all 0.3s ease; }
    .upload-zone:hover { border-color: #3b82f6 !important; background-color: #eff6ff !important; }
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
</style>