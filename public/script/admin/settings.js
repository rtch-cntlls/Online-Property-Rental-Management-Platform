document.addEventListener("DOMContentLoaded", function () {
    const siteNameInput = document.getElementById("site_name");
    const liveSiteNameEl = document.getElementById("liveSiteNamePreview");
    const tabFaviconEl = document.getElementById("tabFaviconPreview");
    const tabFaviconFallbackEl = document.getElementById("tabFaviconFallback");

    if (siteNameInput && liveSiteNameEl) {
        siteNameInput.addEventListener("input", function () {
            const trimmed = this.value.trim();
            liveSiteNameEl.textContent = trimmed !== "" ? trimmed : "Your Site Name";
        });
    }

    const fileInputs = document.querySelectorAll(".settings-file-input");
    fileInputs.forEach(function (input) {
        input.addEventListener("change", function () {
            if (!this.files || !this.files[0]) {
                return;
            }

            const previewId = this.getAttribute("data-preview");
            const placeholderId = this.getAttribute("data-placeholder");
            const updatesTabFavicon = this.getAttribute("data-tab-favicon") === "1";

            const previewEl = previewId ? document.getElementById(previewId) : null;
            const placeholderEl = placeholderId ? document.getElementById(placeholderId) : null;

            if (typeof FileReader === "undefined") {
                return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                if (!event.target || typeof event.target.result !== "string") {
                    return;
                }

                const dataUrl = event.target.result;

                if (previewEl) {
                    previewEl.src = dataUrl;
                    previewEl.classList.remove("d-none");
                }

                if (placeholderEl) {
                    placeholderEl.classList.add("d-none");
                }

                if (updatesTabFavicon && tabFaviconEl) {
                    tabFaviconEl.src = dataUrl;
                    tabFaviconEl.classList.remove("d-none");
                    if (tabFaviconFallbackEl) {
                        tabFaviconFallbackEl.classList.add("d-none");
                    }
                }
            };
            reader.readAsDataURL(this.files[0]);
        });
    });
});