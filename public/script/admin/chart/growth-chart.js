document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById("userGrowthChart");
    if (!canvas || typeof Chart === "undefined") {
        return;
    }

    try {
        const ctx = canvas.getContext("2d");
        const months = JSON.parse(canvas.dataset.months || "[]");
        const counts = JSON.parse(canvas.dataset.counts || "[]");

        if (!Array.isArray(months) || !Array.isArray(counts) || months.length === 0) {
            return;
        }

        const numericCounts = counts.map(function (val) {
            const num = Number(val);
            return Number.isFinite(num) ? num : 0;
        });

        const areaGradient = ctx.createLinearGradient(0, 0, 0, 260);
        areaGradient.addColorStop(0, "rgba(29, 100, 70, 0.22)");
        areaGradient.addColorStop(1, "rgba(29, 100, 70, 0.0)");

        const crosshairPlugin = {
            id: "growthCrosshair",
            afterDraw: function (chart) {
                const activeElements = chart.tooltip?._active;
                if (!activeElements || !activeElements.length) {
                    return;
                }

                const activePoint = activeElements[0];
                const xPos = activePoint.element.x;
                const topY = chart.scales.y.top;
                const bottomY = chart.scales.y.bottom;

                ctx.save();
                ctx.beginPath();
                ctx.setLineDash([4, 4]);
                ctx.moveTo(xPos, topY);
                ctx.lineTo(xPos, bottomY);
                ctx.lineWidth = 1;
                ctx.strokeStyle = "rgba(29, 100, 70, 0.45)";
                ctx.stroke();
                ctx.restore();
            }
        };

        new Chart(ctx, {
            type: "line",
            plugins: [crosshairPlugin],
            data: {
                labels: months,
                datasets: [
                    {
                        label: "New Users",
                        data: numericCounts,
                        fill: true,
                        backgroundColor: areaGradient,
                        borderColor: "#1d6446",
                        borderWidth: 2.25,
                        tension: 0.36,
                        pointBackgroundColor: "#ffffff",
                        pointBorderColor: "#1d6446",
                        pointBorderWidth: 2,
                        pointRadius: 0,
                        pointHoverRadius: 5.5,
                        pointHitRadius: 18,
                        pointHoverBackgroundColor: "#1d6446",
                        pointHoverBorderColor: "#ffffff",
                        pointHoverBorderWidth: 2.5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 10,
                        right: 12,
                        bottom: 2,
                        left: 4
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: "index",
                        intersect: false,
                        backgroundColor: "#13211b",
                        titleColor: "#ffffff",
                        bodyColor: "#d9ece3",
                        borderColor: "#1d6446",
                        borderWidth: 1,
                        padding: 11,
                        cornerRadius: 8,
                        displayColors: false,
                        titleFont: {
                            size: 12,
                            family: "Inter, system-ui, -apple-system, sans-serif",
                            weight: "600"
                        },
                        bodyFont: {
                            size: 12,
                            family: "Inter, system-ui, -apple-system, sans-serif"
                        },
                        callbacks: {
                            title: function (items) {
                                return items[0]?.label || "";
                            },
                            label: function (item) {
                                const val = Number(item.raw || 0).toLocaleString();
                                return ` New Users: ${val}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: "#52635b",
                            font: {
                                size: 11,
                                family: "Inter, system-ui, -apple-system, sans-serif",
                                weight: "500"
                            },
                            padding: 8
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: "#edf2ef",
                            drawTicks: false
                        },
                        ticks: {
                            color: "#7c8f86",
                            font: {
                                size: 11,
                                family: "Inter, system-ui, -apple-system, sans-serif"
                            },
                            padding: 10,
                            precision: 0
                        }
                    }
                },
                interaction: {
                    mode: "nearest",
                    axis: "x",
                    intersect: false
                }
            }
        });
    } catch (error) {
        console.error("Failed to render user growth chart:", error);
    }
});