document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('verificationChart');
    if (!canvas) return;

    try {
        const verified = parseInt(canvas.dataset.verified || 0, 10);
        const unverified = parseInt(canvas.dataset.unverified || 0, 10);
        const total = verified + unverified;
        const ctx = canvas.getContext('2d');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Verified', 'Unverified'],
                datasets: [{
                    data: [verified, unverified],
                    backgroundColor: [
                        '#4f4d4d',
                        '#f1f5f9'
                    ],
                    hoverBackgroundColor: [
                        '#4f46e5', 
                        '#e2e8f0'
                    ],
                    borderWidth: 0,
                    borderRadius: 0, 
                    spacing: 0, 
                    cutout: '88%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 8,
                        caretSize: 4,
                        cornerRadius: 6,
                        titleFont: { size: 11, family: 'system-ui, sans-serif', weight: '500' },
                        bodyFont: { size: 11, family: 'system-ui, sans-serif' },
                        displayColors: false,
                        callbacks: {
                            label: function (context) {
                                const value = context.raw;
                                const percent = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return ` ${context.label}: ${value.toLocaleString()} (${percent}%)`;
                            }
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    animateScale: false,
                    duration: 1000,
                    easing: 'easeOutQuint'
                }
            }
        });
    } catch (e) {
        console.error("Could not initialize Verification Doughnut Chart:", e);
    }
});