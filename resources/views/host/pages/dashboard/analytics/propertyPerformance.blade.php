<div class="card border-0 rounded-0 bg-white">
    <div class="card-header bg-transparent border-0 pt-3 px-2">
        <span class="text-uppercase tracking-wider d-block mb-1" style="font-size: 11px; font-weight: 600; color: #64748b; letter-spacing: 0.05em;">Asset Insights</span>
        <h5 class="fw-bold text-dark mb-0" style="font-size: 1.1rem; color: #0f172a; letter-spacing: -0.02em;">Property Performance Split</h5>
    </div>

    <div class="card-body px-4 pb-4 pt-2">
        <div class="d-flex align-items-center justify-content-center gap-4">
            <div class="position-relative" style="height: 192px; width: 192px; flex-shrink: 0;">
                <canvas id="propertyPerformanceDoughnutChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const perfCtx = document.getElementById('propertyPerformanceDoughnutChart').getContext('2d');
    const perfPack = @json($propertyPerformancePackage) || { labels: ['Premium', 'Standard', 'Value'], data: [550000, 320000, 125000] };
    const totalValue = perfPack.data.reduce((a, b) => a + b, 0);

    const phpFormatter = new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        maximumFractionDigits: 0
    });

    const colorPalette = [
        '#0f172a',
        '#1e293b',
        '#334155',
        '#475569',
        '#64748b',
        '#94a3b8'
    ];

    const centerTextPlugin = {
        id: 'centerText',
        afterDraw(chart) {
            const { ctx, chartArea: { top, bottom, left, right, width, height } } = chart;
            ctx.save();
            
            const centerX = left + width / 2;
            const centerY = top + height / 2;

            ctx.font = '600 9px system-ui, -apple-system, sans-serif';
            ctx.fillStyle = '#64748b';
            ctx.textBaseline = 'middle';
            ctx.textAlign = 'center';
            ctx.fillText('TOTAL VALUE', centerX, centerY - 10);

            ctx.font = 'bold 15px system-ui, -apple-system, sans-serif';
            ctx.fillStyle = '#0f172a';
            ctx.fillText(phpFormatter.format(totalValue), centerX, centerY + 10);
            
            ctx.restore();
        }
    };

    window.propertyPerformanceChart = new Chart(perfCtx, {
        type: 'doughnut',
        data: {
            labels: perfPack.labels,
            datasets: [{
                data: perfPack.data,
                backgroundColor: colorPalette,
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: '#0f172a',
                    titleColor: '#94a3b8',
                    bodyColor: '#ffffff',
                    titleFont: { size: 10, weight: '500', family: 'system-ui, sans-serif' },
                    bodyFont: { size: 12, weight: '600', family: 'system-ui, sans-serif' },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.parsed || 0;
                            return `${label}: ${phpFormatter.format(value)}`;
                        }
                    }
                }
            }
        },
        plugins: [centerTextPlugin]
    });
});
</script>