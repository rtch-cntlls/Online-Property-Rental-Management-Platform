document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('hostActivityChart');
    if (!canvas) return;

    try {
        const ctx = canvas.getContext('2d');
        const months = window.hostChartData?.months || [];
        const joinedTrend = window.hostChartData?.joinedTrend || [];

        const barGradient = ctx.createLinearGradient(0, 0, 0, 240);
        barGradient.addColorStop(0, '#000000');
        barGradient.addColorStop(1, '#5c5b5a');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Hosts Onboarded',
                    data: joinedTrend,
                    backgroundColor: barGradient,
                    hoverBackgroundColor: '#000000',
                    borderRadius: 4,
                    borderSkipped: false,
                    barThickness: 'flex',
                    maxBarThickness: 24
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 25,
                        bottom: 4,
                        left: 12,
                        right: 16
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        padding: 10,
                        cornerRadius: 6,
                        titleFont: { size: 12, family: 'sans-serif', weight: '600' },
                        bodyFont: { size: 12, family: 'sans-serif' },
                        displayColors: false,
                        callbacks: {
                            label: (context) => ` New Onboards: ${context.raw}`
                        }
                    }
                },
                scales: {
                    x: {
                        border: { display: false },
                        grid: { display: false },
                        ticks: {
                            padding: 8,
                            color: '#9ca3af',
                            font: { size: 10, family: 'sans-serif', weight: '500' }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: {
                            color: '#f3f4f6',
                            drawTicks: false
                        },
                        ticks: {
                            padding: 12,
                            color: '#9ca3af',
                            font: { size: 10, family: 'sans-serif' },
                            precision: 0
                        }
                    }
                },
                animation: {
                    duration: 1200,
                    easing: 'easeOutCubic'
                }
            }
        });
    } catch (e) {
        console.error("Could not initialize Host Activity Bar Chart:", e);
    }
});