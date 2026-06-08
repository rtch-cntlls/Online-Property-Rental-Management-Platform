document.addEventListener("DOMContentLoaded", () => {
    const canvas = document.getElementById('userGrowthChart');
    if (!canvas) return;

    try {
        const ctx = canvas.getContext('2d');
        const months = JSON.parse(canvas.dataset.months || '[]');
        const counts = JSON.parse(canvas.dataset.counts || '[]');

        const gradient = ctx.createLinearGradient(0, 0, 0, 240);
        gradient.addColorStop(0, 'rgba(78, 148, 209, 0.08)');
        gradient.addColorStop(1, 'rgba(78, 148, 209, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    data: counts,
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: '#000000',
                    borderWidth: 2,
                    tension: 0.38,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#000000',
                    pointBorderWidth: 1.5,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    pointHitRadius: 16,
                    pointHoverBackgroundColor: '#000000',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 1.5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 15,
                        bottom: 4,
                        left: 12,
                        right: 16
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#1f2937',
                        padding: 10,
                        cornerRadius: 6,
                        titleFont: { size: 12, family: 'sans-serif', weight: '600' },
                        bodyFont: { size: 12, family: 'sans-serif' },
                        displayColors: false,
                        callbacks: {
                            label: (item) => ` New Registrations: ${item.formattedValue}`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { 
                            color: '#9ca3af', 
                            font: { size: 10, family: 'sans-serif', weight: '500' },
                            padding: 8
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
                            color: '#9ca3af', 
                            font: { size: 10, family: 'sans-serif' },
                            padding: 10,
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