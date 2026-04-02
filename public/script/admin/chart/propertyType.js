document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById('propertyTypesChart');
    if (!canvas) return;

    const labels = JSON.parse(canvas.dataset.labels);
    const dataCounts = JSON.parse(canvas.dataset.values);
    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: labels.map(label => label.toUpperCase()),
            datasets: [{
                label: 'Listings',
                data: dataCounts,
                fill: true,
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderColor: '#3b82f6',
                borderWidth: 2,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#3b82f6',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                r: {
                    angleLines: { 
                        display: true,
                        color: '#f3f4f6' 
                    },
                    grid: { 
                        color: '#f3f4f6' 
                    },
                    suggestedMin: 0,
                    ticks: {
                        display: false,
                        stepSize: 1
                    },
                    pointLabels: {
                        color: '#6b7280',
                        font: { 
                            size: 11, 
                            weight: '600',
                            family: "'Inter', sans-serif"
                        },
                        padding: 15
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1f2937',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: { size: 13 },
                    bodyFont: { size: 13 },
                    displayColors: false,
                    callbacks: {
                        label: (context) => ` ${context.raw} Total Listings`
                    }
                }
            },
            animation: {
                duration: 1500,
                easing: 'easeOutElastic'
            }
        }
    });
});