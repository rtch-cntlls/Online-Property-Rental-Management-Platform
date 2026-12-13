document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll(".btn-toggle-status");
    if (!buttons.length || typeof Swal === "undefined") {
        return;
    }

    buttons.forEach(function (button) {
        button.addEventListener("click", function () {
            const propertyId = this.getAttribute("data-id");
            const actionType = this.getAttribute("data-action");
            const propertyTitle = this.getAttribute("data-title") || "this listing";
            const targetForm = document.getElementById("status-form-" + propertyId);
            const hiddenNoteInput = document.getElementById("note-input-" + propertyId);

            if (!targetForm) {
                return;
            }

            const baseConfig = {
                background: "#ffffff",
                color: "#13211b",
                buttonsStyling: false,
                showCancelButton: true,
                cancelButtonText: "Cancel",
                reverseButtons: true,
                customClass: {
                    popup: "props-swal-popup",
                    title: "props-swal-title",
                    htmlContainer: "props-swal-text",
                    actions: "props-swal-actions",
                    cancelButton: "props-swal-cancel",
                    input: "props-swal-textarea"
                }
            };

            if (actionType === "unsuspend") {
                Swal.fire({
                    ...baseConfig,
                    title: "Restore Property Listing",
                    text: `Restore "${propertyTitle}" and make it available for guest bookings again?`,
                    confirmButtonText: "Restore Listing",
                    customClass: {
                        ...baseConfig.customClass,
                        confirmButton: "props-swal-confirm-restore"
                    }
                }).then(function (result) {
                    if (result.isConfirmed) {
                        targetForm.submit();
                    }
                });
            } else {
                Swal.fire({
                    ...baseConfig,
                    title: "Suspend Property Listing",
                    text: `Provide a reason for suspending "${propertyTitle}".`,
                    input: "textarea",
                    inputPlaceholder: "e.g., policy review, safety check, or inaccurate listing details...",
                    confirmButtonText: "Suspend Listing",
                    customClass: {
                        ...baseConfig.customClass,
                        confirmButton: "props-swal-confirm-suspend"
                    },
                    preConfirm: function (inputValue) {
                        if (!inputValue || inputValue.trim() === "") {
                            Swal.showValidationMessage("A suspension note is required.");
                            return false;
                        }
                        return inputValue.trim();
                    }
                }).then(function (result) {
                    if (result.isConfirmed) {
                        if (hiddenNoteInput) {
                            hiddenNoteInput.value = result.value;
                        }
                        targetForm.submit();
                    }
                });
            }
        });
    });
});