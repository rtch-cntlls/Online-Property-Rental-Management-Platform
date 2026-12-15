document.addEventListener("DOMContentLoaded", function () {
    const rootEl = document.getElementById("propertyDetailRoot");
    const calendarEl = document.getElementById("inline-availability-calendar");

    if (!rootEl || !calendarEl || typeof flatpickr === "undefined") {
        return;
    }

    if (calendarEl._flatpickr) {
        calendarEl._flatpickr.destroy();
    }

    let bookedDates = [];
    const rawDates = rootEl.getAttribute("data-booked-dates");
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

    flatpickr(calendarEl, {
        inline: true,
        minDate: "today",
        dateFormat: "Y-m-d",
        disable: disableRanges,
        monthSelectorType: "dropdown",
        prevArrow: '<i class="bi bi-chevron-left"></i>',
        nextArrow: '<i class="bi bi-chevron-right"></i>',
        locale: {
            firstDayOfWeek: 1
        }
    });
});