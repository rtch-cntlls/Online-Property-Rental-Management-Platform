document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById('propertyTypesChart');
    if (!canvas) return;

    try {
        const labels = JSON.parse(canvas.dataset.labels || '[]');
        const dataCounts = JSON.parse(canvas.dataset.values || '[]');
        const ctx = canvas.getContext('2d');

        new Chart(ctx, {
            type: 'radar',
            data: {
                labels: labels.map(label => label.toUpperCase()),
                datasets: [{
                    label: 'Listings',
                    data: dataCounts,
                    fill: true,
                    backgroundColor: 'rgba(78, 148, 209, 0.05)',
                    borderColor: '#4e94d1',
                    borderWidth: 1.5,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#4e94d1',
                    pointBorderWidth: 1.5,
                    pointRadius: 3,
                    pointHoverRadius: 5,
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
                            color: '#e5e7eb' 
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
                            color: '#4b5563',
                            font: { 
                                size: 10, 
                                weight: '600',
                                family: "sans-serif"
                            },
                            padding: 12
                        }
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
                            label: (context) => ` ${context.raw} Properties`
                        }
                    }
                },
                animation: {
                    duration: 800,
                    easing: 'easeOutQuart'
                }
            }
        });
    } catch (e) {
        console.error("Could not initialize Property Types Radar Chart:", e);
    }
});