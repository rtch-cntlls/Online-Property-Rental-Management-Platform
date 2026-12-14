document.addEventListener("DOMContentLoaded", function () {
    const fileInput = document.getElementById("profile_image");
    const avatarForm = document.getElementById("avatarForm");
    const previewImg = document.getElementById("avatarPreview");
    const fallbackEl = document.getElementById("avatarInitial");

    if (!fileInput || !avatarForm) {
        return;
    }

    fileInput.addEventListener("change", function () {
        if (!this.files || !this.files[0]) {
            return;
        }

        const file = this.files[0];
        if (previewImg && typeof FileReader !== "undefined") {
            const reader = new FileReader();
            reader.onload = function (event) {
                if (event.target && typeof event.target.result === "string") {
                    previewImg.src = event.target.result;
                    previewImg.classList.remove("d-none");
                    if (fallbackEl) {
                        fallbackEl.classList.add("d-none");
                    }
                }
            };
            reader.readAsDataURL(file);
        }

        avatarForm.submit();
    });
});