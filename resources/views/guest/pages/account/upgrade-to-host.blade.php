@extends('layouts.guestShow')
@section('title', 'Upgrade to Host')
@section('content')
@include('components.sweetAlert')

<div class="container my-5">
    <a href="{{ route('guest.landing') }}" class="text-decoration-none text-dark d-flex align-items-center">
        <i class="fas fa-arrow-left fa-lg me-2"></i>
        <span class="small">Back to Home</span>
    </a>    
    <div class="row justify-content-center">
        <h2 class="fw-bold text-center">Become a Property Owner</h2>
        <p class="text-center text-muted mb-4">
            Complete the steps below to upgrade your account and start listing your properties.
        </p>
        <div class="col-lg-7 col-md-9">
            @if(!$hasPendingRequest)
                {{-- Step Indicators --}}
                <div class="d-flex justify-content-between mb-4">
                    <div class="text-center step-indicator" data-step="1">
                        <div class="border px-3 py-2 fw-bold mb-1 step-indicator-number">1</div>
                        <small class="text-muted">Personal Info</small>
                    </div>
                    <div class="text-center step-indicator" data-step="2">
                        <div class="border px-3 py-2 fw-bold mb-1 step-indicator-number">2</div>
                        <small class="text-muted">Identity</small>
                    </div>
                    <div class="text-center step-indicator" data-step="3">
                        <div class="border px-3 py-2 fw-bold mb-1 step-indicator-number">3</div>
                        <small class="text-muted">Review & Submit</small>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body p-3 p-md-5">
                        <form class="upgrade" action="{{ route('guest.upgrade.submit') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            {{-- Step 1: Personal Information --}}
                            <div class="upgrade-step" data-step="1">
                                <h5 class="fw-bold mb-3">Step 1: Personal Information</h5>
                                <div class="mb-3">
                                    <label for="full_name" class="form-label fw-semibold small">Full Name</label>
                                    <input type="text" 
                                           class="form-control @error('full_name') is-invalid @enderror"
                                           id="full_name" 
                                           name="full_name" 
                                           value="{{ old('full_name', auth()->user()->name) }}" 
                                           required>
                                    <small class="text-muted">Use your legal full name as it appears on your ID.</small>
                                    @error('full_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label fw-semibold small">Phone Number</label>
                                    <input type="text" 
                                           class="form-control @error('phone') is-invalid @enderror"
                                           id="phone" 
                                           name="phone" 
                                           value="{{ old('phone') }}" 
                                           required>
                                    @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="birthday" class="form-label fw-semibold small">Birthday</label>
                                        <input type="date" 
                                               class="form-control @error('birthday') is-invalid @enderror"
                                               id="birthday" 
                                               name="birthday" 
                                               value="{{ old('birthday') }}" required>                                 
                                        @error('birthday')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nationality" class="form-label fw-semibold small">Nationality (optional)</label>
                                        <input type="text" 
                                               class="form-control @error('nationality') is-invalid @enderror"
                                               id="nationality" 
                                               name="nationality" 
                                               value="{{ old('nationality') }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="full_address" class="form-label fw-semibold small">Full Address</label>
                                    <textarea class="form-control @error('full_address') is-invalid @enderror" 
                                              id="full_address" 
                                              name="full_address" 
                                              rows="2" 
                                              required>{{ old('full_address') }}</textarea>
                                    @error('full_address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="button" class="btn btn-danger btn-sm fw-semibold btn-next-step">
                                        Next &nbsp; <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Step 2: Identity Verification --}}
                            <div class="upgrade-step d-none" data-step="2">
                                <h5 class="fw-bold mb-3">Step 2: Identity Verification</h5>
                                <div class="mb-3">
                                    <label for="id_type" class="form-label fw-semibold small">ID Type</label>
                                    <select class="form-select @error('id_type') is-invalid @enderror" id="id_type" name="id_type" required>
                                        <option value="" disabled selected>Select an ID type</option>
                                        <option value="national_id">Philippine National ID</option>
                                        <option value="passport">Passport</option>
                                        <option value="driver_license">Driver’s License</option>
                                        <option value="umid">UMID</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="id_number" class="form-label fw-semibold small">ID Number</label>
                                    <input type="text" class="form-control @error('id_number') is-invalid @enderror" id="id_number" name="id_number" required>
                                </div>
                                <div class="mb-3">
                                    <label for="id_document" class="form-label fw-semibold small">Upload Valid ID</label>
                                    <input type="file" class="form-control @error('id_document') is-invalid @enderror" id="id_document" name="id_document" required>
                                </div>
                                <div class="d-flex justify-content-between mt-3">
                                    <button type="button" class="btn btn-outline-secondary btn-sm btn-prev-step">
                                        <i class="fas fa-arrow-left"></i> &nbsp; Back
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm fw-semibold btn-next-step">
                                        Next &nbsp; <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Step 3: Review & Submit --}}
                            <div class="upgrade-step d-none" data-step="3">
                                <h5 class="fw-bold mb-3">Step 3: Review & Submit</h5>
                                <div class="mb-3">
                                    <label for="host_bio" class="form-label fw-semibold small">Host Bio (optional)</label>
                                    <textarea class="form-control @error('host_bio') is-invalid @enderror" id="host_bio" name="host_bio" rows="3">{{ old('host_bio') }}</textarea>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input @error('agreement') is-invalid @enderror" id="agreement" name="agreement" required>
                                    <label class="form-check-label small" for="agreement">
                                        I confirm that the provided information is accurate and I agree to the <a href="#" class="text-decoration-underline">terms & policies</a>.
                                    </label>
                                </div>
                                <div class="d-flex justify-content-between mt-3">
                                    <button type="button" class="btn btn-outline-secondary btn-sm btn-prev-step">
                                        <i class="fas fa-arrow-left"></i> &nbsp; Back
                                    </button>
                                    <button type="submit" class="btn btn-danger btn-sm fw-semibold">
                                        Submit Request
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                {{-- Pending Review UI --}}
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle" 
                                 style="width: 100px; height: 100px; background: #e8f0ff; color: #0d6efd;">
                                <i class="fas fa-file-signature fa-3x"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold text-dark mb-3">Request Under Review</h3>
                        <p class="text-muted mx-auto mb-5" style="max-width: 500px;">
                            We've received your application to become a property owner! Our team is currently verifying your identity. This usually takes <strong>24 to 48 hours</strong>.
                        </p>
                        <div class="row justify-content-center mb-5">
                            <div class="col-md-10">
                                <div class="d-flex justify-content-between position-relative">
                                    <div class="text-center w-100">
                                        <div class="bg-success text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                            <i class="fas fa-check small"></i>
                                        </div>
                                        <span class="small fw-bold text-uppercase">Submitted</span>
                                    </div>
                                    <div class="text-center w-100">
                                        <div class="bg-primary text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                            <i class="fas fa-hourglass-half small"></i>
                                        </div>
                                        <span class="small fw-bold text-uppercase text-primary">Reviewing</span>
                                    </div>
                                    <div class="text-center w-100 opacity-50">
                                        <div class="bg-light text-muted rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                            <i class="fas fa-flag-checkered small"></i>
                                        </div>
                                        <span class="small fw-bold text-uppercase">Verified</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="my-4 opacity-25">
                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                            <a href="{{ route('guest.landing') }}" class="btn btn-dark btn-lg px-5 rounded-pill fw-bold">
                                Return to Home
                            </a>
                        </div>
                    </div>
                </div>
            @endif                        
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentStep = 1;
    const totalSteps = 3;
    const stepElements = document.querySelectorAll('.upgrade-step');
    const stepIndicators = document.querySelectorAll('.step-indicator');

    function showStep(step) {
        stepElements.forEach(el => {
            el.classList.toggle('d-none', parseInt(el.dataset.step) !== step);
        });

        stepIndicators.forEach(indicator => {
            const stepNum = parseInt(indicator.dataset.step);
            indicator.classList.remove('text-primary', 'fw-bold');
            const circle = indicator.querySelector('.step-indicator-number');
            circle.classList.remove('bg-danger', 'text-white');

            if (stepNum === step) {
                indicator.classList.add('text-primary', 'fw-bold');
                circle.classList.add('bg-danger', 'text-white');
            }
        });

        currentStep = step;
    }

    function validateStep(step) {
        let valid = true;
        const fields = document.querySelectorAll(`.upgrade-step[data-step="${step}"] [required]`);

        fields.forEach(field => {
            field.classList.remove('is-invalid');
            if (!field.value || field.value.trim() === "") {
                valid = false;
                field.classList.add('is-invalid');
            }
        });
        
        if (step === 1) {
            const birthdayField = document.getElementById('birthday');
            if (birthdayField.value) {
                const birthDate = new Date(birthdayField.value);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;

                if (age < 18) {
                    valid = false;
                    birthdayField.classList.add('is-invalid');
                }
            }
        }

        if (!valid) {
            const firstInvalid = document.querySelector('.is-invalid');
            if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        return valid;
    }

    document.querySelectorAll('.btn-next-step').forEach(btn => {
        btn.addEventListener('click', function () {
            if (validateStep(currentStep)) {
                if (currentStep < totalSteps) showStep(currentStep + 1);
            }
        });
    });

    document.querySelectorAll('.btn-prev-step').forEach(btn => {
        btn.addEventListener('click', function () {
            if (currentStep > 1) showStep(currentStep - 1);
        });
    });

    showStep(currentStep);
});
</script>
@endsection