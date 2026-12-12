@extends('layouts.guest')
@section('title', 'Upgrade to Host')
@section('content')
@include('components.sweetAlert')

<div class="host-upgrade-page py-5">
    <div class="container host-upgrade-container px-3 px-lg-5">

        <div class="mb-4">
            <a href="{{ route('guest.landing') }}" class="host-upgrade-back-link text-decoration-none d-inline-flex align-items-center gap-2 fw-medium">
                <i class="bi bi-arrow-left"></i>
                <span>Back to Home</span>
            </a>
        </div>

        <div class="text-center mb-4">
            <span class="host-upgrade-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-1">
                Host Onboarding
            </span>
            <h1 class="host-upgrade-heading fw-bold text-brand-ink mb-2">
                Become a Property Owner
            </h1>
            <p class="host-upgrade-subtitle text-brand-muted mx-auto mb-0">
                Complete the steps below to verify your account and open your hosting dashboard.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">
                @if(!$hasPendingRequest)

                    <!-- Stepper Progress -->
                    <div class="host-upgrade-stepper position-relative d-flex justify-content-between mx-auto mb-5" data-upgrade-stepper>
                        <div class="host-upgrade-progress-track"></div>

                        <div class="host-upgrade-step-node text-center position-relative" data-step="1">
                            <div class="host-upgrade-step-circle mx-auto mb-2 fw-bold d-flex align-items-center justify-content-center">1</div>
                            <span class="host-upgrade-step-label fw-semibold d-block">Personal Info</span>
                        </div>

                        <div class="host-upgrade-step-node text-center position-relative" data-step="2">
                            <div class="host-upgrade-step-circle mx-auto mb-2 fw-bold d-flex align-items-center justify-content-center">2</div>
                            <span class="host-upgrade-step-label fw-semibold d-block">Identity Check</span>
                        </div>

                        <div class="host-upgrade-step-node text-center position-relative" data-step="3">
                            <div class="host-upgrade-step-circle mx-auto mb-2 fw-bold d-flex align-items-center justify-content-center">3</div>
                            <span class="host-upgrade-step-label fw-semibold d-block">Review</span>
                        </div>
                    </div>

                    <!-- Multi-Step Form Card -->
                    <div class="host-upgrade-card rounded-4 bg-white border p-3 p-sm-4 p-md-5">
                        <form id="hostUpgradeForm" action="{{ route('guest.upgrade.submit') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf

                            <!-- Step 1: Personal Information -->
                            <div class="host-upgrade-step" data-step="1">
                                <div class="mb-4">
                                    <h2 class="host-upgrade-step-title fw-bold text-brand-ink mb-1">Personal Information</h2>
                                    <p class="host-upgrade-step-desc text-brand-muted mb-0">Use details that match your valid government ID.</p>
                                </div>

                                <div class="mb-3.5">
                                    <label for="full_name" class="form-label host-upgrade-label fw-semibold text-brand-ink">Full Legal Name</label>
                                    <div class="host-upgrade-field-group d-flex align-items-center rounded-3 border px-3">
                                        <i class="bi bi-person host-upgrade-field-icon me-2"></i>
                                        <input type="text"
                                               class="form-control host-upgrade-input border-0 bg-transparent shadow-none py-2 px-0"
                                               id="full_name"
                                               name="full_name"
                                               value="{{ old('full_name', auth()->user()->name) }}"
                                               required>
                                    </div>
                                    <div class="host-upgrade-client-error text-danger mt-1 d-none" data-field-error="full_name">
                                        <i class="bi bi-exclamation-circle me-1"></i><span>Please enter your full legal name.</span>
                                    </div>
                                    @error('full_name')
                                        <div class="text-danger mt-1 fw-medium host-upgrade-error-msg">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-3.5">
                                    <label for="phone" class="form-label host-upgrade-label fw-semibold text-brand-ink">Phone Number</label>
                                    <div class="host-upgrade-field-group d-flex align-items-center rounded-3 border px-3">
                                        <i class="bi bi-telephone host-upgrade-field-icon me-2"></i>
                                        <input type="text"
                                               class="form-control host-upgrade-input border-0 bg-transparent shadow-none py-2 px-0"
                                               id="phone"
                                               name="phone"
                                               value="{{ old('phone') }}"
                                               placeholder="+63 900 000 0000"
                                               required>
                                    </div>
                                    <div class="host-upgrade-client-error text-danger mt-1 d-none" data-field-error="phone">
                                        <i class="bi bi-exclamation-circle me-1"></i><span>Please enter a valid contact number.</span>
                                    </div>
                                    @error('phone')
                                        <div class="text-danger mt-1 fw-medium host-upgrade-error-msg">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="row g-3 mb-3.5">
                                    <div class="col-md-6">
                                        <label for="birthday" class="form-label host-upgrade-label fw-semibold text-brand-ink">Date of Birth</label>
                                        <div class="host-upgrade-field-group d-flex align-items-center rounded-3 border px-3">
                                            <input type="date"
                                                   class="form-control host-upgrade-input border-0 bg-transparent shadow-none py-2 px-0"
                                                   id="birthday"
                                                   name="birthday"
                                                   value="{{ old('birthday') }}"
                                                   required>
                                        </div>
                                        <small class="host-upgrade-hint text-brand-muted d-block mt-1">Must be 18 years or older.</small>
                                        <div class="host-upgrade-client-error text-danger mt-1 d-none" data-field-error="birthday">
                                            <i class="bi bi-exclamation-circle me-1"></i><span>You must be at least 18 years old to host.</span>
                                        </div>
                                        @error('birthday')
                                            <div class="text-danger mt-1 fw-medium host-upgrade-error-msg">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="nationality" class="form-label host-upgrade-label fw-semibold text-brand-ink">
                                            Nationality <span class="text-brand-muted fw-normal">(optional)</span>
                                        </label>
                                        <div class="host-upgrade-field-group d-flex align-items-center rounded-3 border px-3">
                                            <i class="bi bi-globe host-upgrade-field-icon me-2"></i>
                                            <input type="text"
                                                   class="form-control host-upgrade-input border-0 bg-transparent shadow-none py-2 px-0"
                                                   id="nationality"
                                                   name="nationality"
                                                   value="{{ old('nationality') }}"
                                                   placeholder="e.g. Filipino">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="full_address" class="form-label host-upgrade-label fw-semibold text-brand-ink">Full Residential Address</label>
                                    <div class="host-upgrade-field-group rounded-3 border px-3 py-1">
                                        <textarea class="form-control host-upgrade-input border-0 bg-transparent shadow-none py-2 px-0"
                                                  id="full_address"
                                                  name="full_address"
                                                  rows="2"
                                                  placeholder="Street name, City, Province, ZIP code..."
                                                  required>{{ old('full_address') }}</textarea>
                                    </div>
                                    <div class="host-upgrade-client-error text-danger mt-1 d-none" data-field-error="full_address">
                                        <i class="bi bi-exclamation-circle me-1"></i><span>Please provide your residential address.</span>
                                    </div>
                                    @error('full_address')
                                        <div class="text-danger mt-1 fw-medium host-upgrade-error-msg">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-end pt-3 border-top host-upgrade-footer-bar">
                                    <button type="button" class="btn btn-brand-primary px-4 py-2 fw-semibold rounded-pill d-inline-flex align-items-center gap-2 host-next-btn">
                                        <span>Continue</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 2: Identity Verification -->
                            <div class="host-upgrade-step d-none" data-step="2">
                                <div class="mb-4">
                                    <h2 class="host-upgrade-step-title fw-bold text-brand-ink mb-1">Identity Verification</h2>
                                    <p class="host-upgrade-step-desc text-brand-muted mb-0">Upload a clear copy of a valid government-issued ID.</p>
                                </div>

                                <div class="mb-3.5">
                                    <label for="id_type" class="form-label host-upgrade-label fw-semibold text-brand-ink">Issuing Government Document Type</label>
                                    <div class="host-upgrade-field-group d-flex align-items-center rounded-3 border px-3">
                                        <i class="bi bi-card-heading host-upgrade-field-icon me-2"></i>
                                        <select class="form-select host-upgrade-input border-0 bg-transparent shadow-none py-2 px-0"
                                                id="id_type"
                                                name="id_type"
                                                required>
                                            <option value="" disabled {{ old('id_type') ? '' : 'selected' }}>Choose document type</option>
                                            <option value="national_id" {{ old('id_type') === 'national_id' ? 'selected' : '' }}>Philippine National ID</option>
                                            <option value="passport" {{ old('id_type') === 'passport' ? 'selected' : '' }}>Passport</option>
                                            <option value="driver_license" {{ old('id_type') === 'driver_license' ? 'selected' : '' }}>Driver’s License</option>
                                            <option value="umid" {{ old('id_type') === 'umid' ? 'selected' : '' }}>UMID</option>
                                        </select>
                                    </div>
                                    <div class="host-upgrade-client-error text-danger mt-1 d-none" data-field-error="id_type">
                                        <i class="bi bi-exclamation-circle me-1"></i><span>Please select an ID document type.</span>
                                    </div>
                                </div>

                                <div class="mb-3.5">
                                    <label for="id_number" class="form-label host-upgrade-label fw-semibold text-brand-ink">Unique ID Reference Number</label>
                                    <div class="host-upgrade-field-group d-flex align-items-center rounded-3 border px-3">
                                        <i class="bi bi-hash host-upgrade-field-icon me-2"></i>
                                        <input type="text"
                                               class="form-control host-upgrade-input border-0 bg-transparent shadow-none py-2 px-0"
                                               id="id_number"
                                               name="id_number"
                                               value="{{ old('id_number') }}"
                                               placeholder="Enter ID reference number"
                                               required>
                                    </div>
                                    <div class="host-upgrade-client-error text-danger mt-1 d-none" data-field-error="id_number">
                                        <i class="bi bi-exclamation-circle me-1"></i><span>Please enter your ID reference number.</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="id_document" class="form-label host-upgrade-label fw-semibold text-brand-ink">ID File Attachment</label>
                                    <div class="host-upgrade-field-group d-flex align-items-center rounded-3 border px-3">
                                        <input type="file"
                                               class="form-control host-upgrade-input border-0 bg-transparent shadow-none py-2 px-0"
                                               id="id_document"
                                               name="id_document"
                                               accept=".jpg,.jpeg,.png,.pdf"
                                               required>
                                    </div>
                                    <small class="host-upgrade-hint text-brand-muted d-block mt-1">Supports JPG, PNG, or PDF up to 5MB.</small>
                                    <div class="host-upgrade-client-error text-danger mt-1 d-none" data-field-error="id_document">
                                        <i class="bi bi-exclamation-circle me-1"></i><span>Please attach your ID document.</span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between pt-3 border-top host-upgrade-footer-bar">
                                    <button type="button" class="btn btn-brand-outline px-4 py-2 fw-semibold rounded-pill host-prev-btn">
                                        Back
                                    </button>
                                    <button type="button" class="btn btn-brand-primary px-4 py-2 fw-semibold rounded-pill d-inline-flex align-items-center gap-2 host-next-btn">
                                        <span>Continue</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 3: Final Confirmation -->
                            <div class="host-upgrade-step d-none" data-step="3">
                                <div class="mb-4">
                                    <h2 class="host-upgrade-step-title fw-bold text-brand-ink mb-1">Final Confirmation</h2>
                                    <p class="host-upgrade-step-desc text-brand-muted mb-0">Add an optional host bio and confirm your agreement before submitting.</p>
                                </div>

                                <div class="mb-3.5">
                                    <label for="host_bio" class="form-label host-upgrade-label fw-semibold text-brand-ink">
                                        Public Host Biography <span class="text-brand-muted fw-normal">(optional)</span>
                                    </label>
                                    <div class="host-upgrade-field-group rounded-3 border px-3 py-1">
                                        <textarea class="form-control host-upgrade-input border-0 bg-transparent shadow-none py-2 px-0"
                                                  id="host_bio"
                                                  name="host_bio"
                                                  rows="3"
                                                  placeholder="Share a short note about your hosting style or properties...">{{ old('host_bio') }}</textarea>
                                    </div>
                                </div>

                                <div class="host-upgrade-terms-box rounded-3 border p-3 mb-4">
                                    <div class="form-check d-flex align-items-start gap-2.5 mb-0">
                                        <input type="checkbox"
                                               class="form-check-input host-upgrade-checkbox mt-1 flex-shrink-0"
                                               id="agreement"
                                               name="agreement"
                                               required>
                                        <label class="form-check-label host-upgrade-terms-label" for="agreement">
                                            I confirm that all submitted details match my valid legal records and agree to the
                                            <a href="#" class="text-brand-primary fw-semibold text-decoration-underline">Terms of Marketplace Operations</a>.
                                        </label>
                                    </div>
                                    <div class="host-upgrade-client-error text-danger mt-2 d-none" data-field-error="agreement">
                                        <i class="bi bi-exclamation-circle me-1"></i><span>Please accept the terms to submit your application.</span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between pt-3 border-top host-upgrade-footer-bar">
                                    <button type="button" class="btn btn-brand-outline px-4 py-2 fw-semibold rounded-pill host-prev-btn">
                                        Back
                                    </button>
                                    <button type="submit"
                                            id="hostUpgradeSubmitBtn"
                                            class="btn btn-brand-primary px-4 py-2 fw-semibold rounded-pill d-inline-flex align-items-center gap-2">
                                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="hostUpgradeSpinner"></span>
                                        <span data-submit-label>Submit Application</span>
                                        <i class="bi bi-send"></i>
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div>
                @else

                    <!-- Pending Verification Card -->
                    <div class="host-upgrade-card host-upgrade-status-card rounded-4 bg-white border p-4 p-sm-5 text-center mx-auto">
                        <span class="host-upgrade-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-1">
                            Application Status
                        </span>
                        <h2 class="host-upgrade-heading fw-bold text-brand-ink mb-2">Verification Processing</h2>
                        <p class="host-upgrade-subtitle text-brand-muted mx-auto mb-4">
                            Your host verification details were received. Reviews typically finish within
                            <strong class="text-brand-ink">24 to 48 hours</strong>.
                        </p>

                        <div class="host-upgrade-tracker rounded-4 border bg-brand-surface p-4 mx-auto mb-4">
                            <div class="d-flex justify-content-between position-relative">
                                <div class="host-upgrade-tracker-line"></div>

                                <div class="text-center position-relative flex-fill">
                                    <div class="host-upgrade-tracker-dot is-done mx-auto mb-2 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-check-lg"></i>
                                    </div>
                                    <span class="host-upgrade-tracker-label fw-bold text-brand-ink text-uppercase d-block">Sent</span>
                                </div>

                                <div class="text-center position-relative flex-fill">
                                    <div class="host-upgrade-tracker-dot is-review mx-auto mb-2 d-flex align-items-center justify-content-center">
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    </div>
                                    <span class="host-upgrade-tracker-label fw-bold text-brand-primary text-uppercase d-block">In Review</span>
                                </div>

                                <div class="text-center position-relative flex-fill opacity-50">
                                    <div class="host-upgrade-tracker-dot is-pending mx-auto mb-2 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-check2-all"></i>
                                    </div>
                                    <span class="host-upgrade-tracker-label fw-bold text-brand-muted text-uppercase d-block">Active</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('guest.landing') }}" class="btn btn-brand-primary px-4 py-2 fw-semibold rounded-pill">
                            Return to Home
                        </a>
                    </div>

                @endif
            </div>
        </div>

    </div>
</div>
<script src="{{ asset('script/guest/host-upgrade.js') }}"></script>
@endsection