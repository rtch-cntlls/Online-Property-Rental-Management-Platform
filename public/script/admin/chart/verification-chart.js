document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('verificationChart');
    if (!canvas) return;

    const verified = parseInt(canvas.dataset.verified);
    const unverified = parseInt(canvas.dataset.unverified);
    const total = verified + unverified;
    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Verified', 'Unverified'],
            datasets: [{
                data: [verified, unverified],
                backgroundColor: ['#3B82F6', '#f3f4f6'], // Using light grey for 'unverified' feels cleaner
                hoverBackgroundColor: ['#2563eb', '#e5e7eb'],
                borderWidth: 0,
                // Makes the ends of the doughnut segments rounded
                borderRadius: 10, 
                spacing: 4, // Adds a small gap between segments
                cutout: '82%' // Thinner line looks more modern
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 25,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { size: 12, weight: '600' },
                        // Customizing text to include the raw number in the legend
                        generateLabels: (chart) => {
                            const data = chart.data;
                            return data.labels.map((label, i) => ({
                                text: `${label}: ${data.datasets[0].data[i]}`,
                                fillStyle: data.datasets[0].backgroundColor[i],
                                outlineStyle: 'transparent',
                                pointStyle: 'circle'
                            }));
                        }
                    }
                },
                tooltip: {
                    backgroundColor: '#1f2937',
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function (context) {
                            const value = context.raw;
                            const percent = ((value / total) * 100).toFixed(1);
                            return ` ${context.label}: ${value} (${percent}%)`;
                        }
                    }
                }
            },
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 1500,
                easing: 'easeOutElastic' // Bouncy entrance
            }
        }
    });
});