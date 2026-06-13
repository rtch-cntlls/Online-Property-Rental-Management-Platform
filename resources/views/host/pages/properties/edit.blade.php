@php
    $propertyAmenities = $propertyAmenities ?? [];
@endphp

<div class="modal fade" id="editPropertyModal" tabindex="-1" aria-labelledby="editPropertyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-3 shadow border-0">
            <form action="{{ route('host.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header border-bottom border-light-subtle py-3 px-4 bg-light-subtle">
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0.5" id="editPropertyModalLabel" style="font-size: 0.95rem;">Edit Listing Details</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem;">Modify registration settings, capacity details, and structural rules.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.7rem;"></button>
                </div>
  
                <div class="modal-body px-4 py-3" style="background-color: #fafafa;">
                    <div class="row g-3">

                        <div class="col-md-7">
                            <div class="bg-white border rounded-3 p-3 shadow-sm h-100">
                                <span class="fw-bold text-uppercase text-primary d-block mb-3" style="font-size: 9px; letter-spacing: 0.5px;">General Information</span>
                                
                                <div class="row g-2.5">
                                    <div class="col-12">
                                        <label for="title" class="form-label mb-1 fw-medium text-secondary" style="font-size: 11px;">Listing Title</label>
                                        <input type="text" name="title" id="title" class="form-control form-control-sm rounded-2 @error('title') is-invalid @enderror" 
                                            value="{{ old('title', $property->title) }}" style="font-size: 0.8rem;">
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="type" class="form-label mb-1 fw-medium text-secondary" style="font-size: 11px;">Property Type</label>
                                        <select name="type" id="type" class="form-select form-select-sm rounded-2 text-dark" style="font-size: 0.8rem;">
                                            @foreach($propertyTypes as $category => $types)
                                                <optgroup label="{{ ucfirst($category) }}" style="font-size: 0.75rem;">
                                                    @foreach($types as $type)
                                                        <option value="{{ $type }}" {{ old('type', $property->type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="description" class="form-label mb-1 fw-medium text-secondary" style="font-size: 11px;">Description</label>
                                        <textarea name="description" id="description" rows="3" class="form-control rounded-2 @error('description') is-invalid @enderror" 
                                            placeholder="Tell guests what makes your place special..." style="font-size: 0.8rem; height: 74px;">{{ old('description', $property->description) }}</textarea>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="full_address" class="form-label mb-1 fw-medium text-secondary" style="font-size: 11px;">Full Address</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light border-end-0 text-muted" style="font-size: 0.75rem;"><i class="bi bi-geo-alt"></i></span>
                                            <input type="text" name="full_address" id="full_address" class="form-control border-start-0 rounded-end-2" 
                                                value="{{ old('full_address', $property->full_address) }}" style="font-size: 0.8rem;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5 d-flex flex-column gap-3">

                            <div class="bg-white border rounded-3 p-3 shadow-sm">
                                <span class="fw-bold text-uppercase text-primary d-block mb-2.5" style="font-size: 9px; letter-spacing: 0.5px;">Media Uploads</span>
                                <div class="row g-2">
                                    <div class="col-4">
                                        <div class="position-relative rounded-2 overflow-hidden border bg-light" style="height: 68px;">
                                            @if($property->images->isNotEmpty())
                                                <img src="{{ asset($property->images->first()->image_path) }}" class="w-100 h-100 object-fit-cover" alt="Cover">
                                                <div class="position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-70 text-white text-center py-0.5" style="font-size: 8px;">Cover</div>
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted" style="font-size: 9px;">No Image</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="upload-zone position-relative d-flex flex-column align-items-center justify-content-center border border-dashed rounded-2 p-1 bg-light-subtle" style="height: 68px;">
                                            <i class="bi bi-cloud-arrow-up fs-5 text-secondary mb-0.5"></i>
                                            <p class="mb-0 fw-medium text-dark" style="font-size: 10px;">Upload images</p>
                                            <input type="file" name="images[]" multiple class="form-control opacity-0 position-absolute top-0 start-0 w-100 h-100" style="cursor: pointer; z-index: 2;">
                                            <span class="text-muted" style="font-size: 8px;">Max 5MB</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white border rounded-3 p-3 shadow-sm">
                                <span class="fw-bold text-uppercase text-primary d-block mb-2.5" style="font-size: 9px; letter-spacing: 0.5px;">Pricing & Fees (PHP)</span>
                                <div class="d-flex flex-column gap-2">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <label class="fw-medium text-secondary" style="font-size: 11px;">Base Rate / Night</label>
                                        <div class="input-group input-group-sm w-50">
                                            <span class="input-group-text bg-light text-muted" style="font-size: 0.75rem;">₱</span>
                                            <input type="number" step="0.01" name="price_per_night" class="form-control text-end px-2" value="{{ old('price_per_night', $property->price_per_night) }}" style="font-size: 0.8rem;">
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <label class="fw-medium text-secondary" style="font-size: 11px;">Cleaning Surcharge</label>
                                        <div class="input-group input-group-sm w-50">
                                            <span class="input-group-text bg-light text-muted" style="font-size: 0.75rem;">₱</span>
                                            <input type="number" step="0.01" name="cleaning_fee" class="form-control text-end px-2" value="{{ old('cleaning_fee', $property->cleaning_fee) }}" style="font-size: 0.8rem;">
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <label class="fw-medium text-secondary" style="font-size: 11px;">Service Surcharge</label>
                                        <div class="input-group input-group-sm w-50">
                                            <span class="input-group-text bg-light text-muted" style="font-size: 0.75rem;">₱</span>
                                            <input type="number" step="0.01" name="service_fee" class="form-control text-end px-2" value="{{ old('service_fee', $property->service_fee) }}" style="font-size: 0.8rem;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white border rounded-3 p-3 shadow-sm">
                                <span class="fw-bold text-uppercase text-primary d-block mb-2.5" style="font-size: 9px; letter-spacing: 0.5px;">Logistics & Operations</span>
                                <div class="row g-2">
                                    <div class="col-4">
                                        <label class="form-label mb-0.5 fw-medium text-secondary" style="font-size: 10px;">Min Days</label>
                                        <input type="number" name="fixed_days" class="form-control form-control-sm text-center rounded-2" value="{{ old('fixed_days', $property->fixed_days) }}" style="font-size: 0.8rem;">
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label mb-0.5 fw-medium text-secondary" style="font-size: 10px;">Check-In</label>
                                        <input type="time" name="check_in_time" class="form-control form-control-sm text-center rounded-2 px-1" value="{{ \Carbon\Carbon::parse($property->check_in_time)->format('H:i') }}" style="font-size: 0.78rem;">
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label mb-0.5 fw-medium text-secondary" style="font-size: 10px;">Check-Out</label>
                                        <input type="time" name="check_out_time" class="form-control form-control-sm text-center rounded-2 px-1" value="{{ \Carbon\Carbon::parse($property->check_out_time)->format('H:i') }}" style="font-size: 0.78rem;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="bg-white border rounded-3 p-2.5 shadow-sm">
                                <span class="fw-bold text-uppercase text-primary d-block mb-2 px-1" style="font-size: 9px; letter-spacing: 0.5px;">Space Configuration Matrix</span>
                                <div class="row g-0 border rounded-2 overflow-hidden bg-light-subtle">
                                    <div class="col-3 p-2 text-center border-end bg-white">
                                        <label class="d-block fw-semibold text-secondary mb-1" style="font-size: 9px; letter-spacing: 0.3px;">MAX GUESTS</label>
                                        <input type="number" name="max_guests" class="form-control form-control-sm border-0 bg-transparent text-center fw-bold p-0 text-dark fs-6" value="{{ old('max_guests', $property->max_guests) }}">
                                    </div>
                                    <div class="col-3 p-2 text-center border-end bg-white">
                                        <label class="d-block fw-semibold text-secondary mb-1" style="font-size: 9px; letter-spacing: 0.3px;">BEDROOMS</label>
                                        <input type="number" name="bedrooms" class="form-control form-control-sm border-0 bg-transparent text-center fw-bold p-0 text-dark fs-6" value="{{ old('bedrooms', $property->bedrooms) }}">
                                    </div>
                                    <div class="col-3 p-2 text-center border-end bg-white">
                                        <label class="d-block fw-semibold text-secondary mb-1" style="font-size: 9px; letter-spacing: 0.3px;">TOTAL BEDS</label>
                                        <input type="number" name="beds" class="form-control form-control-sm border-0 bg-transparent text-center fw-bold p-0 text-dark fs-6" value="{{ old('beds', $property->beds) }}">
                                    </div>
                                    <div class="col-3 p-2 text-center bg-white">
                                        <label class="d-block fw-semibold text-secondary mb-1" style="font-size: 9px; letter-spacing: 0.3px;">BATHROOMS</label>
                                        <input type="number" name="bathrooms" class="form-control form-control-sm border-0 bg-transparent text-center fw-bold p-0 text-dark fs-6" value="{{ old('bathrooms', $property->bathrooms) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer border-top border-light-subtle py-2 px-4 bg-light-subtle">
                    <button type="button" class="btn btn-link link-secondary text-decoration-none py-1.5 px-3" data-bs-dismiss="modal" style="font-size: 0.8rem;">Cancel</button>
                    <button type="submit" class="btn btn-dark rounded-2 py-1.5 px-4 fw-medium shadow-sm" style="font-size: 0.8rem;">Update Listing</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .object-fit-cover { object-fit: cover; }
    .upload-zone { border: 1px dashed #cbd5e1 !important; transition: all 0.2s ease-in-out; }
    .upload-zone:hover { border-color: #64748b !important; background-color: #f8fafc !important; }

    .form-control:focus, .form-select:focus {
        border-color: #94a3b8 !important;
        box-shadow: 0 0 0 2px rgba(148, 163, 184, 0.15) !important;
    }
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        opacity: 0.5;
    }
</style>