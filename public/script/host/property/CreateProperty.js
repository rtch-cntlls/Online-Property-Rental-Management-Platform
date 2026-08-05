document.addEventListener('DOMContentLoaded', function () {
    let currentStep = 0;
    const steps = document.querySelectorAll('.wizard-step');
    const indicators = document.querySelectorAll('.step-indicator');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');

    window.changeStep = function(n) {
        if (n === 1 && !validateStepForm()) return false;

        steps[currentStep].classList.add('browse-hidden', 'd-none');
        indicators[currentStep].classList.remove('active-step');
        if (n === 1) indicators[currentStep].classList.add('completed-step');

        currentStep += n;
        steps[currentStep].classList.remove('d-none');
        indicators[currentStep].classList.add('active-step');
        indicators[currentStep].classList.remove('completed-step');

        prevBtn.classList.toggle('d-none', currentStep === 0);
        
        if (currentStep === (steps.length - 1)) {
            nextBtn.classList.add('d-none');
            submitBtn.classList.remove('d-none');
        } else {
            nextBtn.classList.remove('d-none');
            submitBtn.classList.add('d-none');
        }
    }

    function validateStepForm() {
        const activeInputs = steps[currentStep].querySelectorAll('[required]');
        let valid = true;
        activeInputs.forEach(input => {
            if (!input.checkValidity()) {
                input.classList.add('is-invalid');
                valid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });
        return valid;
    }

    const typeSelect = document.getElementById('type');
    const amenitiesContainer = document.getElementById('amenities-container');
    const amenitiesInput = document.getElementById('amenities-input');
    const priceInput = document.getElementById('price_per_night');
    const feeDisplay = document.getElementById('fee-amount');
    const netDisplay = document.getElementById('net-earnings');

    if (priceInput) {
        priceInput.addEventListener('input', function() {
            const val = parseFloat(this.value) || 0;
            const fee = val * 0.03;
            const net = val - fee;
            feeDisplay.textContent = `- ₱${fee.toLocaleString(undefined, {minimumFractionDigits: 2})}`;
            netDisplay.textContent = `₱${net.toLocaleString(undefined, {minimumFractionDigits: 2})}`;
        });
    }

    const propertyForm = document.getElementById('propertyForm');
    if (propertyForm) {
        propertyForm.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Publishing...';
        });
    }

    function renderAmenities(selectedType) {
        amenitiesContainer.innerHTML = '';
        if (!window.amenitiesData || !window.amenitiesData[selectedType]) {
            amenitiesContainer.innerHTML = '<div class="text-muted small py-2 italic">Please select a Property Type first.</div>';
            return;
        }

        window.amenitiesData[selectedType].forEach(amenity => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-outline-secondary btn-sm rounded-pill px-2.5 py-1 btn-amenity mb-1.5 me-1';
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

            if (amenitiesInput.value && amenitiesInput.value.split(',').includes(amenity)) {
                button.classList.replace('btn-outline-secondary', 'btn-primary');
            }

            amenitiesContainer.appendChild(button);
        });
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', function() { renderAmenities(this.value); });
        if (typeSelect.value) renderAmenities(typeSelect.value);
    }

    const imageInput = document.getElementById('images');
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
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
    }
});