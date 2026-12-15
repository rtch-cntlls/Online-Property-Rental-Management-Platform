document.addEventListener("DOMContentLoaded", function () {
    const canvasEl = document.getElementById("propertyPerformanceDoughnutChart");
    const payloadEl = document.getElementById("propertyPerformanceData");
    const tableBody = document.getElementById("performanceTableBody");
    const topAssetEl = document.getElementById("topAssetSummary");
    const topShareEl = document.getElementById("topAssetShareSummary");
    const insightCopyEl = document.getElementById("perfInsightCopy");

    if (!canvasEl || typeof Chart === "undefined") {
        return;
    }

    let parsed = { has_data: false, labels: [], data: [] };
    if (payloadEl && payloadEl.textContent) {
        try {
            const raw = JSON.parse(payloadEl.textContent);
            if (raw && typeof raw === "object") {
                parsed = {
                    has_data: Boolean(raw.has_data),
                    labels: Array.isArray(raw.labels) ? raw.labels : [],
                    data: Array.isArray(raw.data) ? raw.data.map(function (n) { return Number(n) || 0; }) : []
                };
            }
        } catch (err) {
            parsed = { has_data: false, labels: [], data: [] };
        }
    }

    const hasData = parsed.has_data && parsed.labels.length > 0 && parsed.data.some(function (v) { return v > 0; });

    const phpCurrency = new Intl.NumberFormat("en-PH", {
        style: "currency",
        currency: "PHP",
        maximumFractionDigits: 0
    });

    const phpCompact = new Intl.NumberFormat("en-PH", {
        style: "currency",
        currency: "PHP",
        notation: "compact",
        maximumFractionDigits: 1
    });

    const palette = [
        "#1d6446",
        "#2f855f",
        "#4fa37e",
        "#7cc0a1",
        "#a8d8c2"
    ];

    const items = hasData
        ? parsed.labels.map(function (label, index) {
            return {
                label: String(label),
                value: Math.max(0, Number(parsed.data[index] || 0)),
                color: palette[index % palette.length]
            };
        }).filter(function (row) {
            return row.value > 0;
        })
        : [];

    const totalRevenue = items.reduce(function (sum, item) {
        return sum + item.value;
    }, 0);

    const centerTextPlugin = {
        id: "hostPerfCenterText",
        afterDraw: function (chart) {
            const area = chart.chartArea;
            if (!area) {
                return;
            }

            const ctx = chart.ctx;
            const cx = area.left + area.width / 2;
            const cy = area.top + area.height / 2;

            ctx.save();
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";

            ctx.font = "700 10px Inter, system-ui, -apple-system, sans-serif";
            ctx.fillStyle = "#52635b";
            ctx.fillText(hasData ? "TOTAL EARNINGS" : "NO EARNINGS", cx, cy - 11);

            ctx.font = "700 15px Inter, system-ui, -apple-system, sans-serif";
            ctx.fillStyle = "#13211b";
            const displayAmount = hasData ? phpCompact.format(totalRevenue) : phpCurrency.format(0);
            ctx.fillText(displayAmount, cx, cy + 10);
            ctx.restore();
        }
    };

    const chartLabels = hasData
        ? items.map(function (i) { return i.label; })
        : ["No Approved Revenue"];

    const chartValues = hasData
        ? items.map(function (i) { return i.value; })
        : [1];

    const chartColors = hasData
        ? items.map(function (i) { return i.color; })
        : ["#e6eee9"];

    new Chart(canvasEl.getContext("2d"), {
        type: "doughnut",
        data: {
            labels: chartLabels,
            datasets: [{
                data: chartValues,
                backgroundColor: chartColors,
                borderColor: "#ffffff",
                borderWidth: 3,
                hoverOffset: hasData ? 6 : 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: "74%",
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: hasData,
                    backgroundColor: "#13211b",
                    titleColor: "#ffffff",
                    bodyColor: "#eef5f1",
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: true,
                    callbacks: {
                        label: function (context) {
                            const val = Number(context.parsed || 0);
                            const pct = totalRevenue > 0 ? ((val / totalRevenue) * 100).toFixed(1) : "0.0";
                            return " " + phpCurrency.format(val) + " (" + pct + "%)";
                        }
                    }
                }
            }
        },
        plugins: [centerTextPlugin]
    });

    if (!hasData) {
        if (topAssetEl) {
            topAssetEl.textContent = "None yet";
        }
        if (topShareEl) {
            topShareEl.textContent = "0.0%";
        }
        if (insightCopyEl) {
            insightCopyEl.textContent = "Approved bookings will populate your property revenue share and top-performing listing.";
        }
        return;
    }

    const sortedItems = items.slice().sort(function (a, b) {
        return b.value - a.value;
    });

    const topItem = sortedItems[0];
    const topPct = totalRevenue > 0 ? ((topItem.value / totalRevenue) * 100).toFixed(1) : "0.0";

    if (topAssetEl) {
        topAssetEl.textContent = topItem.label;
    }
    if (topShareEl) {
        topShareEl.textContent = topPct + "%";
    }
    if (insightCopyEl) {
        insightCopyEl.textContent =
            topItem.label + " leads your portfolio with " + phpCurrency.format(topItem.value) +
            " (" + topPct + "% of total approved earnings).";
    }

    if (tableBody) {
        tableBody.innerHTML = "";
        sortedItems.forEach(function (item) {
            const pct = totalRevenue > 0 ? ((item.value / totalRevenue) * 100).toFixed(1) : "0.0";

            const tr = document.createElement("tr");

            const tdTitle = document.createElement("td");
            tdTitle.className = "ps-3";
            const titleWrap = document.createElement("div");
            titleWrap.className = "d-flex align-items-center gap-2";

            const dot = document.createElement("span");
            dot.className = "host-perf-swatch flex-shrink-0";
            dot.style.backgroundColor = item.color;

            const nameSpan = document.createElement("span");
            nameSpan.className = "host-perf-prop-name fw-semibold text-truncate";
            nameSpan.title = item.label;
            nameSpan.textContent = item.label;

            titleWrap.appendChild(dot);
            titleWrap.appendChild(nameSpan);
            tdTitle.appendChild(titleWrap);

            const tdAmount = document.createElement("td");
            tdAmount.className = "text-end fw-bold host-perf-amount";
            tdAmount.textContent = phpCurrency.format(item.value);

            const tdShare = document.createElement("td");
            tdShare.className = "pe-3 text-end font-monospace host-perf-share";
            tdShare.textContent = pct + "%";

            tr.appendChild(tdTitle);
            tr.appendChild(tdAmount);
            tr.appendChild(tdShare);
            tableBody.appendChild(tr);
        });
    }
});