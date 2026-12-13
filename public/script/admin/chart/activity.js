document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById("hostActivityChart");
    if (!canvas || typeof Chart === "undefined") {
        return;
    }

    try {
        const ctx = canvas.getContext("2d");
        const months = JSON.parse(canvas.dataset.months || "[]");
        const joinedTrend = JSON.parse(canvas.dataset.joinedTrend || "[]");
        const pendingTrend = JSON.parse(canvas.dataset.pendingTrend || "[]");

        if (!Array.isArray(months) || months.length === 0) {
            return;
        }

        const joinedValues = (Array.isArray(joinedTrend) ? joinedTrend : []).map(function (v) {
            const n = Number(v);
            return Number.isFinite(n) ? n : 0;
        });

        const pendingValues = (Array.isArray(pendingTrend) ? pendingTrend : []).map(function (v) {
            const n = Number(v);
            return Number.isFinite(n) ? n : 0;
        });

        const barGradient = ctx.createLinearGradient(0, 0, 0, 260);
        barGradient.addColorStop(0, "#1d6446");
        barGradient.addColorStop(1, "#2f7d5b");

        new Chart(ctx, {
            type: "bar",
            data: {
                labels: months,
                datasets: [
                    {
                        label: "Onboarded",
                        data: joinedValues,
                        backgroundColor: barGradient,
                        hoverBackgroundColor: "#154b34",
                        borderRadius: 6,
                        borderSkipped: false,
                        maxBarThickness: 18
                    },
                    {
                        label: "Pending Review",
                        data: pendingValues,
                        backgroundColor: "#d9e6df",
                        hoverBackgroundColor: "#c2d6cb",
                        borderRadius: 6,
                        borderSkipped: false,
                        maxBarThickness: 18
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 10,
                        right: 10,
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
                        displayColors: true,
                        boxWidth: 8,
                        boxHeight: 8,
                        boxPadding: 4,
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
                            label: function (context) {
                                const val = Number(context.raw || 0).toLocaleString();
                                return ` ${context.dataset.label}: ${val} hosts`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        border: {
                            display: false
                        },
                        grid: {
                            display: false
                        },
                        ticks: {
                            padding: 8,
                            color: "#52635b",
                            font: {
                                size: 11,
                                family: "Inter, system-ui, -apple-system, sans-serif",
                                weight: "500"
                            }
                        }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: "#edf2ef",
                            drawTicks: false
                        },
                        ticks: {
                            padding: 10,
                            color: "#7c8f86",
                            font: {
                                size: 11,
                                family: "Inter, system-ui, -apple-system, sans-serif"
                            },
                            precision: 0
                        }
                    }
                },
                interaction: {
                    mode: "index",
                    intersect: false
                },
                animation: {
                    duration: 700,
                    easing: "easeOutQuart"
                }
            }
        });
    } catch (error) {
        console.error("Failed to render host activity chart:", error);
    }
});