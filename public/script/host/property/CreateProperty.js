document.addEventListener("DOMContentLoaded", function () {
    const propertyForm = document.getElementById("propertyForm");
    const steps = document.querySelectorAll(".wizard-step");
    const indicators = document.querySelectorAll(".step-indicator");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    const submitBtn = document.getElementById("submitBtn");

    let currentStep = 0;

    let amenitiesCatalog = {};
    if (propertyForm) {
        const rawAmenities = propertyForm.getAttribute("data-amenities");
        if (rawAmenities) {
            try {
                amenitiesCatalog = JSON.parse(rawAmenities) || {};
            } catch (err) {
                amenitiesCatalog = {};
            }
        }
    }

    function validateStepForm() {
        if (!steps[currentStep]) {
            return true;
        }
        const activeInputs = steps[currentStep].querySelectorAll("[required]");
        let valid = true;

        activeInputs.forEach(function (input) {
            if (!input.checkValidity()) {
                input.classList.add("is-invalid");
                valid = false;
            } else {
                input.classList.remove("is-invalid");
            }
        });

        return valid;
    }

    function updateWizardUI() {
        steps.forEach(function (stepEl, idx) {
            stepEl.classList.toggle("d-none", idx !== currentStep);
        });

        indicators.forEach(function (indEl, idx) {
            indEl.classList.toggle("active-step", idx === currentStep);
            indEl.classList.toggle("completed-step", idx < currentStep);
        });

        if (prevBtn) {
            prevBtn.classList.toggle("d-none", currentStep === 0);
        }

        const isLastStep = currentStep === steps.length - 1;
        if (nextBtn) {
            nextBtn.classList.toggle("d-none", isLastStep);
        }
        if (submitBtn) {
            submitBtn.classList.toggle("d-none", !isLastStep);
        }
    }

    function changeStep(delta) {
        if (delta > 0 && !validateStepForm()) {
            return;
        }

        const nextIndex = currentStep + delta;
        if (nextIndex < 0 || nextIndex >= steps.length) {
            return;
        }

        currentStep = nextIndex;
        updateWizardUI();
    }

    if (prevBtn) {
        prevBtn.addEventListener("click", function () {
            changeStep(-1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener("click", function () {
            changeStep(1);
        });
    }

    // Live Payout Calculator
    const priceInput = document.getElementById("price_per_night");
    const feeDisplay = document.getElementById("fee-amount");
    const netDisplay = document.getElementById("net-earnings");

    function updatePayoutEstimate() {
        if (!priceInput || !feeDisplay || !netDisplay) {
            return;
        }
        const val = parseFloat(priceInput.value) || 0;
        const fee = val * 0.03;
        const net = Math.max(0, val - fee);

        feeDisplay.textContent = "- \u20B1" + fee.toLocaleString("en-PH", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        netDisplay.textContent = "\u20B1" + net.toLocaleString("en-PH", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    if (priceInput) {
        priceInput.addEventListener("input", updatePayoutEstimate);
        updatePayoutEstimate();
    }

    // Amenities Pill Selector
    const typeSelect = document.getElementById("type");
    const amenitiesContainer = document.getElementById("amenities-container");
    const amenitiesInput = document.getElementById("amenities-input");

    function syncAmenitiesInput() {
        if (!amenitiesContainer || !amenitiesInput) {
            return;
        }
        const selected = Array.from(amenitiesContainer.querySelectorAll(".btn-amenity.is-selected"))
            .map(function (btn) {
                return btn.textContent.trim();
            });
        amenitiesInput.value = selected.join(",");
    }

    function renderAmenities(selectedType) {
        if (!amenitiesContainer) {
            return;
        }
        amenitiesContainer.innerHTML = "";

        const items = amenitiesCatalog[selectedType];
        if (!Array.isArray(items) || items.length === 0) {
            const emptyMsg = document.createElement("div");
            emptyMsg.className = "host-amenities-empty fst-italic";
            emptyMsg.textContent = "Please select a Property Type in Step 2 to view available amenities.";
            amenitiesContainer.appendChild(emptyMsg);
            return;
        }

        const preselected = amenitiesInput && amenitiesInput.value
            ? amenitiesInput.value.split(",").map(function (s) { return s.trim(); })
            : [];

        items.forEach(function (amenity) {
            const button = document.createElement("button");
            button.type = "button";
            button.className = "btn btn-sm rounded-pill btn-amenity";
            button.textContent = amenity;

            if (preselected.includes(amenity)) {
                button.classList.add("is-selected");
            }

            button.addEventListener("click", function () {
                this.classList.toggle("is-selected");
                syncAmenitiesInput();
            });

            amenitiesContainer.appendChild(button);
        });
    }

    if (typeSelect) {
        typeSelect.addEventListener("change", function () {
            if (amenitiesInput) {
                amenitiesInput.value = "";
            }
            renderAmenities(this.value);
        });

        if (typeSelect.value) {
            renderAmenities(typeSelect.value);
        }
    }

    // Photo Gallery Preview
    const imageInput = document.getElementById("images");
    const previewContainer = document.getElementById("image-preview-container");

    if (imageInput && previewContainer) {
        imageInput.addEventListener("change", function (event) {
            previewContainer.innerHTML = "";
            const files = Array.from(event.target.files || []).slice(0, 10);

            files.forEach(function (file) {
                const reader = new FileReader();
                reader.onload = function (loadEvent) {
                    const src = loadEvent.target && loadEvent.target.result ? String(loadEvent.target.result) : "";
                    if (!src) {
                        return;
                    }
                    const img = document.createElement("img");
                    img.src = src;
                    img.alt = file.name;
                    img.className = "preview-img shadow-sm";
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    }

    // Submit Guard
    if (propertyForm && submitBtn) {
        propertyForm.addEventListener("submit", function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Publishing...';
        });
    }

    updateWizardUI();
});