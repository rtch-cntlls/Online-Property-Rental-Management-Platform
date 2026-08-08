document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('verificationTrendChart');
    if (!canvas) return;

    try {
        const ctx = canvas.getContext('2d');
        const months = JSON.parse(canvas.dataset.months || '[]');
        const verifiedTrend = JSON.parse(canvas.dataset.verifiedTrend || '[]');
        const unverifiedTrend = JSON.parse(canvas.dataset.unverifiedTrend || '[]');

        const verifiedGrad = ctx.createLinearGradient(0, 0, 0, 260);
        verifiedGrad.addColorStop(0, 'rgba(223, 81, 46, 0.18)');
        verifiedGrad.addColorStop(1, 'rgba(223, 81, 46, 0.0)');

        const unverifiedGrad = ctx.createLinearGradient(0, 0, 0, 260);
        unverifiedGrad.addColorStop(0, 'rgba(148, 163, 184, 0.12)');
        unverifiedGrad.addColorStop(1, 'rgba(148, 163, 184, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Verified Accounts',
                        data: verifiedTrend,
                        borderColor: '#df512e',
                        backgroundColor: verifiedGrad,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#df512e',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#df512e',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 2,
                        pointHitRadius: 16
                    },
                    {
                        label: 'Unverified Accounts',
                        data: unverifiedTrend,
                        borderColor: '#94a3b8',
                        backgroundColor: unverifiedGrad,
                        borderWidth: 2,
                        borderDash: [5, 5],
                        fill: true,
                        tension: 0.4,
                        pointRadius: 2,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#94a3b8',
                        pointBorderWidth: 1.5,
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#94a3b8',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 2,
                        pointHitRadius: 16
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 10,
                        bottom: 0,
                        left: 4,
                        right: 4
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#e2e8f0',
                        padding: { top: 8, bottom: 8, left: 12, right: 12 },
                        cornerRadius: 8,
                        titleFont: { size: 12, family: 'Inter, system-ui, sans-serif', weight: '600' },
                        bodyFont: { size: 12, family: 'Inter, system-ui, sans-serif' },
                        displayColors: true,
                        boxWidth: 8,
                        boxHeight: 8,
                        boxPadding: 4,
                        usePointStyle: true,
                        callbacks: {
                            label: (context) => ` ${context.dataset.label}: ${context.raw.toLocaleString()} accounts`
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
                            padding: 8 
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#f1f5f9', drawTicks: false },
                        ticks: {
                            color: '#94a3b8',
                            font: { size: 11, family: 'Inter, system-ui, sans-serif' },
                            padding: 10,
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
        console.error("Could not initialize Verification Trend Chart:", e);
    }
});