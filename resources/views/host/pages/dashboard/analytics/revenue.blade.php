<div class="card border-0 rounded-4 bg-white shadow-sm mb-4">
    <div class="card-header bg-transparent border-0 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 pt-4 px-4 pb-2">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge rounded-pill bg-light text-secondary border px-2 py-1" style="font-size: 10px; font-weight: 600; letter-spacing: 0.04em;">FINANCIAL & VOLUME</span>
            </div>
            <h5 class="fw-bold mb-0" style="font-size: 1.15rem; color: #0f172a; letter-spacing: -0.02em;">Earnings & Booking Volume</h5>
        </div>
        
        <div class="d-flex align-items-center gap-2">
            <div class="btn-group border rounded-3 p-1 bg-light" role="group" aria-label="Time Range Filter" style="border-color: #e2e8f0 !important;">
                <button type="button" class="btn btn-sm border-0 fw-semibold px-3 text-secondary" style="font-size: 0.75rem; border-radius: 6px; transition: all 0.2s ease;" onclick="updateChartRange('thirty_days', this)">30 Days</button>
                <button type="button" class="btn btn-sm border-0 fw-semibold px-3 active text-dark bg-white shadow-sm" style="font-size: 0.75rem; border-radius: 6px; transition: all 0.2s ease;" onclick="updateChartRange('this_year', this)">This Year</button>
                <button type="button" class="btn btn-sm border-0 fw-semibold px-3 text-secondary" style="font-size: 0.75rem; border-radius: 6px; transition: all 0.2s ease;" onclick="updateChartRange('last_year', this)">Last Year</button>
            </div>
            <button type="button" class="btn btn-sm btn-light border px-3 py-1 rounded-3 text-dark fw-semibold d-flex align-items-center gap-1 shadow-none" style="font-size: 11px; background-color: #ffffff !important; border-color: #e2e8f0 !important;" data-bs-toggle="modal" data-bs-target="#trendsDetailsModal">
                <i class="bi bi-graph-up text-secondary"></i> Details
            </button>
        </div>
    </div>
    <div class="px-4 pb-2">
        <div class="row g-2 py-2 border-top border-bottom bg-light rounded-3 px-2 mx-0 my-2">
            <div class="col-4 border-end">
                <span class="text-secondary d-block" style="font-size: 10px; font-weight: 600; text-transform: uppercase;">Total Payout</span>
                <span class="fw-bold text-dark font-monospace" id="stripTotalEarnings" style="font-size: 0.95rem;">₱0</span>
            </div>
            <div class="col-4 border-end px-3">
                <span class="text-secondary d-block" style="font-size: 10px; font-weight: 600; text-transform: uppercase;">Confirmed Bookings</span>
                <span class="fw-bold text-success font-monospace" id="stripTotalConfirmed" style="font-size: 0.95rem;">0</span>
            </div>
            <div class="col-4 ps-3">
                <span class="text-secondary d-block" style="font-size: 10px; font-weight: 600; text-transform: uppercase;">Pending Volume</span>
                <span class="fw-bold text-warning font-monospace" id="stripTotalPending" style="font-size: 0.95rem;">0</span>
            </div>
        </div>
    </div>

    <div class="card-body px-4 pb-4 pt-2">
        <div class="position-relative" style="height: 360px; width: 100%;">
            <canvas id="combinedTrendsChart"></canvas>
        </div>
    </div>
