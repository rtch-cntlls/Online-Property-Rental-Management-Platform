document.addEventListener("DOMContentLoaded", function () {
    const formEl = document.getElementById("reserveBookingForm");
    const rangeInput = document.getElementById("booking_range");

    if (!formEl || !rangeInput || typeof flatpickr === "undefined") {
        return;
    }

    const nightlyRate = parseFloat(formEl.getAttribute("data-nightly-rate") || "0") || 0;
    const fixedFees = parseFloat(formEl.getAttribute("data-fixed-fees") || "0") || 0;
    const minNights = Math.max(1, parseInt(formEl.getAttribute("data-min-nights") || "1", 10) || 1);

    const displayNightsEl = document.getElementById("display-nights");
    const calcNightsEl = document.getElementById("calc-nights");
    const subtotalEl = document.getElementById("subtotal-display");
    const totalEl = document.getElementById("total-display");

    let bookedDates = [];
    const rawDates = formEl.getAttribute("data-booked-dates");
    if (rawDates) {
        try {
            bookedDates = JSON.parse(rawDates) || [];
        } catch (err) {
            bookedDates = [];
        }
    }

    const disableRanges = Array.isArray(bookedDates)
        ? bookedDates
            .filter(function (range) {
                return range && range.start && range.end;
            })
            .map(function (range) {
                return {
                    from: range.start,
                    to: range.end
                };
            })
        : [];

    function formatPeso(amount) {
        return "\u20B1" + Number(amount || 0).toLocaleString("en-PH", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function updateSummary(nights) {
        const safeNights = Math.max(0, nights);
        const subtotal = nightlyRate * safeNights;
        const total = safeNights > 0 ? subtotal + fixedFees : fixedFees;

        if (displayNightsEl) {
            displayNightsEl.textContent = String(safeNights);
        }
        if (calcNightsEl) {
            calcNightsEl.textContent = String(safeNights);
        }
        if (subtotalEl) {
            subtotalEl.textContent = formatPeso(subtotal);
        }
        if (totalEl) {
            totalEl.textContent = formatPeso(total);
        }
    }

    flatpickr(rangeInput, {
        mode: "range",
        minDate: "today",
        dateFormat: "Y-m-d",
        disable: disableRanges,
        locale: {
            firstDayOfWeek: 1
        },
        onChange: function (selectedDates, _dateStr, instance) {
            if (selectedDates.length === 1 && minNights > 1) {
                const checkIn = selectedDates[0];
                const minCheckOut = new Date(checkIn);
                minCheckOut.setDate(checkIn.getDate() + minNights);
                instance.setDate([checkIn, minCheckOut], true);
                return;
            }

            if (selectedDates.length === 2) {
                const start = new Date(selectedDates[0].getFullYear(), selectedDates[0].getMonth(), selectedDates[0].getDate());
                const end = new Date(selectedDates[1].getFullYear(), selectedDates[1].getMonth(), selectedDates[1].getDate());
                const diffMs = end.getTime() - start.getTime();
                const nights = Math.max(1, Math.round(diffMs / (1000 * 60 * 60 * 24)));
                updateSummary(nights);
                return;
            }

            updateSummary(0);
        }
    });
});