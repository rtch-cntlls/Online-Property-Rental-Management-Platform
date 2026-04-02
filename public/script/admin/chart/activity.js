document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('hostActivityChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const months = window.hostChartData?.months || [];
    const joinedTrend = window.hostChartData?.joinedTrend || [];

    const barGradient = ctx.createLinearGradient(0, 0, 0, 300);
    barGradient.addColorStop(0, '#3b82f6');
    barGradient.addColorStop(1, 'rgba(59, 130, 246, 0.1)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Hosts Joined',
                data: joinedTrend,
                backgroundColor: barGradient,
                hoverBackgroundColor: '#2563eb',
                borderRadius: 10,
                borderSkipped: false,
                barThickness: 'flex',
                maxBarThickness: 30
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1f2937',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: { weight: 'bold' },
                    displayColors: false,
                    callbacks: {
                        label: (context) => ` New Hosts: ${context.raw}`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    border: { display: false, dash: [5, 5] },
                    grid: {
                        color: '#f3f4f6',
                        drawTicks: false
                    },
                    ticks: {
                        padding: 10,
                        color: '#9ca3af',
                        font: { size: 12, weight: '500' }
                    }
                },
                x: {
                    border: { display: false },
                    grid: { display: false },
                    ticks: {
                        padding: 10,
                        color: '#9ca3af',
                        font: { size: 12, weight: '500' }
                    }
                }
            },
            animation: {
                duration: 2000,
                easing: 'easeOutQuart'
            }
        }
    });
});