document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('verificationChart');
    if (!canvas) return;

    try {
        const verified = parseInt(canvas.dataset.verified || 0, 10);
        const unverified = parseInt(canvas.dataset.unverified || 0, 10);
        const total = verified + unverified;
        const ctx = canvas.getContext('2d');

        // Linear gradient for the verified segment
        const verifiedGrad = ctx.createLinearGradient(0, 0, 180, 180);
        verifiedGrad.addColorStop(0, '#df512e');
        verifiedGrad.addColorStop(1, '#f97316');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Verified', 'Unverified'],
                datasets: [{
                    data: [verified, unverified],
                    backgroundColor: [
                        verifiedGrad,
                        '#f1f5f9'
                    ],
                    hoverBackgroundColor: [
                        '#c44322',
                        '#e2e8f0'
                    ],
                    borderWidth: 0,
                    borderRadius: 8,
                    spacing: 4,
                    cutout: '82%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#e2e8f0',
                        padding: { top: 8, bottom: 8, left: 12, right: 12 },
                        cornerRadius: 8,
                        titleFont: { size: 12, family: 'Inter, system-ui, sans-serif', weight: '600' },
                        bodyFont: { size: 12, family: 'Inter, system-ui, sans-serif' },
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