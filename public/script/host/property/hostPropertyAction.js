document.addEventListener("DOMContentLoaded", function () {
    function escapeHtml(value) {
        return String(value || "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");
    }

    document.querySelectorAll(".delete-property-btn").forEach(function (button) {
        button.addEventListener("click", function (event) {
            event.preventDefault();

            const propertyId = this.getAttribute("data-id");
            const propertyTitle = this.getAttribute("data-title") || "this property";
            const safeTitle = escapeHtml(propertyTitle);
            const formEl = document.getElementById("delete-form-" + propertyId);

            if (!formEl) {
                return;
            }

            if (typeof Swal === "undefined") {
                if (window.confirm('Delete "' + propertyTitle + '" permanently?')) {
                    formEl.submit();
                }
                return;
            }

            Swal.fire({
                background: "#ffffff",
                color: "#13211b",
                title: "Delete Property",
                html:
                    '<div class="text-start" style="font-size: 0.8rem; color: #52635b; line-height: 1.5;">' +
                    'You are about to permanently delete <strong style="color: #13211b;">"' +
                    safeTitle +
                    '"</strong>. This action cannot be undone and removes all associated property images and listing records.' +
                    "</div>",
                customClass: {
                    popup: "rounded-4 border border-light shadow-sm p-4",
                    title: "fw-bold text-start p-0 m-0 fs-6",
                    htmlContainer: "text-start m-0 mt-2 p-0",
                    actions: "w-100 justify-content-end gap-2 m-0 mt-4 p-0",
                    confirmButton: "btn btn-danger btn-sm order-2 px-3 py-2 fw-semibold m-0",
                    cancelButton: "btn btn-light btn-sm order-1 px-3 py-2 fw-semibold border text-secondary m-0"
                },
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Delete Permanently",
                cancelButtonText: "Cancel",
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    formEl.submit();
                }
            });
        });
    });
});