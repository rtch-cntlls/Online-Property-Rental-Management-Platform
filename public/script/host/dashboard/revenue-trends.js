document.addEventListener("DOMContentLoaded", function () {
    const canvasEl = document.getElementById("combinedTrendsChart");
    const dataEl = document.getElementById("revenueTrendsData");
    const stripEarningsEl = document.getElementById("stripTotalEarnings");
    const stripConfirmedEl = document.getElementById("stripTotalConfirmed");
    const stripPendingEl = document.getElementById("stripTotalPending");
    const rangeButtons = document.querySelectorAll(".host-range-btn");

    if (!canvasEl || typeof Chart === "undefined") {
        return;
    }

    const emptyPack = {
        labels: [],
        earnings: [],
        confirmed: [],
        pending: []
    };

    let matrix = {
        thirty_days: Object.assign({}, emptyPack),
        this_year: Object.assign({}, emptyPack),
        last_year: Object.assign({}, emptyPack)
    };

    if (dataEl && dataEl.textContent) {
        try {
            const parsed = JSON.parse(dataEl.textContent);
            if (parsed && typeof parsed === "object") {
                ["thirty_days", "this_year", "last_year"].forEach(function (key) {
                    const src = parsed[key] || {};
                    matrix[key] = {
                        labels: Array.isArray(src.labels) ? src.labels : [],
                        earnings: Array.isArray(src.earnings) ? src.earnings.map(function (n) { return Number(n) || 0; }) : [],
                        confirmed: Array.isArray(src.confirmed) ? src.confirmed.map(function (n) { return Number(n) || 0; }) : [],
                        pending: Array.isArray(src.pending) ? src.pending.map(function (n) { return Number(n) || 0; }) : []
                    };
                });
            }
        } catch (err) {
            // Keep empty default packs on malformed JSON
        }
    }

    const phpFull = new Intl.NumberFormat("en-PH", {
        style: "currency",
        currency: "PHP",
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    const phpCompact = new Intl.NumberFormat("en-PH", {
        style: "currency",
        currency: "PHP",
        notation: "compact",
        maximumFractionDigits: 1
    });

    const ctx = canvasEl.getContext("2d");
    const earningsGradient = ctx.createLinearGradient(0, 0, 0, 280);
    earningsGradient.addColorStop(0, "rgba(29, 100, 70, 0.16)");
    earningsGradient.addColorStop(1, "rgba(29, 100, 70, 0.00)");

    let currentRange = "this_year";
    const initialPack = matrix[currentRange] || emptyPack;

    function updateSummaryStrip(rangeKey) {
        const pack = matrix[rangeKey] || emptyPack;
        const totalEarnings = pack.earnings.reduce(function (acc, val) { return acc + val; }, 0);
        const totalConfirmed = pack.confirmed.reduce(function (acc, val) { return acc + val; }, 0);
        const totalPending = pack.pending.reduce(function (acc, val) { return acc + val; }, 0);

        if (stripEarningsEl) {
            stripEarningsEl.textContent = phpCompact.format(totalEarnings);
        }
        if (stripConfirmedEl) {
            stripConfirmedEl.textContent = totalConfirmed.toLocaleString();
        }
        if (stripPendingEl) {
            stripPendingEl.textContent = totalPending.toLocaleString();
        }
    }

    const chart = new Chart(ctx, {
        type: "line",
        data: {
            labels: initialPack.labels,
            datasets: [
                {
                    label: "Gross Payout",
                    data: initialPack.earnings,
                    borderColor: "#1d6446",
                    borderWidth: 2.25,
                    backgroundColor: earningsGradient,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: "#1d6446",
                    pointHoverBorderColor: "#ffffff",
                    pointHoverBorderWidth: 2,
                    yAxisID: "y"
                },
                {
                    label: "Confirmed Bookings",
                    data: initialPack.confirmed,
                    borderColor: "#2f855f",
                    borderWidth: 2,
                    borderDash: [4, 4],
                    backgroundColor: "transparent",
                    fill: false,
                    tension: 0.35,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: "#2f855f",
                    pointHoverBorderColor: "#ffffff",
                    pointHoverBorderWidth: 2,
                    yAxisID: "yCount"
                },
                {
                    label: "Pending Requests",
                    data: initialPack.pending,
                    borderColor: "#d97706",
                    borderWidth: 2,
                    borderDash: [4, 4],
                    backgroundColor: "transparent",
                    fill: false,
                    tension: 0.35,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: "#d97706",
                    pointHoverBorderColor: "#ffffff",
                    pointHoverBorderWidth: 2,
                    yAxisID: "yCount"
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
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: "#52635b",
                        font: { size: 11, family: "Inter, system-ui, sans-serif", weight: "500" },
                        padding: 8
                    }
                },
                y: {
                    type: "linear",
                    display: true,
                    position: "left",
                    border: { display: false },
                    grid: { color: "#edf2ef", drawTicks: false },
                    ticks: {
                        color: "#52635b",
                        font: { size: 11, family: "Inter, system-ui, sans-serif", weight: "500" },
                        padding: 10,
                        callback: function (value) {
                            return phpCompact.format(Number(value) || 0);
                        }
                    }
                },
                yCount: {
                    type: "linear",
                    display: true,
                    position: "right",
                    border: { display: false },
                    grid: { drawOnChartArea: false },
                    ticks: {
                        color: "#52635b",
                        font: { size: 11, family: "Inter, system-ui, sans-serif", weight: "500" },
                        padding: 10,
                        precision: 0
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: "top",
                    align: "end",
                    labels: {
                        boxWidth: 8,
                        boxHeight: 8,
                        usePointStyle: true,
                        pointStyle: "circle",
                        padding: 16,
                        color: "#52635b",
                        font: { size: 11, family: "Inter, system-ui, sans-serif", weight: "500" }
                    }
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
                            const label = context.dataset.label || "";
                            const rawVal = Number(context.parsed.y || 0);
                            if (context.datasetIndex === 0) {
                                return " " + label + ": " + phpFull.format(rawVal);
                            }
                            return " " + label + ": " + rawVal.toLocaleString() + (rawVal === 1 ? " booking" : " bookings");
                        }
                    }
                }
            }
        }
    });

    rangeButtons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const nextRange = this.getAttribute("data-range");
            if (!nextRange || !matrix[nextRange] || nextRange === currentRange) {
                return;
            }

            currentRange = nextRange;
            rangeButtons.forEach(function (item) {
                item.classList.remove("is-active");
            });
            this.classList.add("is-active");

            const nextPack = matrix[currentRange];
            chart.data.labels = nextPack.labels;
            chart.data.datasets[0].data = nextPack.earnings;
            chart.data.datasets[1].data = nextPack.confirmed;
            chart.data.datasets[2].data = nextPack.pending;
            chart.update();

            updateSummaryStrip(currentRange);
        });
    });

    updateSummaryStrip(currentRange);
});