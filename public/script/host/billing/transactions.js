document.addEventListener("DOMContentLoaded", function () {
    const filterForm = document.getElementById("filterForm");
    if (filterForm) {
        const optionButtons = filterForm.querySelectorAll("[data-filter-target][data-filter-value]");
        optionButtons.forEach(function (btn) {
            btn.addEventListener("click", function () {
                const targetId = btn.getAttribute("data-filter-target");
                const toggleId = btn.getAttribute("data-filter-toggle");
                const value = btn.getAttribute("data-filter-value") ?? "";

                const targetInput = targetId ? document.getElementById(targetId) : null;
                if (targetInput) {
                    targetInput.value = value;
                }

                const toggleEl = toggleId ? document.getElementById(toggleId) : null;
                if (toggleEl && toggleEl.type === "checkbox") {
                    toggleEl.checked = false;
                }

                if (typeof filterForm.requestSubmit === "function") {
                    filterForm.requestSubmit();
                } else {
                    filterForm.submit();
                }
            });
        });
    }

    const actionForms = document.querySelectorAll(".confirm-action-form");
    actionForms.forEach(function (form) {
        const triggerBtn = form.querySelector('button[type="button"]');
        if (!triggerBtn) {
            return;
        }

        triggerBtn.addEventListener("click", function (event) {
            event.preventDefault();

            if (form.dataset.submitting === "true") {
                return;
            }

            const actionType = form.getAttribute("data-type");
            const isCash = actionType === "cash";

            const title = isCash ? "Collect Cash Payment?" : "Cancel Booking Reference?";
            const text = isCash
                ? "Confirm that cash payment has been collected manually from the guest."
                : "Are you sure you want to log this booking as a cancellation or no-show?";
            const confirmButtonText = isCash ? "Confirm Payment" : "Cancel Booking";
            const confirmButtonClass = isCash
                ? "btn btn-sm order-2 px-3 py-2 fw-semibold m-0 text-white swal-btn-cash"
                : "btn btn-danger btn-sm order-2 px-3 py-2 fw-semibold m-0";

            function submitOnce() {
                form.dataset.submitting = "true";
                triggerBtn.disabled = true;
                form.submit();
            }

            if (typeof Swal === "undefined") {
                if (window.confirm(title + "\n\n" + text)) {
                    submitOnce();
                }
                return;
            }

            Swal.fire({
                background: "#ffffff",
                color: "#13211b",
                title: title,
                text: text,
                icon: "question",
                iconColor: isCash ? "#1d6446" : "#b91c1c",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: confirmButtonText,
                cancelButtonText: "Dismiss",
                reverseButtons: true,
                customClass: {
                    popup: "rounded-4 border border-light shadow-sm p-4",
                    title: "fw-bold text-start p-0 m-0 fs-6 text-dark",
                    htmlContainer: "text-start text-secondary m-0 mt-2 p-0",
                    actions: "w-100 justify-content-end gap-2 m-0 mt-4 p-0",
                    confirmButton: confirmButtonClass,
                    cancelButton: "btn btn-light btn-sm order-1 px-3 py-2 fw-semibold border text-secondary m-0"
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    submitOnce();
                }
            });
        });
    });
});