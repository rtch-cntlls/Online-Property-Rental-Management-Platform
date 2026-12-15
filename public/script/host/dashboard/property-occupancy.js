document.addEventListener("DOMContentLoaded", function () {
    const canvasEl = document.getElementById("propertyOccupancyHorizontalChart");
    const dataEl = document.getElementById("propertyOccupancyData");
    const avgEl = document.getElementById("inlineAvgOccupancy");
    const peakEl = document.getElementById("inlinePeakAsset");
    const listEl = document.getElementById("occupancyMetricsList");

    if (!canvasEl || typeof Chart === "undefined") {
        return;
    }

    let pack = { labels: [], rates: [] };
    if (dataEl && dataEl.textContent) {
        try {
            const parsed = JSON.parse(dataEl.textContent);
            if (parsed && typeof parsed === "object") {
                pack = {
                    labels: Array.isArray(parsed.labels) ? parsed.labels : [],
                    rates: Array.isArray(parsed.rates)
                        ? parsed.rates.map(function (n) {
                            const num = Number(n) || 0;
                            return Math.max(0, Math.min(100, Number(num.toFixed(1))));
                        })
                        : []
                };
            }
        } catch (err) {
            pack = { labels: [], rates: [] };
        }
    }

    const items = pack.labels.map(function (label, index) {
        return {
            label: String(label),
            rate: pack.rates[index] !== undefined ? pack.rates[index] : 0
        };
    }).sort(function (a, b) {
        return b.rate - a.rate;
    });

    const sortedLabels = items.map(function (item) { return item.label; });
    const sortedRates = items.map(function (item) { return item.rate; });

    const barColors = sortedRates.map(function (rate) {
        if (rate >= 70) {
            return "#1d6446";
        }
        if (rate >= 35) {
            return "#2f855f";
        }
        return "#68a88b";
    });

    new Chart(canvasEl.getContext("2d"), {
        type: "bar",
        data: {
            labels: sortedLabels,
            datasets: [{
                label: "Occupancy Rate",
                data: sortedRates,
                backgroundColor: barColors,
                borderRadius: 6,
                borderSkipped: false,
                maxBarThickness: 18
            }]
        },
        options: {
            indexAxis: "y",
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    border: { display: false },
                    grid: {
                        color: "#edf2ef",
                        drawTicks: false
                    },
                    min: 0,
                    max: 100,
                    ticks: {
                        color: "#52635b",
                        font: { size: 10, family: "Inter, system-ui, sans-serif", weight: "500" },
                        padding: 6,
                        stepSize: 25,
                        callback: function (value) {
                            return value + "%";
                        }
                    }
                },
                y: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: "#13211b",
                        font: { size: 11, family: "Inter, system-ui, sans-serif", weight: "500" },
                        padding: 8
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
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function (context) {
                            return "Occupancy: " + Number(context.parsed.x || 0).toFixed(1) + "%";
                        }
                    }
                }
            }
        }
    });

    const totalRate = sortedRates.reduce(function (sum, val) {
        return sum + val;
    }, 0);
    const avgRate = sortedRates.length > 0 ? (totalRate / sortedRates.length).toFixed(1) : "0.0";

    if (avgEl) {
        avgEl.textContent = avgRate + "%";
    }

    if (peakEl) {
        if (items.length > 0) {
            const peakText = items[0].label + " (" + items[0].rate.toFixed(1) + "%)";
            peakEl.textContent = peakText;
            peakEl.title = peakText;
        } else {
            peakEl.textContent = "No Data";
            peakEl.title = "No Data";
        }
    }

    if (listEl && items.length > 0) {
        listEl.innerHTML = "";
        items.forEach(function (item) {
            const row = document.createElement("div");
            row.className = "host-occ-item rounded-3 border border-light p-2";

            const topLine = document.createElement("div");
            topLine.className = "d-flex align-items-center justify-content-between gap-2 mb-1";

            const titleSpan = document.createElement("span");
            titleSpan.className = "host-occ-item-title fw-semibold text-truncate";
            titleSpan.title = item.label;
            titleSpan.textContent = item.label;

            const rateSpan = document.createElement("span");
            rateSpan.className = "host-occ-item-rate fw-bold flex-shrink-0";
            rateSpan.textContent = item.rate.toFixed(1) + "%";

            topLine.appendChild(titleSpan);
            topLine.appendChild(rateSpan);

            const progressOuter = document.createElement("div");
            progressOuter.className = "progress host-occ-progress rounded-pill";

            const progressBar = document.createElement("div");
            progressBar.className = "progress-bar host-occ-progress-bar rounded-pill";
            progressBar.setAttribute("role", "progressbar");
            progressBar.style.width = item.rate + "%";
            progressBar.setAttribute("aria-valuenow", String(item.rate));
            progressBar.setAttribute("aria-valuemin", "0");
            progressBar.setAttribute("aria-valuemax", "100");

            progressOuter.appendChild(progressBar);
            row.appendChild(topLine);
            row.appendChild(progressOuter);
            listEl.appendChild(row);
        });
    }
});