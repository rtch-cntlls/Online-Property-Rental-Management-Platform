<div class="card border-0 rounded-0 bg-white">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-1">
        <span class="text-uppercase tracking-wider d-block mb-1" style="font-size: 11px; font-weight: 600; color: #64748b; letter-spacing: 0.05em;">Efficiency Tracker</span>
        <h6 class="fw-bold text-dark mb-0">Occupancy Rates (Last 30 Days)</h6>
    </div>

    <div class="card-body px-4 pb-4 pt-2">
        <div class="position-relative" style="height: 227px; width: 100%;">
            <canvas id="propertyOccupancyHorizontalChart"></canvas>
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
                legend: {
                    display: false
                },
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
});
</script>