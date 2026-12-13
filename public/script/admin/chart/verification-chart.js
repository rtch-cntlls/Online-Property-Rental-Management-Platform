document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById("verificationChart");
    if (!canvas || typeof Chart === "undefined") {
        return;
    }

    try {
        const verified = parseInt(canvas.dataset.verified || "0", 10) || 0;
        const unverified = parseInt(canvas.dataset.unverified || "0", 10) || 0;
        const total = verified + unverified;
        const ctx = canvas.getContext("2d");

        const verifiedGrad = ctx.createLinearGradient(0, 0, 200, 200);
        verifiedGrad.addColorStop(0, "#1d6446");
        verifiedGrad.addColorStop(1, "#2f7d5b");

        new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: ["Verified", "Unverified"],
                datasets: [
                    {
                        data: [verified, unverified],
                        backgroundColor: [verifiedGrad, "#dce6e0"],
                        hoverBackgroundColor: ["#154b34", "#c5d4cb"],
                        borderColor: "#ffffff",
                        borderWidth: 2,
                        cutout: "74%"
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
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
                            label: function (context) {
                                const value = Number(context.raw || 0);
                                const pct = total > 0 ? ((value / total) * 100).toFixed(1) : "0.0";
                                return ` ${context.label}: ${value.toLocaleString()} (${pct}%)`;
                            }
                        }
                    }
                },
                animation: {
                    duration: 750,
                    easing: "easeOutQuart"
                }
            }
        });
    } catch (error) {
        console.error("Failed to render verification chart:", error);
    }
});