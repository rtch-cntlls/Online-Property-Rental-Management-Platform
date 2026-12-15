@extends('layouts.host')

@section('title', 'Add Property')
@section('page_heading', 'Create New Listing')


@section('content')
@include('components.sweetAlert')

<div class="host-create-prop-page">
    <form action="{{ route('host.properties.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="propertyForm"
          data-amenities='@json($propertyAmenities ?? [])'>
        @csrf

        <!-- Top Header & Navigation Controls -->
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb host-breadcrumb mb-1">
                        <li class="breadcrumb-item">
                            <a href="{{ route('host.properties') }}" class="text-decoration-none">Properties</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">New Listing</li>
                    </ol>
                </nav>
                <h2 class="host-create-title fw-bold mb-0">
                    Create New Listing
                </h2>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 align-self-start align-self-md-center">
                <a href="{{ route('host.properties') }}"
                   class="btn btn-sm host-wizard-cancel-btn rounded-3 px-3 py-2 fw-semibold text-decoration-none">
                    Cancel
                </a>

                <button type="button"
                        id="prevBtn"
                        class="btn btn-sm host-wizard-back-btn rounded-3 px-3 py-2 fw-semibold d-none">
                    Back
                </button>

                <button type="button"
                        id="nextBtn"
                        class="btn btn-sm host-wizard-next-btn rounded-3 px-4 py-2 fw-semibold">
                    Next Step
                </button>

                <button type="submit"
                        id="submitBtn"
                        class="btn btn-sm host-wizard-submit-btn rounded-3 px-4 py-2 fw-semibold d-none d-inline-flex align-items-center gap-2">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <span>Publish Listing</span>
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 px-3 mb-4 host-create-alert" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Stepper Bar -->
        <div class="host-stepper-card rounded-3 bg-white border border-light shadow-sm p-3 mb-4">
            <div class="row g-2 text-center">
                <div class="col-6 col-sm-3">
                    <div class="step-indicator active-step rounded-3 py-2 px-2" id="ind-0" data-step="0">
                        <span class="indicator-circle mx-auto mb-1 d-flex align-items-center justify-content-center fw-bold rounded-circle">
                            1
                        </span>
                        <span class="step-label fw-semibold d-block">Core Info</span>
                    </div>
                </div>

                <div class="col-6 col-sm-3">
                    <div class="step-indicator rounded-3 py-2 px-2" id="ind-1" data-step="1">
                        <span class="indicator-circle mx-auto mb-1 d-flex align-items-center justify-content-center fw-bold rounded-circle">
                            2
                        </span>
                        <span class="step-label fw-semibold d-block">Logistics</span>
                    </div>
                </div>

                <div class="col-6 col-sm-3">
                    <div class="step-indicator rounded-3 py-2 px-2" id="ind-2" data-step="2">
                        <span class="indicator-circle mx-auto mb-1 d-flex align-items-center justify-content-center fw-bold rounded-circle">
                            3
                        </span>
                        <span class="step-label fw-semibold d-block">Amenities</span>
                    </div>
                </div>

                <div class="col-6 col-sm-3">
                    <div class="step-indicator rounded-3 py-2 px-2" id="ind-3" data-step="3">
                        <span class="indicator-circle mx-auto mb-1 d-flex align-items-center justify-content-center fw-bold rounded-circle">
                            4
                        </span>
                        <span class="step-label fw-semibold d-block">Media &amp; Rates</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 1: Core Info -->
        <div class="card border border-light bg-white rounded-3 shadow-sm wizard-step">
            <div class="card-header bg-white border-bottom border-light px-4 py-3">
                <h3 class="host-step-heading fw-bold mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-info-circle"></i>
                    <span>Basic Information</span>
                </h3>
                <p class="host-step-sub mb-0">
                    Set up your property's foundational search title and listing summary.
                </p>
            </div>

            <div class="card-body p-4">
                <div class="mb-4">
                    <label for="propTitleInput" class="form-label host-field-label fw-bold mb-1">
                        Property Title
                    </label>
                    <input id="propTitleInput"
                           type="text"
                           name="title"
                           class="form-control host-input rounded-3 @error('title') is-invalid @enderror"
                           value="{{ old('title') }}"
                           placeholder="e.g. Modern Minimalist Condo near IT Park"
                           required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="propDescInput" class="form-label host-field-label fw-bold mb-1">
                        Description
                    </label>
                    <textarea id="propDescInput"
                              name="description"
                              rows="5"
                              class="form-control host-input rounded-3 @error('description') is-invalid @enderror"
                              placeholder="Describe the atmosphere, neighborhood, and unique features..."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Step 2: Logistics -->
        <div class="card border border-light bg-white rounded-3 shadow-sm wizard-step d-none">
            <div class="card-header bg-white border-bottom border-light px-4 py-3">
                <h3 class="host-step-heading fw-bold mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-house-gear"></i>
                    <span>Logistics &amp; Capacities</span>
                </h3>
                <p class="host-step-sub mb-0">
                    Specify structural category, operational hours, and room capacities.
                </p>
            </div>

            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label for="type" class="form-label host-field-label fw-bold mb-1">
                            Property Type
                        </label>
                        <select name="type"
                                id="type"
                                class="form-select host-input rounded-3 @error('type') is-invalid @enderror"
                                required>
                            <option value="" disabled {{ old('type') ? '' : 'selected' }}>Select property type...</option>
                            @foreach($propertyTypes as $category => $types)
                                <optgroup label="{{ ucfirst((string) $category) }}">
                                    @foreach($types as $type)
                                        <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>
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

                    <div class="col-12 col-md-6">
                        <label for="propAddressInput" class="form-label host-field-label fw-bold mb-1">
                            Location
                        </label>
                        <input id="propAddressInput"
                               type="text"
                               name="full_address"
                               class="form-control host-input rounded-3 @error('full_address') is-invalid @enderror"
                               value="{{ old('full_address') }}"
                               placeholder="Street, Barangay, City, Region"
                               required>
                        @error('full_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <label for="maxGuestsInput" class="form-label host-field-label fw-bold mb-1">
                            Max Guests
                        </label>
                        <input id="maxGuestsInput"
                               type="number"
                               min="1"
                               name="max_guests"
                               class="form-control host-input rounded-3 @error('max_guests') is-invalid @enderror"
                               value="{{ old('max_guests', 1) }}"
                               required>
                    </div>

                    <div class="col-6 col-md-3">
                        <label for="bedroomsInput" class="form-label host-field-label fw-bold mb-1">
                            Bedrooms
                        </label>
                        <input id="bedroomsInput"
                               type="number"
                               min="0"
                               name="bedrooms"
                               class="form-control host-input rounded-3 @error('bedrooms') is-invalid @enderror"
                               value="{{ old('bedrooms', 1) }}"
                               required>
                    </div>

                    <div class="col-6 col-md-3">
                        <label for="bedsInput" class="form-label host-field-label fw-bold mb-1">
                            Beds
                        </label>
                        <input id="bedsInput"
                               type="number"
                               min="0"
                               name="beds"
                               class="form-control host-input rounded-3 @error('beds') is-invalid @enderror"
                               value="{{ old('beds', 1) }}"
                               required>
                    </div>

                    <div class="col-6 col-md-3">
                        <label for="bathroomsInput" class="form-label host-field-label fw-bold mb-1">
                            Bathrooms
                        </label>
                        <input id="bathroomsInput"
                               type="number"
                               min="0"
                               name="bathrooms"
                               class="form-control host-input rounded-3 @error('bathrooms') is-invalid @enderror"
                               value="{{ old('bathrooms', 1) }}"
                               required>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label for="checkInTimeInput" class="form-label host-field-label fw-bold mb-1">
                            Check-in Time
                        </label>
                        <input id="checkInTimeInput"
                               type="time"
                               name="check_in_time"
                               class="form-control host-input rounded-3"
                               value="{{ old('check_in_time', '14:00') }}">
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="checkOutTimeInput" class="form-label host-field-label fw-bold mb-1">
                            Check-out Time
                        </label>
                        <input id="checkOutTimeInput"
                               type="time"
                               name="check_out_time"
                               class="form-control host-input rounded-3"
                               value="{{ old('check_out_time', '12:00') }}">
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="fixedDaysInput" class="form-label host-field-label fw-bold mb-1">
                            Stay (Min. Days)
                        </label>
                        <div class="input-group">
                            <input id="fixedDaysInput"
                                   type="number"
                                   min="1"
                                   name="fixed_days"
                                   class="form-control host-input rounded-start-3"
                                   value="{{ old('fixed_days', 1) }}"
                                   placeholder="1">
                            <span class="input-group-text host-input-addon rounded-end-3">Days</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Amenities -->
        <div class="card border border-light bg-white rounded-3 shadow-sm wizard-step d-none">
            <div class="card-header bg-white border-bottom border-light px-4 py-3">
                <h3 class="host-step-heading fw-bold mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-stars"></i>
                    <span>Amenities &amp; Inclusions</span>
                </h3>
                <p class="host-step-sub mb-0">
                    Toggle features available for your selected property category.
                </p>
            </div>

            <div class="card-body p-4">
                <div id="amenities-container" class="d-flex flex-wrap gap-2 py-1">
                    <div class="host-amenities-empty fst-italic">
                        Please select a Property Type in Step 2 to view available amenities.
                    </div>
                </div>
                <input type="hidden" name="amenities" id="amenities-input" value="{{ old('amenities', '') }}">
            </div>
        </div>

        <!-- Step 4: Media & Rates -->
        <div class="card border border-light bg-white rounded-3 shadow-sm wizard-step d-none">
            <div class="card-header bg-white border-bottom border-light px-4 py-3">
                <h3 class="host-step-heading fw-bold mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-wallet2"></i>
                    <span>Photos &amp; Nightly Rates</span>
                </h3>
                <p class="host-step-sub mb-0">
                    Upload property gallery photos and configure nightly rates and fee ratios.
                </p>
            </div>

            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Gallery Upload -->
                    <div class="col-12 col-md-6">
                        <label for="images" class="form-label host-field-label fw-bold mb-1">
                            Property Photos
                        </label>
                        <div class="host-upload-zone rounded-3 p-4 text-center position-relative mb-3">
                            <input type="file"
                                   name="images[]"
                                   id="images"
                                   class="position-absolute opacity-0 w-100 h-100 start-0 top-0 host-upload-input"
                                   multiple
                                   accept="image/jpeg,image/png,image/jpg,image/webp,image/avif"
                                   required>
                            <div class="host-upload-icon rounded-3 d-inline-flex align-items-center justify-content-center mb-2">
                                <i class="bi bi-cloud-upload"></i>
                            </div>
                            <div class="host-upload-title fw-bold mb-1">
                                Click or drag photos to upload
                            </div>
                            <p class="host-upload-hint mb-0">
                                JPG, PNG, or WEBP up to 5 MB each (max 10 images)
                            </p>
                        </div>

                        <div id="image-preview-container" class="d-flex flex-wrap gap-2"></div>
                    </div>

                    <!-- Pricing & Fee Breakdown -->
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="price_per_night" class="form-label host-field-label fw-bold mb-1">
                                Base Price per Night
                            </label>
                            <div class="input-group">
                                <span class="input-group-text host-input-addon rounded-start-3 fw-semibold">&#8369;</span>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="price_per_night"
                                       id="price_per_night"
                                       class="form-control host-input rounded-end-3 @error('price_per_night') is-invalid @enderror"
                                       value="{{ old('price_per_night') }}"
                                       placeholder="0.00"
                                       required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label for="cleaningFeeInput" class="form-label host-field-label fw-bold mb-1">
                                    Cleaning Fee
                                </label>
                                <input id="cleaningFeeInput"
                                       type="number"
                                       step="0.01"
                                       min="0"
                                       name="cleaning_fee"
                                       class="form-control host-input rounded-3"
                                       value="{{ old('cleaning_fee', 0) }}"
                                       placeholder="0.00">
                            </div>

                            <div class="col-6">
                                <label for="serviceFeeInput" class="form-label host-field-label fw-bold mb-1">
                                    Service Fee
                                </label>
                                <input id="serviceFeeInput"
                                       type="number"
                                       step="0.01"
                                       min="0"
                                       name="service_fee"
                                       class="form-control host-input rounded-3"
                                       value="{{ old('service_fee', 0) }}"
                                       placeholder="0.00">
                            </div>
                        </div>

                        <div class="host-payout-estimate-box rounded-3 border border-light p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2 host-estimate-row">
                                <span>Platform Fee (3%)</span>
                                <span class="host-estimate-fee fw-semibold " id="fee-amount">
                                    - &#8369;0.00
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light host-estimate-total">
                                <span class="fw-bold">Your Payout Estimate</span>
                                <span class="host-estimate-net fw-bold " id="net-earnings">
                                    &#8369;0.00
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
    <script src="{{ asset('script/host/property/CreateProperty.js') }}"></script>
@endsection