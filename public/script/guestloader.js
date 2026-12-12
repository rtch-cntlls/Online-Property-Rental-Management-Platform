document.addEventListener('DOMContentLoaded', function () {
    function attachFormLoader(formId, btnId, spinnerId, loadingText) {
        const form = document.getElementById(formId);
        const btn = document.getElementById(btnId);
        const spinner = document.getElementById(spinnerId);

        if (!form || !btn) {
            return;
        }

        const labelSpan = btn.querySelector('[data-btn-label]');
        const originalLabel = labelSpan ? labelSpan.textContent : null;

        form.addEventListener('submit', function () {
            if (spinner) {
                spinner.classList.remove('d-none');
            }
            if (labelSpan && loadingText) {
                labelSpan.textContent = loadingText;
            }
            btn.disabled = true;
        });

        // Restore button state if user navigates back via browser bfcache
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                if (spinner) {
                    spinner.classList.add('d-none');
                }
                if (labelSpan && originalLabel !== null) {
                    labelSpan.textContent = originalLabel;
                }
                btn.disabled = false;
            }
        });
    }

    attachFormLoader('loginForm', 'loginBtn', 'loginSpinner', 'Signing in...');
    attachFormLoader('registerForm', 'registerBtn', 'registerSpinner', 'Creating account...');
});