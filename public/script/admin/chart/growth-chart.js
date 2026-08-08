document.addEventListener("DOMContentLoaded", () => {
    const canvas = document.getElementById('userGrowthChart');
    if (!canvas) return;

    try {
        const ctx = canvas.getContext('2d');
        const months = JSON.parse(canvas.dataset.months || '[]');
        const counts = JSON.parse(canvas.dataset.counts || '[]');

        const gradient = ctx.createLinearGradient(0, 0, 0, 220);
        gradient.addColorStop(0, 'rgba(10, 37, 64, 0.08)');
        gradient.addColorStop(1, 'rgba(10, 37, 64, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    data: counts,
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: '#0a2540',
                    borderWidth: 2,
                    tension: 0.4,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#0a2540',
                    pointBorderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHitRadius: 16,
                    pointHoverBackgroundColor: '#0a2540',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 10,
                        bottom: 0,
                        left: 4,
                        right: 12
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#0a2540',
                        titleColor: '#ffffff',
                        bodyColor: '#e3e8ee',
                        padding: 12,
                        cornerRadius: 6,
                        titleFont: { size: 12, family: '-apple-system, BlinkMacSystemFont, sans-serif', weight: '600' },
                        bodyFont: { size: 12, family: '-apple-system, BlinkMacSystemFont, sans-serif' },
                        displayColors: false,
                        callbacks: {
                            title: (tooltipItems) => `${tooltipItems[0].label} Registrations`,
                            label: (item) => ` New Accounts: ${item.formattedValue}`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { 
                            color: '#697386', 
                            font: { size: 11, family: '-apple-system, BlinkMacSystemFont, sans-serif', weight: '500' },
                            padding: 10
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { 
                            color: '#f0f4f8',
                            drawTicks: false 
                        },
                        ticks: { 
                            color: '#697386', 
                            font: { size: 11, family: '-apple-system, BlinkMacSystemFont, sans-serif' },
                            padding: 12,
                            stepSize: 1,
                            precision: 0
                        }
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                }
            }
        });
    } catch (e) {
        console.error("Could not initialize User Growth Line Chart:", e);
    }
});