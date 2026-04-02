document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('verificationTrendChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const months = JSON.parse(canvas.dataset.months);
    const verifiedTrend = JSON.parse(canvas.dataset.verifiedTrend);
    const unverifiedTrend = JSON.parse(canvas.dataset.unverifiedTrend);

    const createGradient = (color1, color2) => {
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, color1);
        gradient.addColorStop(1, color2);
        return gradient;
    };

    const blueGrad = createGradient('rgba(59, 130, 246, 0.15)', 'rgba(59, 130, 246, 0)');
    const redGrad = createGradient('rgba(239, 68, 68, 0.15)', 'rgba(239, 68, 68, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'Verified',
                    data: verifiedTrend,
                    borderColor: '#3B82F6',
                    backgroundColor: blueGrad,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#3B82F6',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 2
                },
                {
                    label: 'Unverified',
                    data: unverifiedTrend,
                    borderColor: '#EF4444',
                    backgroundColor: redGrad,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0, 
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#EF4444',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'end',
                    labels: {
                        boxWidth: 8,
                        boxHeight: 8,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 20,
                        font: { family: 'Inter, sans-serif', size: 12, weight: '600' }
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: '#1f2937',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    cornerRadius: 8,
                    displayColors: true,
                    boxPadding: 6
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af', font: { size: 11 } }
                },
                y: {
                    border: { display: false },
                    grid: { color: '#f3f4f6' },
                    beginAtZero: true,
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 11 },
                        callback: (value) => value + ' Users'
                    }
                }
            },
            hover: {
                mode: 'index',
                intersect: false
            }
        }
    });
});