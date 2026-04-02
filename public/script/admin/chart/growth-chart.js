document.addEventListener("DOMContentLoaded", () => {
    const canvas = document.getElementById('userGrowthChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const months = JSON.parse(canvas.dataset.months);
    const counts = JSON.parse(canvas.dataset.counts);

    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(54, 162, 235, 0.12)');
    gradient.addColorStop(1, 'rgba(54, 162, 235, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                data: counts,
                fill: true,
                backgroundColor: gradient,
                borderColor: '#36A2EB',
                borderWidth: 3,
                tension: 0.45,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#36A2EB',
                pointBorderWidth: 2,
                pointRadius: 0,
                pointHoverRadius: 6,
                pointHitRadius: 20,
                pointHoverBackgroundColor: '#36A2EB',
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: '#1f2937',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: { size: 13, weight: 'bold' },
                    bodyFont: { size: 13 },
                    callbacks: {
                        label: (item) => ` New Registrations: ${item.formattedValue}`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    offset: true, 
                    ticks: { 
                        color: '#9ca3af', 
                        font: { size: 11, weight: '500' },
                        padding: 10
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
                        font: { size: 11 },
                        padding: 15,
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
});