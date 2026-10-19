<div class="card border-0 rounded-4 bg-white shadow-sm">
    <div class="card-header chart-card-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 pt-4 px-4 pb-2">
        <div>
            <h5 class="fw-bold mb-0 chart-card-title">Earnings & Booking Volume</h5>
        </div>
        
        <div class="d-flex align-items-center gap-2">
            <div class="btn-group border rounded-4 p-1 bg-light time-range-group" role="group" aria-label="Time Range Filter">
                <button type="button" class="btn btn-sm border-0 fw-semibold px-3 text-secondary time-range-btn" onclick="updateChartRange('thirty_days', this)">30 Days</button>
                <button type="button" class="btn btn-sm border-0 fw-semibold px-3 active text-dark bg-white shadow-sm time-range-btn" onclick="updateChartRange('this_year', this)">This Year</button>
                <button type="button" class="btn btn-sm border-0 fw-semibold px-3 text-secondary time-range-btn" onclick="updateChartRange('last_year', this)">Last Year</button>
            </div>
        </div>
    </div>
    
    <div class="px-4 pb-2">
        <div class="row g-2 py-2 border-top border-bottom bg-light rounded-4 px-2 mx-0 my-2">
            <div class="col-4 border-end">
                <span class="text-secondary d-block metric-label">Total Payout</span>
                <span class="fw-bold text-dark font-monospace metric-value" id="stripTotalEarnings">₱0</span>
            </div>
            <div class="col-4 border-end px-3">
                <span class="text-secondary d-block metric-label">Confirmed</span>
                <span class="fw-bold text-success font-monospace metric-value" id="stripTotalConfirmed">0</span>
            </div>
            <div class="col-4 ps-3">
                <span class="text-secondary d-block metric-label">Pending</span>
                <span class="fw-bold text-warning font-monospace metric-value" id="stripTotalPending">0</span>
            </div>
        </div>
    </div>

    <div class="card-body px-4 pb-4 pt-2">
        <div class="table-responsive chart-scroll-wrapper px-3 px-sm-0">
            <div class="position-relative chart-canvas-container">
                <canvas id="combinedTrendsChart"></canvas>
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

    window.chartDataMatrix = @json($chartDataPackage) || {};

    const activeRange = 'this_year';
    const initialDataset = window.chartDataMatrix[activeRange] || {
        labels: [], earnings: [], confirmed: [], pending: []
    };

    window.revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: initialDataset.labels, 
            datasets: [
                {
                    label: 'Gross Payout',
                    data: initialDataset.earnings, 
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
                    data: initialDataset.confirmed,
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
                    data: initialDataset.pending,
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

    updateSummaryStrip(activeRange);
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
        window.revenueChart.data.labels = matrix.labels || [];
        window.revenueChart.data.datasets[0].data = matrix.earnings || [];
        window.revenueChart.data.datasets[1].data = matrix.confirmed || [];
        window.revenueChart.data.datasets[2].data = matrix.pending || [];
        window.revenueChart.update();

        updateSummaryStrip(range);
    }
}

function formatCurrencyCompact(value) {
    const num = Number(value) || 0;
    if (num >= 1000000) {
        return '₱' + (num / 1000000).toFixed(2).replace(/\.00$/, '') + 'M';
    }
    if (num >= 1000) {
        return '₱' + (num / 1000).toFixed(2).replace(/\.00$/, '') + 'K';
    }
    return '₱' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function updateSummaryStrip(range) {
    const matrix = window.chartDataMatrix[range];
    if (!matrix) return;

    let totalEarnings = (matrix.earnings || []).reduce((a, b) => Number(a) + Number(b), 0);
    let totalConfirmed = (matrix.confirmed || []).reduce((a, b) => Number(a) + Number(b), 0);
    let totalPending = (matrix.pending || []).reduce((a, b) => Number(a) + Number(b), 0);

    const stripTotalEarnings = document.getElementById('stripTotalEarnings');
    const stripTotalConfirmed = document.getElementById('stripTotalConfirmed');
    const stripTotalPending = document.getElementById('stripTotalPending');

    if (stripTotalEarnings) stripTotalEarnings.textContent = formatCurrencyCompact(totalEarnings);
    if (stripTotalConfirmed) stripTotalConfirmed.textContent = totalConfirmed.toLocaleString();
    if (stripTotalPending) stripTotalPending.textContent = totalPending.toLocaleString();
}
</script>