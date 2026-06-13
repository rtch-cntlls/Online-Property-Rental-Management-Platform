<div class="card border-0 rounded-4 bg-white mb-4 shadow-sm" style="box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);">
    <div class="card-header bg-transparent border-0 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 pt-4 px-4 pb-1">
        <div>
            <span class="text-uppercase tracking-wider d-block mb-1" style="font-size: 11px; font-weight: 600; color: #64748b; letter-spacing: 0.05em;">Performance Trends</span>
            <h5 class="fw-bold text-dark mb-0" style="font-size: 1.1rem; color: #0f172a; letter-spacing: -0.02em;">Earnings & Booking Volume</h5>
        </div>
        
        <div class="btn-group border rounded-3 p-1" role="group" aria-label="Time Range Filter" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
            <button type="button" class="btn btn-sm border-0 fw-semibold px-3 text-muted" style="font-size: 0.75rem; border-radius: 6px; transition: all 0.2s ease; line-height: 1.5;" onclick="updateChartRange('thirty_days', this)">Last 30 Days</button>
            <button type="button" class="btn btn-sm border-0 fw-semibold px-3 active text-dark bg-white shadow-sm" style="font-size: 0.75rem; border-radius: 6px; transition: all 0.2s ease; line-height: 1.5; color: #0f172a !important;" onclick="updateChartRange('this_year', this)">This Year</button>
            <button type="button" class="btn btn-sm border-0 fw-semibold px-3 text-muted" style="font-size: 0.75rem; border-radius: 6px; transition: all 0.2s ease; line-height: 1.5;" onclick="updateChartRange('last_year', this)">Last Year</button>
        </div>
    </div>

    <div class="card-body px-4 pb-4 pt-2">
        <div class="position-relative" style="height: 260px; width: 100%;">
            <canvas id="combinedTrendsChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('combinedTrendsChart').getContext('2d');
    
    const revenueGradient = ctx.createLinearGradient(0, 0, 0, 260);
    revenueGradient.addColorStop(0, 'rgba(15, 23, 42, 0.06)');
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
                    borderWidth: 2.5,
                    backgroundColor: revenueGradient,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    yAxisID: 'y'
                },
                {
                    label: 'Confirmed Bookings',
                    data: window.chartDataMatrix['this_year'].confirmed,
                    borderColor: '#16a34a',
                    borderWidth: 1.5,
                    borderDash: [4, 4],
                    backgroundColor: 'transparent',
                    fill: false,
                    tension: 0.35,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    yAxisID: 'yCount'
                },
                {
                    label: 'Pending Requests',
                    data: window.chartDataMatrix['this_year'].pending,
                    borderColor: '#ea580c',
                    borderWidth: 1.5,
                    borderDash: [4, 4],
                    backgroundColor: 'transparent',
                    fill: false,
                    tension: 0.35,
                    pointRadius: 0,
                    pointHoverRadius: 4,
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
                            return value + ' qty';
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'start',
                    labels: {
                        boxWidth: 8,
                        boxHeight: 2,
                        padding: 15,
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
                                return label + ': ₱' + context.parsed.y.toLocaleString();
                            }
                            return label + ': ' + context.parsed.y + ' bookings';
                        }
                    }
                }
            }
        }
    });
});

function updateChartRange(range, element) {
    const buttons = element.parentElement.querySelectorAll('button');
    buttons.forEach(btn => {
        btn.classList.remove('active', 'bg-white', 'shadow-sm', 'text-dark');
        btn.classList.add('text-muted');
        btn.style.color = '#64748b';
    });
    element.classList.add('active', 'bg-white', 'shadow-sm', 'text-dark');
    element.classList.remove('text-muted');
    element.style.color = '#0f172a';

    if (window.revenueChart && window.chartDataMatrix[range]) {
        const matrix = window.chartDataMatrix[range];
        window.revenueChart.data.labels = matrix.labels;
        window.revenueChart.data.datasets[0].data = matrix.earnings;
        window.revenueChart.data.datasets[1].data = matrix.confirmed;
        window.revenueChart.data.datasets[2].data = matrix.pending;
        window.revenueChart.update();
    }
}
</script>