</div>
<div class="modal fade" id="trendsDetailsModal" tabindex="-1" aria-labelledby="trendsDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom px-4 py-3 bg-light">
                <div>
                    <span class="text-uppercase d-block mb-0" style="font-size: 9px; font-weight: 700; color: #64748b; letter-spacing: 0.08em;">Analytics Report</span>
                    <h6 class="modal-title fw-bold text-dark mb-0" id="trendsDetailsModalLabel" style="font-size: 1rem; color: #0f172a;">Earnings & Booking Matrix Deep Dive</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="table-responsive border rounded-3 overflow-hidden">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light text-uppercase text-secondary" style="font-size: 10px; letter-spacing: 0.05em;">
                            <tr>
                                <th class="py-2 px-3">Timeline</th>
                                <th class="py-2 text-end">Gross Payout</th>
                                <th class="py-2 text-end">Confirmed</th>
                                <th class="py-2 text-end px-3">Pending</th>
                            </tr>
                        </thead>
                        <tbody id="modalTrendsTableBody">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top bg-light px-4 py-3">
                <button type="button" class="btn btn-dark btn-sm px-4 rounded-pill fw-semibold" data-bs-dismiss="modal" style="font-size: 12px;">Close Report</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('combinedTrendsChart').getContext('2d');
    
    const revenueGradient = ctx.createLinearGradient(0, 0, 0, 260);
    revenueGradient.addColorStop(0, 'rgba(15, 23, 42, 0.08)');
    revenueGradient.addColorStop(1, 'rgba(15, 23, 42, 0.00)');

    window.chartDataMatrix = @json($chartDataPackage);

    window.revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: window.chartDataMatrix['this_year'].labels, 
            datasets: [
                {
                    label: 'Gross Payout',
                    data: window.chartDataMatrix['this_year'].earnings, 
                    borderColor: '#0f172a',
                    borderWidth: 2,
                    backgroundColor: revenueGradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#0f172a',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2,
                    yAxisID: 'y'
                },
                {
                    label: 'Confirmed Bookings',
                    data: window.chartDataMatrix['this_year'].confirmed,
                    borderColor: '#16a34a',
                    borderWidth: 2,
                    borderDash: [4, 4],
                    backgroundColor: 'transparent',
                    fill: false,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: '#16a34a',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2,
                    yAxisID: 'yCount'
                },
                {
                    label: 'Pending Requests',
                    data: window.chartDataMatrix['this_year'].pending,
                    borderColor: '#f59e0b',
                    borderWidth: 2,
                    borderDash: [4, 4],
                    backgroundColor: 'transparent',
                    fill: false,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: '#f59e0b',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2,
                    yAxisID: 'yCount'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index',
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: '#64748b',
                        font: { size: 11, family: 'system-ui, sans-serif', weight: '500' },
                        padding: 8
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    border: { display: false },
                    grid: { color: '#f1f5f9', drawTicks: false },
                    ticks: {
                        color: '#64748b',
                        font: { size: 11, family: 'system-ui, sans-serif', weight: '500' },
                        padding: 12,
                        callback: function(value) {
                            if (value >= 1000000) return '₱' + (value / 1000000).toFixed(1) + 'M';
                            if (value >= 1000) return '₱' + (value / 1000).toFixed(0) + 'K';
                            return '₱' + value;
                        }
                    }
                },
                yCount: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    border: { display: false },
                    grid: { drawOnChartArea: false },
                    ticks: {
                        color: '#64748b',
                        font: { size: 11, family: 'system-ui, sans-serif', weight: '500' },
                        padding: 12,
                        precision: 0,
                        callback: function(value) {
                            return value;
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'end',
                    labels: {
                        boxWidth: 8,
                        boxHeight: 8,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 16,
                        color: '#64748b',
                        font: { size: 11, family: 'system-ui, sans-serif', weight: '500' }
                    }
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#94a3b8',
                    bodyColor: '#ffffff',
                    titleFont: { size: 10, weight: '500', family: 'system-ui, sans-serif' },
                    bodyFont: { size: 12, weight: '600', family: 'system-ui, sans-serif' },
                    padding: 12,
                    boxPadding: 6,
                    cornerRadius: 8,
                    usePointStyle: true,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (context.datasetIndex === 0) {
                                let val = Number(context.parsed.y) || 0;
                                return label + ': ₱' + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                            }
                            return label + ': ' + context.parsed.y + ' units';
                        }
                    }
                }
            }
        }
    });

    updateSummaryStrip('this_year');

    const modalEl = document.getElementById('trendsDetailsModal');
    modalEl.addEventListener('shown.bs.modal', function () {
        populateModalData('this_year');
    });
});

function updateChartRange(range, element) {
    const buttons = element.parentElement.querySelectorAll('button');
    buttons.forEach(btn => {
        btn.classList.remove('active', 'bg-white', 'shadow-sm', 'text-dark');
        btn.classList.add('text-secondary');
    });
    element.classList.add('active', 'bg-white', 'shadow-sm', 'text-dark');
    element.classList.remove('text-secondary');

    if (window.revenueChart && window.chartDataMatrix[range]) {
        const matrix = window.chartDataMatrix[range];
        window.revenueChart.data.labels = matrix.labels;
        window.revenueChart.data.datasets[0].data = matrix.earnings;
        window.revenueChart.data.datasets[1].data = matrix.confirmed;
        window.revenueChart.data.datasets[2].data = matrix.pending;
        window.revenueChart.update();

        updateSummaryStrip(range);
        
        const modalEl = document.getElementById('trendsDetailsModal');
        if (modalEl.classList.contains('show')) {
            populateModalData(range);
        }
    }
}

function updateSummaryStrip(range) {
    const matrix = window.chartDataMatrix[range];
    if (!matrix) return;

    let totalEarnings = (matrix.earnings || []).reduce((a, b) => Number(a) + Number(b), 0);
    let totalConfirmed = (matrix.confirmed || []).reduce((a, b) => Number(a) + Number(b), 0);
    let totalPending = (matrix.pending || []).reduce((a, b) => Number(a) + Number(b), 0);

    document.getElementById('stripTotalEarnings').textContent = '₱' + totalEarnings.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('stripTotalConfirmed').textContent = totalConfirmed.toLocaleString();
    document.getElementById('stripTotalPending').textContent = totalPending.toLocaleString();
}

function populateModalData(range) {
    const matrix = window.chartDataMatrix[range];
    if (!matrix) return;

    const labels = matrix.labels || [];
    const earnings = matrix.earnings || [];
    const confirmed = matrix.confirmed || [];
    const pending = matrix.pending || [];

    let tableBody = document.getElementById('modalTrendsTableBody');
    tableBody.innerHTML = '';

    labels.forEach((label, index) => {
        let earnVal = Number(earnings[index]) || 0;
        let confVal = Number(confirmed[index]) || 0;
        let pendVal = Number(pending[index]) || 0;

        let rowHtml = `
            <tr>
                <td class="px-3 fw-semibold text-dark">${label}</td>
                <td class="text-end fw-bold text-dark font-monospace">₱${earnVal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                <td class="text-end text-success font-monospace">${confVal.toLocaleString()}</td>
                <td class="text-end px-3 text-warning font-monospace">${pendVal.toLocaleString()}</td>
            </tr>
        `;
        tableBody.insertAdjacentHTML('beforeend', rowHtml);
    });
}
</script>