document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('verificationTrendChart');
    if (!canvas) return;

    try {
        const ctx = canvas.getContext('2d');
        const months = JSON.parse(canvas.dataset.months || '[]');
        const verifiedTrend = JSON.parse(canvas.dataset.verifiedTrend || '[]');
        const unverifiedTrend = JSON.parse(canvas.dataset.unverifiedTrend || '[]');

        const createGradient = (color1, color2) => {
            const gradient = ctx.createLinearGradient(0, 0, 0, 260);
            gradient.addColorStop(0, color1);
            gradient.addColorStop(1, color2);
            return gradient;
        };

        const verifiedGrad = createGradient('rgba(16, 185, 129, 0.06)', 'rgba(16, 185, 129, 0)');
        const unverifiedGrad = createGradient('rgba(148, 163, 184, 0.06)', 'rgba(148, 163, 184, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Verified Accounts',
                        data: verifiedTrend,
                        borderColor: '#000000',
                        backgroundColor: verifiedGrad,
                        borderWidth: 2,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 0,
                        pointHoverRadius: 4,
                        pointHoverBackgroundColor: '#000000',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 1.5,
                        pointHitRadius: 16
                    },
                    {
                        label: 'Unverified Accounts',
                        data: unverifiedTrend,
                        borderColor: '#000000',
                        backgroundColor: unverifiedGrad,
                        borderWidth: 2,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 0, 
                        pointHoverRadius: 4,
                        pointHoverBackgroundColor: '#94a3b8',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 1.5,
                        pointHitRadius: 16
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 20,
                        bottom: 4,
                        left: 12,
                        right: 24
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        align: 'end',
                        labels: {
                            boxWidth: 6,
                            boxHeight: 6,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 15,
                            font: { family: 'sans-serif', size: 11, weight: '600' },
                            color: '#4b5563'
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#1f2937',
                        padding: 10,
                        cornerRadius: 6,
                        titleFont: { size: 12, family: 'sans-serif', weight: '600' },
                        bodyFont: { size: 12, family: 'sans-serif' },
                        displayColors: true,
                        boxWidth: 8,
                        boxHeight: 8,
                        boxPadding: 4,
                        usePointStyle: true,
                        callbacks: {
                            label: (context) => ` ${context.dataset.label.split(' ')[0]}: ${context.raw} Users`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: '#9ca3af', font: { size: 10, family: 'sans-serif' }, padding: 8 }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#f3f4f6', drawTicks: false },
                        ticks: {
                            color: '#9ca3af',
                            font: { size: 10, family: 'sans-serif' },
                            padding: 12,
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
        console.error("Could not initialize Verification Trend Chart:", e);
    }
});