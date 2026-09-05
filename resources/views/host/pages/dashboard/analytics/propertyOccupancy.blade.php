<div class="card border border-light rounded-3 bg-white p-3 shadow-sm position-relative">
    <div class="card-header bg-white border-0 pt-2 px-2 pb-1 d-flex align-items-center justify-content-between">
        <div>
            <h5 class="fw-bold mb-0" style="font-size: 1.05rem; color: #0f172a; letter-spacing: -0.01em;">Occupancy Rates (Last 30 Days)</h5>
        </div>
        <span class="badge bg-slate-100 text-dark fw-semibold px-2 py-1 rounded-pill" style="font-size: 10px; background-color: #f1f5f9; color: #334155;">
            <i class="bi bi-clock-history me-1"></i>30-Day Window
        </span>
    </div>

    <div class="card-body">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="position-relative" style="height: 250px; width: 100%;">
                    <canvas id="propertyOccupancyHorizontalChart"></canvas>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="p-3 p-3-md rounded-3 bg-light border border-light">
                            <span class="text-secondary d-block mb-1" style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Average Rate</span>
                            <h4 id="inlineAvgOccupancy" class="fw-bold text-dark mb-0" style="font-size: 1.25rem;">0%</h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 p-3-md rounded-3 bg-light border border-light">
                            <span class="text-secondary d-block mb-1" style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Peak Performer</span>
                            <h6 id="inlinePeakAsset" class="fw-bold text-dark mb-0 text-truncate" style="font-size: 0.9rem; line-height: 1.4;">-</h6>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column gap-2 overflow-auto pe-1" id="occupancyMetricsList" style="max-height: 180px;">>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const occupancyCtx = document.getElementById('propertyOccupancyHorizontalChart').getContext('2d');
    const occupancyPack = @json($occupancyRatePackage) || { labels: [], rates: [] };

    window.propertyOccupancyChart = new Chart(occupancyCtx, {
        type: 'bar',
        data: {
            labels: occupancyPack.labels,
            datasets: [{
                label: 'Occupancy Rate',
                data: occupancyPack.rates,
                backgroundColor: '#0f172a',
                borderRadius: 4,
                borderSkipped: false,
                maxBarThickness: 16
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    border: { display: false },
                    grid: { 
                        color: '#f1f5f9',
                        drawTicks: false
                    },
                    min: 0,
                    max: 100,
                    ticks: {
                        color: '#64748b',
                        font: { size: 10, family: 'system-ui, sans-serif', weight: '500' },
                        padding: 6,
                        stepSize: 25,
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                },
                y: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: '#0f172a',
                        font: { size: 10, family: 'system-ui, sans-serif', weight: '500' },
                        padding: 8
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#94a3b8',
                    bodyColor: '#ffffff',
                    titleFont: { size: 10, weight: '500', family: 'system-ui, sans-serif' },
                    bodyFont: { size: 12, weight: '600', family: 'system-ui, sans-serif' },
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Occupancy: ' + context.parsed.x + '%';
                        }
                    }
                }
            }
        }
    });

    const rates = occupancyPack.rates || [];
    const labels = occupancyPack.labels || [];
    
    let total = rates.reduce((sum, val) => sum + val, 0);
    let avg = rates.length > 0 ? (total / rates.length).toFixed(1) : 0;
    
    document.getElementById('inlineAvgOccupancy').textContent = avg + '%';

    let maxRate = -1;
    let peakTitle = 'None';
    let listContainer = document.getElementById('occupancyMetricsList');
    listContainer.innerHTML = '';

    labels.forEach((label, index) => {
        let rate = rates[index] || 0;
        if (rate > maxRate) {
            maxRate = rate;
            peakTitle = label;
        }
        let itemHtml = `
            <div class="p-2 rounded-3 bg-light border border-light">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-semibold text-dark text-truncate me-2" style="font-size: 11px;">${label}</span>
                    <span class="fw-bold text-dark font-monospace" style="font-size: 11px;">${rate}%</span>
                </div>
                <div class="progress" style="height: 4px; background-color: #e2e8f0;">
                    <div class="progress-bar bg-dark rounded-pill" role="progressbar" style="width: ${rate}%;" aria-valuenow="${rate}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        `;
        listContainer.insertAdjacentHTML('beforeend', itemHtml);
    });

    document.getElementById('inlinePeakAsset').textContent = rates.length > 0 ? `${peakTitle} (${maxRate}%)` : 'No Data';
});
</script>