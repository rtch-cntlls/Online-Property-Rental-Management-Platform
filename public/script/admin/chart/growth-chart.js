document.addEventListener("DOMContentLoaded", () => {
    const canvas = document.getElementById('userGrowthChart');
    if (!canvas) return;

    try {
        const ctx = canvas.getContext('2d');
        const months = JSON.parse(canvas.dataset.months || '[]');
        const counts = JSON.parse(canvas.dataset.counts || '[]');

        const gradient = ctx.createLinearGradient(0, 0, 0, 240);
        gradient.addColorStop(0, '#3182ce');
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

        const crosshairPlugin = {
            id: 'crosshair',
            afterDraw: (chart) => {
                if (chart.tooltip?._active?.length) {
                    const activePoint = chart.tooltip._active[0];
                    const { x } = activePoint.element;
                    const topY = chart.scales.y.top;
                    const bottomY = chart.scales.y.bottom;

                    ctx.save();
                    ctx.beginPath();
                    ctx.setLineDash([4, 4]);
                    ctx.moveTo(x, topY);
                    ctx.lineTo(x, bottomY);
                    ctx.lineWidth = 1;
                    ctx.strokeStyle = '#93c5fd';
                    ctx.stroke();
                    ctx.restore();
                }
            }
        };

        new Chart(ctx, {
            type: 'line',
            plugins: [crosshairPlugin],
            data: {
                labels: months,
                datasets: [{
                    data: counts,
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: '#3182ce',
                    borderWidth: 0,
                    tension: 0.38,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHitRadius: 20,
                    pointHoverBackgroundColor: '#3b82f6',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2.5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: { top: 12, bottom: 4, left: 4, right: 12 }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#1e293b',
                        titleColor: '#ffffff',
                        bodyColor: '#93c5fd',
                        padding: 12,
                        cornerRadius: 8,
                        titleFont: { size: 12, family: 'Inter, system-ui, sans-serif', weight: '600' },
                        bodyFont: { size: 12, family: 'Inter, system-ui, sans-serif' },
                        displayColors: false,
                        boxPadding: 4,
                        callbacks: {
                            title: (tooltipItems) => `${tooltipItems[0].label}`,
                            label: (item) => ` New Users: ${item.formattedValue}`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { 
                            color: '#64748b', 
                            font: { size: 11, family: 'Inter, system-ui, sans-serif', weight: '500' },
                            padding: 10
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
                            color: '#94a3b8', 
                            font: { size: 11, family: 'Inter, system-ui, sans-serif' },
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
        console.error("Could not initialize User Growth Line Chart:", e);
    }
});