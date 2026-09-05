<div class="card border border-light rounded-3 bg-white p-3 shadow-sm position-relative">
    <div class="card-header bg-white border-0 pt-2 px-2 pb-0">
        <h5 class="fw-bold mb-0" style="font-size: 1.05rem; color: #0f172a; letter-spacing: -0.01em;">Property Performance Split</h5>
    </div>

    <div class="card-body px-2 pb-2 pt-3">
        <div class="d-flex align-items-center justify-content-center mb-4">
            <div class="position-relative" style="height: 182px; width: 180px; flex-shrink: 0;">
                <canvas id="propertyPerformanceDoughnutChart"></canvas>
            </div>
        </div>

        <div class="p-3 rounded-3 bg-light border border-light mb-3">
            <h6 class="fw-bold text-dark mb-2" style="font-size: 0.95rem;">
                <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Performance Summary
            </h6>
            <p class="text-muted mb-2" style="font-size: 0.85rem; line-height: 1.5;">
                This breakdown aggregates the lifetime confirmed and approved revenue across all your active listings. Use these metrics to determine high-yield assets vs underperforming properties.
            </p>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                <span class="text-secondary" style="font-size: 12px;">Top Earning Asset:</span>
                <span id="topAssetSummary" class="fw-bold text-dark" style="font-size: 12px;">-</span>
            </div>
        </div>

        <div class="table-responsive" style="height: 238px; overflow-y: auto;">
            <table class="table align-middle mb-0" style="font-size: 13px;">
                <thead class="table-light text-uppercase text-secondary" style="font-size: 10px; letter-spacing: 0.05em;">
                    <tr>
                        <th class="py-2 px-3">Property Title</th>
                        <th class="py-2 text-end">Revenue Share</th>
                        <th class="py-2 text-end px-3">Contribution</th>
                    </tr>
                </thead>
                <tbody id="performanceTableBody">
                </tbody>
            </table>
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
        '#020617',
        '#0f172a',
        '#1e293b',
        '#334155',
        '#475569',
        '#64748b'
    ];

    const centerTextConfig = (valFormatter, valTotal) => ({
        id: 'centerText',
        afterDraw(chart) {
            const { ctx, chartArea: { top, bottom, left, right, width, height } } = chart;
            ctx.save();
            const centerX = left + width / 2;
            const centerY = top + height / 2;

            ctx.font = '700 9px system-ui, -apple-system, sans-serif';
            ctx.fillStyle = '#64748b';
            ctx.textBaseline = 'middle';
            ctx.textAlign = 'center';
            ctx.fillText('TOTAL VALUE', centerX, centerY - 10);

            ctx.font = '800 14px system-ui, -apple-system, sans-serif';
            ctx.fillStyle = '#0f172a';
            ctx.fillText(valFormatter.format(valTotal), centerX, centerY + 10);
            ctx.restore();
        }
    });

    new Chart(perfCtx, {
        type: 'doughnut',
        data: {
            labels: perfPack.labels,
            datasets: [{
                data: perfPack.data,
                backgroundColor: colorPalette,
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverOffset: 0
            }]
        },
        options: {
            events: [],
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { display: false },
                tooltip: { enabled: false }
            }
        },
        plugins: [centerTextConfig(phpFormatter, totalValue)]
    });

    const tableBody = document.getElementById('performanceTableBody');
    tableBody.innerHTML = '';
    
    let maxVal = -1;
    let topAssetTitle = 'None';

    perfPack.labels.forEach((label, index) => {
        let val = perfPack.data[index] || 0;
        if (val > maxVal) {
            maxVal = val;
            topAssetTitle = label;
        }
    });

    perfPack.labels.slice(0, 3).forEach((label, index) => {
        let val = perfPack.data[index] || 0;
        let percentage = totalValue > 0 ? ((val / totalValue) * 100).toFixed(1) : 0;

        let row = `
            <tr>
                <td class="px-3 fw-semibold text-dark">
                    <span class="d-inline-block rounded-circle me-2" style="width: 8px; height: 8px; background-color: ${colorPalette[index % colorPalette.length]}"></span>
                    ${label}
                </td>
                <td class="text-end fw-bold text-dark">${phpFormatter.format(val)}</td>
                <td class="text-end px-3 text-secondary font-monospace">${percentage}%</td>
            </tr>
        `;
        tableBody.insertAdjacentHTML('beforeend', row);
    });

    document.getElementById('topAssetSummary').textContent = maxVal > 0 ? `${topAssetTitle} (${phpFormatter.format(maxVal)})` : '-';
});
</script>