@extends('layouts.guestShow')
@section('title', 'Upgrade to Host')
@section('content')
@include('components.sweetAlert')

<div class="main-page-bg py-5" style="
    background: linear-gradient(rgba(248, 250, 252, 0.88), rgba(248, 250, 252, 0.88)), 
                url('https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=80') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
">

    <div class="container" style="max-width: 800px;">

        <div class="mb-4">
            <a href="{{ route('guest.landing') }}" class="text-decoration-none text-secondary d-inline-flex align-items-center back-link fw-medium small">
                <i class="fas fa-arrow-left me-2 text-muted"></i>
                <span>Back to Home</span>
            </a>    
        </div>

        <div class="text-center mb-3">
            <h4 class="fw-bold text-dark mb-2" style="letter-spacing: -0.5px;">Become a Property Owner</h4>
            <p class="text-muted mx-auto" style="max-width: 520px; font-size: 13px;">
                Complete the secure, automated steps below to upgrade your account and open your hosting dashboard.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">
                @if(!$hasPendingRequest)

                    <div class="position-relative d-flex justify-content-between mx-auto mb-5 px-md-4 stepper-container" style="max-width: 600px;">
                        <div class="step-progress-line"></div>
                        
                        <div class="text-center step-indicator position-relative z-1" data-step="1">
                            <div class="step-circle mx-auto mb-2 fw-bold d-flex align-items-center justify-content-center">1</div>
                            <span class="step-text small text-muted fw-medium d-block">Personal Info</span>
                        </div>
                        <div class="text-center step-indicator position-relative z-1" data-step="2">
                            <div class="step-circle mx-auto mb-2 fw-bold d-flex align-items-center justify-content-center">2</div>
                            <span class="step-text small text-muted fw-medium d-block">Identity Check</span>
                        </div>
                        <div class="text-center step-indicator position-relative z-1" data-step="3">
                            <div class="step-circle mx-auto mb-2 fw-bold d-flex align-items-center justify-content-center">3</div>
                            <span class="step-text small text-muted fw-medium d-block">Review</span>
                        </div>
                    </div>


                    <div class="card shadow-sm border-0 border-top-ui p-2 p-md-4">
                        <div class="card-body p-3 p-md-4">
                            <form class="upgrade" action="{{ route('guest.upgrade.submit') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="upgrade-step animated-step" data-step="1">
                                    <h4 class="fw-bold text-dark mb-1" style="font-size: 1.2rem;">Personal Information</h4>
                                    <p class="text-muted small mb-4">Please register using details identical to your state legal documents.</p>
                                    
                                    <div class="mb-4">
                                        <label for="full_name" class="form-label text-uppercase fw-bold text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">Full Legal Name</label>
                                        <div class="input-group custom-input rounded-3 border px-2">
                                            <span class="input-group-text bg-transparent border-0 text-muted pe-1"><i class="fas fa-user style-icon"></i></span>
                                            <input type="text" class="form-control bg-transparent border-0 py-2.5 shadow-none text-dark fw-medium" id="full_name" name="full_name" value="{{ old('full_name', auth()->user()->name) }}" required style="font-size: 0.9rem;">
                                        </div>
                                        @error('full_name')<span class="invalid-feedback d-block mt-1">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="mb-4">
                                        <label for="phone" class="form-label text-uppercase fw-bold text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">Phone Number</label>
                                        <div class="input-group custom-input rounded-3 border px-2">
                                            <span class="input-group-text bg-transparent border-0 text-muted pe-1"><i class="fas fa-phone style-icon"></i></span>
                                            <input type="text" class="form-control bg-transparent border-0 py-2.5 shadow-none text-dark fw-medium" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="+63 900 000 0000" style="font-size: 0.9rem;">
                                        </div>
                                        @error('phone')<span class="invalid-feedback d-block mt-1">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label for="birthday" class="form-label text-uppercase fw-bold text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">Date of Birth</label>
                                            <div class="input-group custom-input rounded-3 border px-2">
                                                <input type="date" class="form-control bg-transparent border-0 py-2.5 shadow-none text-dark fw-medium" id="birthday" name="birthday" value="{{ old('birthday') }}" required style="font-size: 0.9rem;">
                                            </div>
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Must be 18 years or older.</small>
                                            @error('birthday')<span class="invalid-feedback d-block mt-1">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <label for="nationality" class="form-label text-uppercase fw-bold text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">Nationality <span class="text-lowercase text-muted">(optional)</span></label>
                                            <div class="input-group custom-input rounded-3 border px-2">
                                                <span class="input-group-text bg-transparent border-0 text-muted pe-1"><i class="fas fa-globe style-icon"></i></span>
                                                <input type="text" class="form-control bg-transparent border-0 py-2.5 shadow-none text-dark fw-medium" id="nationality" name="nationality" value="{{ old('nationality') }}" placeholder="e.g. Filipino" style="font-size: 0.9rem;">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="full_address" class="form-label text-uppercase fw-bold text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">Full Residential Address</label>
                                        <div class="input-group custom-input rounded-3 border px-2">
                                            <textarea class="form-control bg-transparent border-0 py-2 shadow-none text-dark fw-medium" id="full_address" name="full_address" rows="2" required placeholder="Street name, City, Province, ZIP code..." style="font-size: 0.9rem;">{{ old('full_address') }}</textarea>
                                        </div>
                                        @error('full_address')<span class="invalid-feedback d-block mt-1">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="d-flex justify-content-end pt-2 border-top mt-4">
                                        <button type="button" class="btn btn-orange fw-semibold px-4 py-2.5 btn-next-step d-flex align-items-center gap-2 style-btn">
                                            <span>Continue</span>
                                            <i class="fas fa-chevron-right small opacity-75"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="upgrade-step animated-step d-none" data-step="2">
                                    <h4 class="fw-bold text-dark mb-1" style="font-size: 1.2rem;">Identity Verification</h4>
                                    <p class="text-muted small mb-4">Upload clean scans or captures of legal identification criteria.</p>
                                    
                                    <div class="mb-4">
                                        <label for="id_type" class="form-label text-uppercase fw-bold text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">Issuing Government Document Type</label>
                                        <div class="input-group custom-input rounded-3 border px-2">
                                            <span class="input-group-text bg-transparent border-0 text-muted pe-1"><i class="fas fa-id-card style-icon"></i></span>
                                            <select class="form-select bg-transparent border-0 py-2.5 shadow-none text-dark fw-medium" id="id_type" name="id_type" required style="font-size: 0.9rem;">
                                                <option value="" disabled selected>Choose documented type</option>
                                                <option value="national_id">Philippine National ID</option>
                                                <option value="passport">Passport</option>
                                                <option value="driver_license">Driver’s License</option>
                                                <option value="umid">UMID</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="id_number" class="form-label text-uppercase fw-bold text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">Unique ID Reference Number</label>
                                        <div class="input-group custom-input rounded-3 border px-2">
                                            <span class="input-group-text bg-transparent border-0 text-muted pe-1"><i class="fas fa-hashtag style-icon"></i></span>
                                            <input type="text" class="form-control bg-transparent border-0 py-2.5 shadow-none text-dark fw-medium" id="id_number" name="id_number" required placeholder="Enter reference string" style="font-size: 0.9rem;">
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="id_document" class="form-label text-uppercase fw-bold text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">File attachment drop</label>
                                        <div class="input-group custom-input rounded-3 border px-2">
                                            <input type="file" class="form-control bg-transparent border-0 py-2.5 shadow-none text-muted" id="id_document" name="id_document" required style="font-size: 0.9rem;">
                                        </div>
                                        <small class="text-muted d-block mt-1.5" style="font-size: 0.75rem;">Supports High-Res JPEGs, PNGs, or PDF formats up to 5MB.</small>
                                    </div>

                                    <div class="d-flex justify-content-between pt-2 border-top mt-4">
                                        <button type="button" class="btn btn-light border text-secondary fw-semibold px-4 py-2.5 btn-prev-step style-btn">
                                            Back
                                        </button>
                                        <button type="button" class="btn btn-orange fw-semibold px-4 py-2.5 btn-next-step d-flex align-items-center gap-2 style-btn">
                                            <span>Continue</span>
                                            <i class="fas fa-chevron-right small opacity-75"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="upgrade-step animated-step d-none" data-step="3">
                                    <h4 class="fw-bold text-dark mb-1" style="font-size: 1.2rem;">Final Confirmation</h4>
                                    <p class="text-muted small mb-4">Add a brief note for profile configuration prior to sending authorization.</p>
                                    
                                    <div class="mb-4">
                                        <label for="host_bio" class="form-label text-uppercase fw-bold text-muted mb-1.5" style="font-size: 0.65rem; letter-spacing: 0.5px;">Public Host Biography <span class="text-lowercase text-muted">(optional)</span></label>
                                        <div class="input-group custom-input rounded-3 border px-2">
                                            <textarea class="form-control bg-transparent border-0 py-2 shadow-none text-dark fw-medium" id="host_bio" name="host_bio" rows="3" placeholder="Tell guests about your background, property styles, or response policies..." style="font-size: 0.9rem;">{{ old('host_bio') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="mb-4 p-3 bg-light rounded-3 border border-dashed">
                                        <div class="form-check d-flex align-items-start gap-3 m-0">
                                            <input type="checkbox" class="form-check-input flex-shrink-0 mt-1 shadow-none" id="agreement" name="agreement" required style="cursor: pointer;">
                                            <label class="form-check-label small text-secondary lh-base" for="agreement" style="cursor: pointer; user-select: none;">
                                                I explicitly guarantee all provided data updates match authenticated true legal status and accept the legal <a href="#" class="text-dark fw-semibold text-decoration-underline">Terms of Marketplace Operations</a>.
                                            </label>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between pt-2 border-top mt-4">
                                        <button type="button" class="btn btn-light border text-secondary fw-semibold px-4 py-2.5 btn-prev-step style-btn">
                                            Back
                                        </button>
                                        <button type="submit" class="btn btn-orange fw-semibold px-4 py-2.5 d-flex align-items-center gap-2 style-btn">
                                            <span>Submit Application</span>
                                            <i class="fas fa-paper-plane small opacity-75"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @else

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mx-auto" style="max-width: 620px;">
                        <div class="card-body p-5 text-center">
                            <div class="mb-4 position-relative d-inline-block">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle border shadow-sm" 
                                     style="width: 88px; height: 88px; background: #f8fafc; color: #df512e;">
                                    <i class="fas fa-shield-alt fa-2x opacity-85"></i>
                                </div>
                            </div>
                            <h5 class="fw-bold text-dark mb-2" style="letter-spacing: -0.5px;">Verification Processing</h5>
                            <p class="text-muted mx-auto mb-4" style="max-width: 440px; font-size: 0.92rem; line-height: 1.6;">
                                Your profile documents were recorded successfully. Verification protocols routinely complete within <strong class="text-dark">24 to 48 hours</strong>.
                            </p>
                            
                            <div class="mx-auto bg-light rounded-4 p-4 border mb-4" style="max-width: 460px;">
                                <div class="d-flex justify-content-between position-relative container-progress">
                                    <div class="step-line-status"></div>
                                    <div class="text-center position-relative z-1 flex-fill">
                                        <div class="status-badge bg-success text-white mx-auto mb-1.5"><i class="fas fa-check small"></i></div>
                                        <span class="d-block fw-bold text-dark text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Sent</span>
                                    </div>
                                    <div class="text-center position-relative z-1 flex-fill">
                                        <div class="status-badge bg-primary text-white mx-auto mb-1.5"><i class="fas fa-spinner fa-spin small"></i></div>
                                        <span class="d-block fw-bold text-primary text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">In Review</span>
                                    </div>
                                    <div class="text-center position-relative z-1 flex-fill opacity-45">
                                        <div class="status-badge bg-secondary text-white mx-auto mb-1.5"><i class="fas fa-check-double small"></i></div>
                                        <span class="d-block fw-bold text-dark text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Active</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-2">
                                <a href="{{ route('guest.landing') }}" class="btn btn-orange fw-semibold px-4 py-2.5 rounded-3 style-btn w-100" style="max-width: 280px;">
                                    Return to Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                @endif                     
            </div>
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
            indicator.classList.remove('active', 'completed');
            const circle = indicator.querySelector('.step-circle');
            circle.innerHTML = stepNum; 

            if (stepNum === step) {
                indicator.classList.add('active');
            } else if (stepNum < step) {
                indicator.classList.add('completed');
                circle.innerHTML = '<i class="fas fa-check small"></i>';
            }
        });

        currentStep = step;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function validateStep(step) {
        let valid = true;
        const fields = document.querySelectorAll(`.upgrade-step[data-step="${step}"] [required]`);

        fields.forEach(field => {
            const group = field.closest('.custom-input');
            if (group) group.style.borderColor = '#e2e8f0';
            field.classList.remove('is-invalid');

            if (!field.value || field.value.trim() === "" || (field.type === 'checkbox' && !field.checked)) {
                valid = false;
                field.classList.add('is-invalid');
                if (group) group.style.setProperty('border-color', '#ef4444', 'important');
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
                    const group = birthdayField.closest('.custom-input');
                    if (group) group.style.setProperty('border-color', '#ef4444', 'important');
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