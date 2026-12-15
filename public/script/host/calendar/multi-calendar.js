document.addEventListener("DOMContentLoaded", function () {
    const pageEl = document.querySelector(".host-cal-page");
    const calendarEl = document.getElementById("hostMultiCalendar");
    const eventsDataEl = document.getElementById("hostCalendarEventsData");
    const filterSelectEl = document.getElementById("propertyFilter");
    const statBookingsEl = document.getElementById("calStatBookings");
    const statNightsEl = document.getElementById("calStatNights");
    const statPayoutEl = document.getElementById("calStatPayout");

    if (filterSelectEl && pageEl) {
        const baseUrl = pageEl.getAttribute("data-calendar-base-url");
        filterSelectEl.addEventListener("change", function () {
            if (!baseUrl) {
                return;
            }
            const nextUrl = new URL(baseUrl, window.location.origin);
            nextUrl.searchParams.set("property_id", this.value);
            window.location.href = nextUrl.toString();
        });
    }

    let events = [];
    if (eventsDataEl && eventsDataEl.textContent) {
        try {
            const parsed = JSON.parse(eventsDataEl.textContent);
            if (Array.isArray(parsed)) {
                events = parsed;
            }
        } catch (err) {
            events = [];
        }
    }

    const phpFormat = new Intl.NumberFormat("en-PH", {
        style: "currency",
        currency: "PHP",
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    const msPerDay = 1000 * 60 * 60 * 24;
    let totalNights = 0;
    let totalPayout = 0;

    events.forEach(function (ev) {
        const ext = ev && ev.extendedProps ? ev.extendedProps : {};
        const price = Number(ext.total_price || 0);
        if (!Number.isNaN(price)) {
            totalPayout += price;
        }

        if (ev.start && ev.end) {
            const startMs = Date.parse(ev.start);
            const endMs = Date.parse(ev.end);
            if (!Number.isNaN(startMs) && !Number.isNaN(endMs) && endMs > startMs) {
                const days = Math.round((endMs - startMs) / msPerDay);
                totalNights += Math.max(1, days - 1);
            }
        }
    });

    if (statBookingsEl) {
        statBookingsEl.textContent = events.length.toLocaleString();
    }
    if (statNightsEl) {
        statNightsEl.textContent = totalNights.toLocaleString();
    }
    if (statPayoutEl) {
        statPayoutEl.textContent = phpFormat.format(totalPayout);
    }

    if (!calendarEl || typeof FullCalendar === "undefined") {
        return;
    }

    const modalEl = document.getElementById("reservationDetailsModal");
    const modalPropEl = document.getElementById("modalPropertyTitle");
    const modalGuestEl = document.getElementById("modalGuestName");
    const modalCountEl = document.getElementById("modalGuestCount");
    const modalCheckInEl = document.getElementById("modalCheckIn");
    const modalCheckOutEl = document.getElementById("modalCheckOut");
    const modalPriceEl = document.getElementById("modalTotalPrice");

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: "dayGridMonth",
        headerToolbar: {
            left: "prev,next today",
            center: "title",
            right: "dayGridMonth,timeGridWeek,listWeek"
        },
        events: events,
        height: "auto",
        contentHeight: 620,
        eventClick: function (info) {
            const ext = info.event.extendedProps || {};
            if (modalPropEl) {
                modalPropEl.textContent = ext.property || "Property Listing";
            }
            if (modalGuestEl) {
                modalGuestEl.textContent = ext.guest || "Guest";
            }
            if (modalCountEl) {
                const count = Number(ext.guests_count || 1);
                modalCountEl.textContent = count + (count === 1 ? " guest" : " guests");
            }
            if (modalCheckInEl) {
                modalCheckInEl.textContent = info.event.startStr || "-";
            }
            if (modalCheckOutEl) {
                if (info.event.end) {
                    const checkout = new Date(info.event.end.getTime());
                    checkout.setDate(checkout.getDate() - 1);
                    modalCheckOutEl.textContent = checkout.toISOString().split("T")[0];
                } else {
                    modalCheckOutEl.textContent = "-";
                }
            }
            if (modalPriceEl) {
                modalPriceEl.textContent = phpFormat.format(Number(ext.total_price || 0));
            }

            if (modalEl && typeof bootstrap !== "undefined" && bootstrap.Modal) {
                const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                bsModal.show();
            }
        }
    });

    calendar.render();
});