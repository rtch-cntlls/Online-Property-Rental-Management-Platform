<div class="card border border-light rounded-4 bg-white p-3 shadow-sm position-relative property-perf-card" style="cursor: pointer; transition: all 0.2s ease-in-out;" data-bs-toggle="modal" data-bs-target="#propertyPerformanceModal" id="perfCardContainer">
    <div class="card-hover-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center rounded-4" style="background: rgba(15, 23, 42, 0.086); backdrop-filter: blur(1px); opacity: 0; transition: opacity 0.2s ease-in-out; z-index: 10;">
        <span class="badge bg-white text-dark px-3 py-2 rounded-pill shadow-sm fw-bold" style="font-size: 12px; letter-spacing: 0.03em;">
            <i class="bi bi-search me-1 text-primary"></i> View Details
        </span>
    </div>

    <div class="card-header bg-transparent border-0 pt-2 px-2 pb-0">
        <div class="">
            <div>
                <span class="text-uppercase d-block mb-1" style="font-size: 10px; font-weight: 700; color: #1e293b; letter-spacing: 0.08em;">Asset Insights</span>
                <h5 class="fw-bold mb-0" style="font-size: 1.05rem; color: #0f172a; letter-spacing: -0.01em;">Property Performance Split</h5>
            </div>
        </div>
    </div>

    <div class="card-body px-2 pb-2 pt-3">
        <div class="d-flex align-items-center justify-content-center">
            <div class="position-relative" style="height: 182px; width: 180px; flex-shrink: 0;">
                <canvas id="propertyPerformanceDoughnutChart"></canvas>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="propertyPerformanceModal" tabindex="-1" aria-labelledby="propertyPerformanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header border-0 bg-light px-4 py-3">
                <div>
                    <span class="text-uppercase" style="font-size: 10px; font-weight: 700; color: #1e293b; letter-spacing: 0.08em;">Detailed Asset Analytics</span>
                    <h5 class="modal-title fw-bold text-dark" id="propertyPerformanceModalLabel" style="color: #0f172a;">Property Revenue Breakdown & Insights</h5>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="row align-items-center mb-4">
                    <div class="col-md-5 text-center border-end">
                        <div class="position-relative d-inline-block" style="height: 200px; width: 200px;">
                            <canvas id="modalPropertyDoughnutChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-7 ps-md-4">
                        <div class="p-3 rounded-3 bg-light border border-light">
                            <h6 class="fw-bold text-dark mb-2" style="font-size: 0.95rem;">
                                <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Admin Performance Summary
                            </h6>
                            <p class="text-muted mb-2" style="font-size: 0.85rem; line-height: 1.5;">
                                This breakdown aggregates the lifetime confirmed and approved revenue across all your active listings. Use these metrics to determine high-yield assets vs underperforming properties.
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                <span class="text-secondary" style="font-size: 12px;">Top Earning Asset:</span>
                                <span id="modalTopAsset" class="fw-bold text-dark" style="font-size: 12px;">-</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light text-uppercase text-secondary" style="font-size: 10px; letter-spacing: 0.05em;">
                            <tr>
                                <th class="py-2 px-3">Property Title</th>
                                <th class="py-2 text-end">Revenue Share</th>
                                <th class="py-2 text-end px-3">Contribution</th>
                            </tr>
                        </thead>
                        <tbody id="modalPerformanceTableBody">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light px-4 py-3">
                <button type="button" class="btn btn-dark btn-sm px-4 rounded-pill" data-bs-dismiss="modal" style="font-size: 12px; font-weight: 600;">Close Report</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const perfCtx = document.getElementById('propertyPerformanceDoughnutChart').getContext('2d');
    const modalCtx = document.getElementById('modalPropertyDoughnutChart').getContext('2d');
    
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
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    enabled: true,
                    backgroundColor: '#0f172a',
                    titleColor: '#94a3b8',
                    bodyColor: '#ffffff',
                    titleFont: { size: 10, weight: '600' },
                    bodyFont: { size: 12, weight: '700' },
                    padding: 12,
                    cornerRadius: 6,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return `${context.label || ''}: ${phpFormatter.format(context.parsed || 0)}`;
                        }
                    }
                }
            }
        },
        plugins: [centerTextConfig(phpFormatter, totalValue)]
    });

    const modalElement = document.getElementById('propertyPerformanceModal');
    modalElement.addEventListener('shown.bs.modal', function () {
        if (!window.modalChartInstance) {
            window.modalChartInstance = new Chart(modalCtx, {
                type: 'doughnut',
                data: {
                    labels: perfPack.labels,
                    datasets: [{
                        data: perfPack.data,
                        backgroundColor: colorPalette,
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '78%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: true,
                            backgroundColor: '#0f172a',
                            titleColor: '#94a3b8',
                            bodyColor: '#ffffff',
                            padding: 12,
                            cornerRadius: 6,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return `${context.label || ''}: ${phpFormatter.format(context.parsed || 0)}`;
                                }
                            }
                        }
                    }
                },
                plugins: [centerTextConfig(phpFormatter, totalValue)]
            });

            const tableBody = document.getElementById('modalPerformanceTableBody');
            tableBody.innerHTML = '';
            
            let maxVal = -1;
            let topAssetTitle = 'None';

            perfPack.labels.forEach((label, index) => {
                let val = perfPack.data[index] || 0;
                let percentage = totalValue > 0 ? ((val / totalValue) * 100).toFixed(1) : 0;
                
                if (val > maxVal) {
                    maxVal = val;
                    topAssetTitle = label;
                }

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

            document.getElementById('modalTopAsset').textContent = `${topAssetTitle} (${phpFormatter.format(maxVal)})`;
        }
    });
});
</script>