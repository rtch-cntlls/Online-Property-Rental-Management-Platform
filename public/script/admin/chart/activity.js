document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('hostActivityChart');
    if (!canvas) return;

    try {
        const ctx = canvas.getContext('2d');
        const months = window.hostChartData?.months || [];
        const joinedTrend = window.hostChartData?.joinedTrend || [];
        const pendingTrend = window.hostChartData?.pendingTrend || [];

        const primaryGradient = ctx.createLinearGradient(0, 0, 0, 240);
        primaryGradient.addColorStop(0, '#df512e');
        primaryGradient.addColorStop(1, 'rgba(223, 81, 46, 0.65)');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Active Onboarded',
                        data: joinedTrend,
                        backgroundColor: primaryGradient,
                        hoverBackgroundColor: '#c44322',
                        borderRadius: 6,
                        borderSkipped: false,
                        barThickness: 'flex',
                        maxBarThickness: 20
                    },
                    {
                        label: 'Pending Approvals',
                        data: pendingTrend,
                        backgroundColor: '#e2e8f0',
                        hoverBackgroundColor: '#cbd5e1',
                        borderRadius: 6,
                        borderSkipped: false,
                        barThickness: 'flex',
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
                        bottom: 0,
                        left: 0,
                        right: 0
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#e2e8f0',
                        padding: { top: 8, bottom: 8, left: 12, right: 12 },
                        cornerRadius: 8,
                        titleFont: { size: 12, family: 'Inter, system-ui, sans-serif', weight: '600' },
                        bodyFont: { size: 12, family: 'Inter, system-ui, sans-serif' },
                        displayColors: true,
                        boxWidth: 8,
                        boxHeight: 8,
                        usePointStyle: true,
                        callbacks: {
                            label: (context) => ` ${context.dataset.label}: ${context.raw} hosts`
                        }
                    }
                },
                scales: {
                    x: {
                        border: { display: false },
                        grid: { display: false },
                        ticks: {
                            padding: 8,
                            color: '#64748b',
                            font: { size: 11, family: 'Inter, system-ui, sans-serif', weight: '500' }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: {
                            color: '#f1f5f9',
                            drawTicks: false
                        },
                        ticks: {
                            padding: 10,
                            color: '#94a3b8',
                            font: { size: 11, family: 'Inter, system-ui, sans-serif' },
                            precision: 0
                        }
                    }
                },
                animation: {
                    duration: 800,
                    easing: 'easeOutQuart'
                }
            }
        });
    } catch (e) {
        console.error("Could not initialize Host Activity Bar Chart:", e);
    }
});