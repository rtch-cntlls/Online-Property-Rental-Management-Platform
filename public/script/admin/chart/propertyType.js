document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById('propertyTypesChart');
    if (!canvas) return;

    try {
        const labels = JSON.parse(canvas.dataset.labels || '[]');
        const dataCounts = JSON.parse(canvas.dataset.values || '[]');
        const ctx = canvas.getContext('2d');

        const backgroundColors = [
            '#0a2540', 
            '#3182ce', 
            '#4299e1', 
            '#63b3ed', 
            '#90cdf4', 
            '#cbd5e0'
        ];

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels.map(label => label.charAt(0).toUpperCase() + label.slice(1)),
                datasets: [{
                    data: dataCounts,
                    backgroundColor: backgroundColors.slice(0, labels.length),
                    borderColor: '#ffffff',
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0a2540',
                        titleColor: '#ffffff',
                        bodyColor: '#e3e8ee',
                        padding: 10,
                        cornerRadius: 6,
                        titleFont: { size: 12, family: '-apple-system, BlinkMacSystemFont, sans-serif', weight: '600' },
                        bodyFont: { size: 12, family: '-apple-system, BlinkMacSystemFont, sans-serif' },
                        displayColors: true,
                        boxWidth: 8,
                        boxHeight: 8,
                        boxPadding: 4,
                        callbacks: {
                            label: (context) => ` ${context.label}: ${context.raw} Units`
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
        console.error("Could not initialize Property Types Doughnut Chart:", e);
    }
});