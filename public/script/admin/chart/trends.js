document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById("verificationTrendChart");
    if (!canvas || typeof Chart === "undefined") {
        return;
    }

    try {
        const ctx = canvas.getContext("2d");
        const months = JSON.parse(canvas.dataset.months || "[]");
        const verifiedTrend = JSON.parse(canvas.dataset.verifiedTrend || "[]");
        const unverifiedTrend = JSON.parse(canvas.dataset.unverifiedTrend || "[]");

        if (!Array.isArray(months) || months.length === 0) {
            return;
        }

        const verifiedValues = (Array.isArray(verifiedTrend) ? verifiedTrend : []).map(function (v) {
            const n = Number(v);
            return Number.isFinite(n) ? n : 0;
        });

        const unverifiedValues = (Array.isArray(unverifiedTrend) ? unverifiedTrend : []).map(function (v) {
            const n = Number(v);
            return Number.isFinite(n) ? n : 0;
        });

        const verifiedGrad = ctx.createLinearGradient(0, 0, 0, 260);
        verifiedGrad.addColorStop(0, "rgba(29, 100, 70, 0.24)");
        verifiedGrad.addColorStop(1, "rgba(29, 100, 70, 0.0)");

        const pendingGrad = ctx.createLinearGradient(0, 0, 0, 260);
        pendingGrad.addColorStop(0, "rgba(116, 180, 152, 0.14)");
        pendingGrad.addColorStop(1, "rgba(116, 180, 152, 0.0)");

        new Chart(ctx, {
            type: "line",
            data: {
                labels: months,
                datasets: [
                    {
                        label: "Verified Accounts",
                        data: verifiedValues,
                        borderColor: "#1d6446",
                        backgroundColor: verifiedGrad,
                        borderWidth: 2.25,
                        fill: true,
                        tension: 0.36,
                        pointRadius: 0,
                        pointHoverRadius: 5.5,
                        pointHoverBackgroundColor: "#1d6446",
                        pointHoverBorderColor: "#ffffff",
                        pointHoverBorderWidth: 2,
                        pointHitRadius: 16
                    },
                    {
                        label: "Pending Review",
                        data: unverifiedValues,
                        borderColor: "#8ea399",
                        backgroundColor: pendingGrad,
                        borderWidth: 2,
                        borderDash: [4, 4],
                        fill: true,
                        tension: 0.36,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: "#8ea399",
                        pointHoverBorderColor: "#ffffff",
                        pointHoverBorderWidth: 2,
                        pointHitRadius: 16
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
                                return ` ${context.dataset.label}: ${val} accounts`;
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
        console.error("Failed to render verification trend chart:", error);
    }
});