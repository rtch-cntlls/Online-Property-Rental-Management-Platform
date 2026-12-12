document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('hostUpgradeForm');
    if (!form) {
        return;
    }

    let currentStep = 1;
    const totalSteps = 3;
    const stepPanels = form.querySelectorAll('.host-upgrade-step');
    const stepNodes = document.querySelectorAll('.host-upgrade-step-node');
    const submitBtn = document.getElementById('hostUpgradeSubmitBtn');
    const spinner = document.getElementById('hostUpgradeSpinner');
    const submitLabel = submitBtn ? submitBtn.querySelector('[data-submit-label]') : null;
    const originalSubmitText = submitLabel ? submitLabel.textContent : 'Submit Application';

    function setFieldError(field, message) {
        const group = field.closest('.host-upgrade-field-group');
        const errorEl = form.querySelector(`[data-field-error="${field.name}"]`);

        field.classList.add('is-invalid');
        if (group) {
            group.classList.add('has-error');
        }
        if (errorEl) {
            const textNode = errorEl.querySelector('span');
            if (textNode && message) {
                textNode.textContent = message;
            }
            errorEl.classList.remove('d-none');
        }
    }

    function clearFieldError(field) {
        const group = field.closest('.host-upgrade-field-group');
        const errorEl = form.querySelector(`[data-field-error="${field.name}"]`);

        field.classList.remove('is-invalid');
        if (group) {
            group.classList.remove('has-error');
        }
        if (errorEl) {
            errorEl.classList.add('d-none');
        }
    }

    function showStep(step) {
        currentStep = Math.min(Math.max(step, 1), totalSteps);

        stepPanels.forEach(function (panel) {
            panel.classList.toggle('d-none', Number(panel.dataset.step) !== currentStep);
        });

        stepNodes.forEach(function (node) {
            const num = Number(node.dataset.step);
            const circle = node.querySelector('.host-upgrade-step-circle');

            node.classList.remove('is-active', 'is-completed');
            if (circle) {
                circle.textContent = String(num);
            }

            if (num === currentStep) {
                node.classList.add('is-active');
            } else if (num < currentStep) {
                node.classList.add('is-completed');
                if (circle) {
                    circle.innerHTML = '<i class="bi bi-check-lg"></i>';
                }
            }
        });
    }

    function validateStep(step) {
        let isValid = true;
        const activePanel = form.querySelector(`.host-upgrade-step[data-step="${step}"]`);
        if (!activePanel) {
            return true;
        }

        const requiredFields = activePanel.querySelectorAll('[required]');
        requiredFields.forEach(function (field) {
            clearFieldError(field);

            if (field.type === 'checkbox') {
                if (!field.checked) {
                    isValid = false;
                    setFieldError(field);
                }
                return;
            }

            if (field.type === 'file') {
                if (!field.files || field.files.length === 0) {
                    isValid = false;
                    setFieldError(field);
                }
                return;
            }

            if (!field.value || field.value.trim() === '') {
                isValid = false;
                setFieldError(field);
            }
        });

        if (step === 1) {
            const birthdayField = document.getElementById('birthday');
            if (birthdayField && birthdayField.value) {
                const birthDate = new Date(birthdayField.value + 'T00:00:00');
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();

                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }

                if (Number.isNaN(birthDate.getTime()) || age < 18) {
                    isValid = false;
                    setFieldError(birthdayField, 'You must be at least 18 years old to host.');
                }
            }
        }

        if (!isValid) {
            const firstInvalid = activePanel.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.focus({ preventScroll: true });
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        return isValid;
    }

    form.querySelectorAll('.host-next-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (validateStep(currentStep) && currentStep < totalSteps) {
                showStep(currentStep + 1);
            }
        });
    });

    form.querySelectorAll('.host-prev-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (currentStep > 1) {
                showStep(currentStep - 1);
            }
        });
    });

    form.querySelectorAll('input, select, textarea').forEach(function (field) {
        field.addEventListener('input', function () {
            clearFieldError(field);
        });
        field.addEventListener('change', function () {
            clearFieldError(field);
        });
    });

    form.addEventListener('submit', function (e) {
        if (!validateStep(1)) {
            e.preventDefault();
            showStep(1);
            return;
        }
        if (!validateStep(2)) {
            e.preventDefault();
            showStep(2);
            return;
        }
        if (!validateStep(3)) {
            e.preventDefault();
            showStep(3);
            return;
        }

        if (spinner) {
            spinner.classList.remove('d-none');
        }
        if (submitLabel) {
            submitLabel.textContent = 'Submitting...';
        }
        if (submitBtn) {
            submitBtn.disabled = true;
        }
    });

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            if (spinner) {
                spinner.classList.add('d-none');
            }
            if (submitLabel) {
                submitLabel.textContent = originalSubmitText;
            }
            if (submitBtn) {
                submitBtn.disabled = false;
            }
        }
    });

    showStep(currentStep);
});