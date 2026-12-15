@php
    $propertyTypes = $propertyTypes ?? [];
    $coverImage = ($property->images ?? collect())->first();
    $checkInValue = !empty($property->check_in_time)
        ? \Carbon\Carbon::parse($property->check_in_time)->format('H:i')
        : '14:00';
    $checkOutValue = !empty($property->check_out_time)
        ? \Carbon\Carbon::parse($property->check_out_time)->format('H:i')
        : '12:00';
@endphp

<div class="modal fade"
     id="editPropertyModal"
     tabindex="-1"
     aria-labelledby="editPropertyModalLabel"
     aria-hidden="true">
    <form action="{{ route('host.properties.update', $property->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content host-edit-modal rounded-3 border border-light shadow overflow-hidden bg-white">
                <!-- Modal Header -->
                <div class="modal-header host-edit-modal-header border-bottom border-light px-4 py-3 flex-shrink-0">
                    <div>
                        <h6 class="modal-title fw-bold mb-1" id="editPropertyModalLabel">
                            Edit Listing Details
                        </h6>
                        <p class="host-edit-modal-sub mb-0">
                            Modify property information, nightly rates, capacity matrix, and operational rules.
                        </p>
                    </div>
                    <button type="button"
                            class="btn-close shadow-none"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-4 host-edit-modal-body">
                    <div class="row g-3">
                        <!-- Left Column: General Information -->
                        <div class="col-12 col-lg-7">
                            <div class="host-edit-panel rounded-4 bg-white border border-light p-3 h-100 d-flex flex-column">
                                <span class="host-edit-section-eyebrow text-uppercase fw-bold d-block mb-3">
                                    General Information
                                </span>

                                <div class="mb-3">
                                    <label for="editPropTitle" class="form-label host-edit-label fw-semibold mb-1">
                                        Listing Title
                                    </label>
                                    <input type="text"
                                           name="title"
                                           id="editPropTitle"
                                           class="form-control host-edit-input rounded-3 @error('title') is-invalid @enderror"
                                           value="{{ old('title', $property->title) }}"
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="editPropType" class="form-label host-edit-label fw-semibold mb-1">
                                        Property Type
                                    </label>
                                    <select name="type"
                                            id="editPropType"
                                            class="form-select host-edit-input rounded-3 @error('type') is-invalid @enderror"
                                            required>
                                        @foreach($propertyTypes as $category => $types)
                                            <optgroup label="{{ ucfirst((string) $category) }}">
                                                @foreach($types as $type)
                                                    <option value="{{ $type }}" {{ old('type', $property->type) === $type ? 'selected' : '' }}>
                                                        {{ $type }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="editPropDescription" class="form-label host-edit-label fw-semibold mb-1">
                                        Description
                                    </label>
                                    <textarea name="description"
                                              id="editPropDescription"
                                              rows="3"
                                              class="form-control host-edit-input host-edit-textarea rounded-3 @error('description') is-invalid @enderror"
                                              placeholder="Tell guests what makes your place special...">{{ old('description', $property->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mt-auto">
                                    <label for="editPropAddress" class="form-label host-edit-label fw-semibold mb-1">
                                        Full Address
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text host-edit-addon rounded-start-3">
                                            <i class="bi bi-geo-alt"></i>
                                        </span>
                                        <input type="text"
                                               name="full_address"
                                               id="editPropAddress"
                                               class="form-control host-edit-input rounded-end-3 @error('full_address') is-invalid @enderror"
                                               value="{{ old('full_address', $property->full_address) }}"
                                               required>
                                    </div>
                                    @error('full_address')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Media, Pricing & Schedule -->
                        <div class="col-12 col-lg-5 d-flex flex-column gap-3">
                            <!-- Media Uploads -->
                            <div class="host-edit-panel rounded-4 bg-white border border-light p-3">
                                <span class="host-edit-section-eyebrow text-uppercase fw-bold d-block mb-2">
                                    Media Uploads
                                </span>

                                <div class="row g-2 align-items-stretch">
                                    <div class="col-4">
                                        <div class="host-edit-cover-box position-relative rounded-3 overflow-hidden border border-light">
                                            @if($coverImage && !empty($coverImage->image_path))
                                                <img src="{{ asset($coverImage->image_path) }}"
                                                     class="w-100 h-100 object-fit-cover"
                                                     alt="Cover photo">
                                                <span class="host-edit-cover-tag position-absolute bottom-0 start-0 w-100 text-center text-uppercase fw-bold">
                                                    Cover
                                                </span>
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center host-edit-no-cover">
                                                    No Image
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-8">
                                        <div class="host-edit-upload-box position-relative d-flex flex-column align-items-center justify-content-center rounded-3 p-2 text-center">
                                            <i class="bi bi-cloud-arrow-up mb-1"></i>
                                            <span class="host-edit-upload-title fw-semibold d-block">
                                                Add gallery photos
                                            </span>
                                            <span class="host-edit-upload-hint d-block">
                                                JPG, PNG, WEBP &middot; Max 5 MB
                                            </span>
                                            <input type="file"
                                                   name="images[]"
                                                   multiple
                                                   accept="image/jpeg,image/png,image/jpg,image/webp,image/avif"
                                                   class="form-control opacity-0 position-absolute top-0 start-0 w-100 h-100 host-edit-file-input">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pricing & Fees -->
                            <div class="host-edit-panel rounded-4 bg-white border border-light p-3">
                                <span class="host-edit-section-eyebrow text-uppercase fw-bold d-block mb-2">
                                    Pricing &amp; Fees (PHP)
                                </span>

                                <div class="d-flex flex-column gap-2">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <label for="editNightlyRate" class="host-edit-label fw-semibold mb-0">
                                            Base Rate / Night
                                        </label>
                                        <div class="input-group input-group-sm host-edit-currency-group">
                                            <span class="input-group-text host-edit-addon rounded-start-3">&#8369;</span>
                                            <input id="editNightlyRate"
                                                   type="number"
                                                   step="0.01"
                                                   min="0"
                                                   name="price_per_night"
                                                   class="form-control host-edit-input text-end  rounded-end-3"
                                                   value="{{ old('price_per_night', $property->price_per_night) }}"
                                                   required>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <label for="editCleaningFee" class="host-edit-label fw-semibold mb-0">
                                            Cleaning Surcharge
                                        </label>
                                        <div class="input-group input-group-sm host-edit-currency-group">
                                            <span class="input-group-text host-edit-addon rounded-start-3">&#8369;</span>
                                            <input id="editCleaningFee"
                                                   type="number"
                                                   step="0.01"
                                                   min="0"
                                                   name="cleaning_fee"
                                                   class="form-control host-edit-input text-end  rounded-end-3"
                                                   value="{{ old('cleaning_fee', $property->cleaning_fee ?? 0) }}">
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <label for="editServiceFee" class="host-edit-label fw-semibold mb-0">
                                            Service Surcharge
                                        </label>
                                        <div class="input-group input-group-sm host-edit-currency-group">
                                            <span class="input-group-text host-edit-addon rounded-start-3">&#8369;</span>
                                            <input id="editServiceFee"
                                                   type="number"
                                                   step="0.01"
                                                   min="0"
                                                   name="service_fee"
                                                   class="form-control host-edit-input text-end  rounded-end-3"
                                                   value="{{ old('service_fee', $property->service_fee ?? 0) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Logistics & Operations -->
                            <div class="host-edit-panel rounded-4 bg-white border border-light p-3">
                                <span class="host-edit-section-eyebrow text-uppercase fw-bold d-block mb-2">
                                    Logistics &amp; Operations
                                </span>

                                <div class="row g-2">
                                    <div class="col-4">
                                        <label for="editFixedDays" class="form-label host-edit-mini-label fw-semibold d-block mb-1">
                                            Min Days
                                        </label>
                                        <input id="editFixedDays"
                                               type="number"
                                               min="1"
                                               name="fixed_days"
                                               class="form-control form-control-sm host-edit-input text-center  rounded-3"
                                               value="{{ old('fixed_days', $property->fixed_days ?? 1) }}">
                                    </div>

                                    <div class="col-4">
                                        <label for="editCheckIn" class="form-label host-edit-mini-label fw-semibold d-block mb-1">
                                            Check-In
                                        </label>
                                        <input id="editCheckIn"
                                               type="time"
                                               name="check_in_time"
                                               class="form-control form-control-sm host-edit-input text-center  rounded-3 px-1"
                                               value="{{ old('check_in_time', $checkInValue) }}">
                                    </div>

                                    <div class="col-4">
                                        <label for="editCheckOut" class="form-label host-edit-mini-label fw-semibold d-block mb-1">
                                            Check-Out
                                        </label>
                                        <input id="editCheckOut"
                                               type="time"
                                               name="check_out_time"
                                               class="form-control form-control-sm host-edit-input text-center  rounded-3 px-1"
                                               value="{{ old('check_out_time', $checkOutValue) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Row: Space Configuration Matrix -->
                        <div class="col-12">
                            <div class="host-edit-panel rounded-4 bg-white border border-light p-3">
                                <span class="host-edit-section-eyebrow text-uppercase fw-bold d-block mb-2">
                                    Space Configuration Matrix
                                </span>

                                <div class="row g-0 border border-light rounded-3 overflow-hidden host-edit-matrix">
                                    <div class="col-6 col-sm-3 p-3 text-center border-end border-bottom border-light bg-white">
                                        <label for="editMaxGuests" class="d-block fw-bold text-uppercase host-edit-matrix-label mb-1">
                                            Max Guests
                                        </label>
                                        <input id="editMaxGuests"
                                               type="number"
                                               min="1"
                                               name="max_guests"
                                               class="form-control form-control-sm border-0 bg-transparent text-center fw-bold  p-0 host-edit-matrix-input"
                                               value="{{ old('max_guests', $property->max_guests) }}"
                                               required>
                                    </div>

                                    <div class="col-6 col-sm-3 p-3 text-center border-end border-bottom border-light bg-white">
                                        <label for="editBedrooms" class="d-block fw-bold text-uppercase host-edit-matrix-label mb-1">
                                            Bedrooms
                                        </label>
                                        <input id="editBedrooms"
                                               type="number"
                                               min="0"
                                               name="bedrooms"
                                               class="form-control form-control-sm border-0 bg-transparent text-center fw-bold  p-0 host-edit-matrix-input"
                                               value="{{ old('bedrooms', $property->bedrooms) }}"
                                               required>
                                    </div>

                                    <div class="col-6 col-sm-3 p-3 text-center border-end border-light bg-white">
                                        <label for="editBeds" class="d-block fw-bold text-uppercase host-edit-matrix-label mb-1">
                                            Total Beds
                                        </label>
                                        <input id="editBeds"
                                               type="number"
                                               min="0"
                                               name="beds"
                                               class="form-control form-control-sm border-0 bg-transparent text-center fw-bold  p-0 host-edit-matrix-input"
                                               value="{{ old('beds', $property->beds) }}"
                                               required>
                                    </div>

                                    <div class="col-6 col-sm-3 p-3 text-center bg-white">
                                        <label for="editBathrooms" class="d-block fw-bold text-uppercase host-edit-matrix-label mb-1">
                                            Bathrooms
                                        </label>
                                        <input id="editBathrooms"
                                               type="number"
                                               min="0"
                                               name="bathrooms"
                                               class="form-control form-control-sm border-0 bg-transparent text-center fw-bold  p-0 host-edit-matrix-input"
                                               value="{{ old('bathrooms', $property->bathrooms) }}"
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer host-edit-modal-footer border-top border-light px-4 py-3 flex-shrink-0">
                    <button type="button"
                            class="btn btn-sm host-edit-cancel-btn rounded-3 px-3 py-2 fw-semibold"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit"
                            class="btn btn-sm host-edit-save-btn rounded-3 px-4 py-2 fw-semibold">
                        Update Listing
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>