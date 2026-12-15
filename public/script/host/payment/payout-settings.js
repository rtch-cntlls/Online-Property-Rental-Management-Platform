document.addEventListener("DOMContentLoaded", function () {
    const formEl = document.getElementById("payoutSettingsForm");
    const gcashBlock = document.getElementById("gcash-field-group");
    const mayaBlock = document.getElementById("maya-field-group");
    const qrInputEl = document.getElementById("payoutQrInput");
    const qrBoxEl = document.getElementById("qrPreviewBox");
    const radioEls = document.querySelectorAll('input[name="payout_method"]');
    const channelCards = document.querySelectorAll(".host-channel-card");

    function applyChannelState(channel) {
        const isMaya = channel === "maya";

        if (gcashBlock) {
            gcashBlock.classList.toggle("d-none", isMaya);
        }
        if (mayaBlock) {
            mayaBlock.classList.toggle("d-none", !isMaya);
        }

        channelCards.forEach(function (card) {
            const radio = card.querySelector('input[name="payout_method"]');
            const selected = radio && radio.value === channel;
            card.classList.toggle("is-selected", selected);
        });
    }

    radioEls.forEach(function (radio) {
        radio.addEventListener("change", function () {
            if (this.checked) {
                applyChannelState(this.value);
            }
        });
    });

    const initialMethod = formEl ? formEl.getAttribute("data-initial-method") : "gcash";
    applyChannelState(initialMethod === "maya" ? "maya" : "gcash");

    if (qrInputEl && qrBoxEl) {
        qrInputEl.addEventListener("change", function () {
            const file = this.files && this.files[0];
            if (!file) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                const src = event.target && event.target.result ? String(event.target.result) : "";
                if (!src) {
                    return;
                }

                let imgEl = document.getElementById("dashboard-qr-preview-element");
                if (!imgEl) {
                    imgEl = document.createElement("img");
                    imgEl.id = "dashboard-qr-preview-element";
                    imgEl.alt = "Selected Merchant QR Code";
                    imgEl.className = "host-qr-img rounded-3";
                    qrBoxEl.innerHTML = "";
                    qrBoxEl.appendChild(imgEl);
                }
                imgEl.src = src;
            };
            reader.readAsDataURL(file);
        });
    }
});