<div class="card border border-light rounded-4 bg-white p-3 shadow-sm position-relative">
    <div class="card-header bg-transparent border-0 pt-2 px-2 pb-0">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <span class="text-uppercase d-block mb-1" style="font-size: 10px; font-weight: 700; color: #1e293b; letter-spacing: 0.08em;">Efficiency Tracker</span>
                <h5 class="fw-bold mb-0" style="font-size: 1.05rem; color: #0f172a; letter-spacing: -0.01em;">Occupancy Rates (Last 30 Days)</h5>
            </div>
            <button type="button" class="btn btn-sm btn-light border-0 px-3 py-1 rounded-pill text-dark fw-semibold d-flex align-items-center gap-1 shadow-none" style="font-size: 11px; background-color: #f1f5f9 !important;"  data-bs-toggle="modal" data-bs-target="#occupancyDetailsModal">
                <i class="bi bi-stack text-secondary"></i> View Details
            </button>
        </div>
    </div>

    <div class="card-body px-2 pb-2 pt-3">
        <div class="position-relative" style="height: 238px; width: 100%;">
            <canvas id="propertyOccupancyHorizontalChart"></canvas>
        </div>
    </div>
</div>

<div class="modal fade" id="occupancyDetailsModal" tabindex="-1" aria-labelledby="occupancyDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom px-4 py-3 bg-light">
                <div>
                    <span class="text-uppercase d-block mb-0" style="font-size: 9px; font-weight: 700; color: #64748b; letter-spacing: 0.08em;">Performance Metric</span>
                    <h6 class="modal-title fw-bold text-dark mb-0" id="occupancyDetailsModalLabel" style="font-size: 1rem; color: #0f172a;">30-Day Occupancy Breakdown</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light border border-light">
                            <span class="text-secondary d-block mb-1" style="font-size: 10px; font-weight: 600; text-transform: uppercase;">Average Rate</span>
                            <h4 id="modalAvgOccupancy" class="fw-bold text-dark mb-0" style="font-size: 1.25rem;">0%</h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light border border-light">
                            <span class="text-secondary d-block mb-1" style="font-size: 10px; font-weight: 600; text-transform: uppercase;">Peak Performer</span>
                            <h6 id="modalPeakAsset" class="fw-bold text-dark mb-0 text-truncate" style="font-size: 0.95rem; line-height: 1.4;">-</h6>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-column gap-2" id="occupancyMetricsList">
                </div>
            </div>
            <div class="modal-footer border-top bg-light px-4 py-3">
                <button type="button" class="btn btn-dark btn-sm px-4 rounded-pill fw-semibold" data-bs-dismiss="modal" style="font-size: 12px;">Close</button>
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
                        font: { size: 11, family: 'system-ui, sans-serif', weight: '500' },
                        padding: 8,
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
                        font: { size: 11, family: 'system-ui, sans-serif', weight: '500' },
                        padding: 12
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
                    padding: 12,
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

    const modalEl = document.getElementById('occupancyDetailsModal');
    modalEl.addEventListener('shown.bs.modal', function () {
        const rates = occupancyPack.rates || [];
        const labels = occupancyPack.labels || [];
        
        let total = rates.reduce((sum, val) => sum + val, 0);
        let avg = rates.length > 0 ? (total / rates.length).toFixed(1) : 0;
        
        document.getElementById('modalAvgOccupancy').textContent = avg + '%';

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
                <div class="p-3 rounded-3 bg-light border border-light">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-semibold text-dark" style="font-size: 13px;">${label}</span>
                        <span class="fw-bold text-dark font-monospace" style="font-size: 13px;">${rate}%</span>
                    </div>
                    <div class="progress" style="height: 5px; background-color: #e2e8f0;">
                        <div class="progress-bar bg-dark rounded-pill" role="progressbar" style="width: ${rate}%;" aria-valuenow="${rate}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            `;
            listContainer.insertAdjacentHTML('beforeend', itemHtml);
        });

        document.getElementById('modalPeakAsset').textContent = rates.length > 0 ? `${peakTitle} (${maxRate}%)` : 'No Data';
    });
});
</script>