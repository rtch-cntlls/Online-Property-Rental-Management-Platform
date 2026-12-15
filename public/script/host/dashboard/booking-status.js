document.addEventListener("DOMContentLoaded", function () {
    const canvasEl = document.getElementById("bookingStatusStackedChart");
    const dataEl = document.getElementById("bookingStatusData");
    const totalEl = document.getElementById("statTotalBookings");
    const avgEl = document.getElementById("statAvgConfirmed");
    const convEl = document.getElementById("statConversionRate");
    const tableBody = document.getElementById("statusTableBody");

    if (!canvasEl || typeof Chart === "undefined") {
        return;
    }

    let pack = {
        labels: [],
        confirmed: [],
        pending: [],
        cancelled: []
    };

    if (dataEl && dataEl.textContent) {
        try {
            const parsed = JSON.parse(dataEl.textContent);
            if (parsed && typeof parsed === "object") {
                pack = {
                    labels: Array.isArray(parsed.labels) ? parsed.labels : [],
                    confirmed: Array.isArray(parsed.confirmed) ? parsed.confirmed.map(function (n) { return Math.max(0, Number(n) || 0); }) : [],
                    pending: Array.isArray(parsed.pending) ? parsed.pending.map(function (n) { return Math.max(0, Number(n) || 0); }) : [],
                    cancelled: Array.isArray(parsed.cancelled) ? parsed.cancelled.map(function (n) { return Math.max(0, Number(n) || 0); }) : []
                };
            }
        } catch (err) {
            // Keep default empty pack on malformed JSON
        }
    }

    const labels = pack.labels;
    const confirmed = pack.confirmed;
    const pending = pack.pending;
    const cancelled = pack.cancelled;

    const totalConfirmed = confirmed.reduce(function (sum, v) { return sum + v; }, 0);
    const totalPending = pending.reduce(function (sum, v) { return sum + v; }, 0);
    const totalCancelled = cancelled.reduce(function (sum, v) { return sum + v; }, 0);
    const grandTotal = totalConfirmed + totalPending + totalCancelled;

    const avgConfirmed = labels.length > 0 ? (totalConfirmed / labels.length).toFixed(1) : "0.0";
    const conversionRate = grandTotal > 0 ? ((totalConfirmed / grandTotal) * 100).toFixed(1) : "0.0";

    if (totalEl) {
        totalEl.textContent = grandTotal.toLocaleString();
    }
    if (avgEl) {
        avgEl.textContent = avgConfirmed;
    }
    if (convEl) {
        convEl.textContent = conversionRate + "%";
    }

    if (tableBody && labels.length > 0) {
        tableBody.innerHTML = "";
        labels.forEach(function (label, index) {
            const confVal = confirmed[index] || 0;
            const pendVal = pending[index] || 0;
            const cancVal = cancelled[index] || 0;

            const tr = document.createElement("tr");

            const tdPeriod = document.createElement("td");
            tdPeriod.className = "ps-3 fw-semibold host-status-period";
            tdPeriod.textContent = label;

            const tdConf = document.createElement("td");
            tdConf.className = "text-end fw-bold host-status-val-confirmed";
            tdConf.textContent = confVal.toLocaleString();

            const tdPend = document.createElement("td");
            tdPend.className = "text-end host-status-val-pending";
            tdPend.textContent = pendVal.toLocaleString();

            const tdCanc = document.createElement("td");
            tdCanc.className = "pe-3 text-end host-status-val-cancelled";
            tdCanc.textContent = cancVal.toLocaleString();

            tr.appendChild(tdPeriod);
            tr.appendChild(tdConf);
            tr.appendChild(tdPend);
            tr.appendChild(tdCanc);
            tableBody.appendChild(tr);
        });
    }

    new Chart(canvasEl.getContext("2d"), {
        type: "bar",
        data: {
            labels: labels,
            datasets: [
                {
                    label: "Confirmed",
                    data: confirmed,
                    backgroundColor: "#1d6446",
                    borderRadius: 4,
                    borderSkipped: false,
                    maxBarThickness: 28
                },
                {
                    label: "Pending",
                    data: pending,
                    backgroundColor: "#d97706",
                    borderRadius: 4,
                    borderSkipped: false,
                    maxBarThickness: 28
                },
                {
                    label: "Cancelled",
                    data: cancelled,
                    backgroundColor: "#93a49b",
                    borderRadius: 4,
                    borderSkipped: false,
                    maxBarThickness: 28
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: "index"
            },
            scales: {
                x: {
                    stacked: true,
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: "#52635b",
                        font: { size: 11, family: "Inter, system-ui, sans-serif", weight: "500" },
                        padding: 6
                    }
                },
                y: {
                    stacked: true,
                    border: { display: false },
                    grid: {
                        color: "#edf2ef",
                        drawTicks: false
                    },
                    ticks: {
                        color: "#52635b",
                        font: { size: 11, family: "Inter, system-ui, sans-serif", weight: "500" },
                        padding: 8,
                        precision: 0
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: "#13211b",
                    titleColor: "#dce5e0",
                    bodyColor: "#ffffff",
                    titleFont: { size: 11, weight: "600", family: "Inter, system-ui, sans-serif" },
                    bodyFont: { size: 12, weight: "600", family: "Inter, system-ui, sans-serif" },
                    padding: 12,
                    boxPadding: 6,
                    cornerRadius: 8,
                    usePointStyle: true,
                    callbacks: {
                        label: function (context) {
                            const val = Number(context.parsed.y || 0);
                            return " " + (context.dataset.label || "") + ": " + val.toLocaleString() + (val === 1 ? " booking" : " bookings");
                        }
                    }
                }
            }
        }
    });
});