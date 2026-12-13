document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById("propertyTypesChart");
    if (!canvas || typeof Chart === "undefined") {
        return;
    }

    try {
        const rawLabels = JSON.parse(canvas.dataset.labels || "[]");
        const rawValues = JSON.parse(canvas.dataset.values || "[]");

        if (!Array.isArray(rawLabels) || !Array.isArray(rawValues) || rawLabels.length === 0) {
            return;
        }

        const formattedLabels = rawLabels.map(function (label) {
            const str = String(label || "Listing");
            return str.charAt(0).toUpperCase() + str.slice(1);
        });

        const numericValues = rawValues.map(function (val) {
            const num = Number(val);
            return Number.isFinite(num) ? num : 0;
        });

        const palette = [
            "#1d6446",
            "#2e7d5b",
            "#4b9776",
            "#74b498",
            "#a3d1bc",
            "#cde5da"
        ];

        const ctx = canvas.getContext("2d");

        new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: formattedLabels,
                datasets: [
                    {
                        data: numericValues,
                        backgroundColor: formattedLabels.map(function (_, idx) {
                            return palette[idx % palette.length];
                        }),
                        borderColor: "#ffffff",
                        borderWidth: 2,
                        hoverOffset: 5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: "72%",
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: "#13211b",
                        titleColor: "#ffffff",
                        bodyColor: "#e2ede7",
                        borderColor: "#1d6446",
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 8,
                        titleFont: {
                            size: 12,
                            family: "Inter, system-ui, -apple-system, sans-serif",
                            weight: "600"
                        },
                        bodyFont: {
                            size: 12,
                            family: "Inter, system-ui, -apple-system, sans-serif"
                        },
                        displayColors: true,
                        boxWidth: 8,
                        boxHeight: 8,
                        boxPadding: 4,
                        callbacks: {
                            label: function (context) {
                                const value = Number(context.raw || 0);
                                const total = numericValues.reduce(function (acc, cur) {
                                    return acc + cur;
                                }, 0);
                                const pct = total > 0 ? ((value / total) * 100).toFixed(1) : "0.0";
                                return ` ${value.toLocaleString()} listings (${pct}%)`;
                            }
                        }
                    }
                },
                animation: {
                    duration: 700,
                    easing: "easeOutQuart"
                }
            }
        });
    } catch (error) {
        console.error("Failed to render property types doughnut chart:", error);
    }
});