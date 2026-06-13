<div class="card border-0 rounded-0 bg-white mb-2">
    <div class="card-header bg-transparent border-0 d-flex flex-row justify-content-between align-items-center">
        <div>
            <span class="text-uppercase tracking-wider d-block mb-1" style="font-size: 11px; font-weight: 600; color: #64748b; letter-spacing: 0.05em;">Operational Tracking</span>
            <h6 class="fw-bold text-dark mb-0">Booking Status Breakdown</h6>
        </div>
    </div>

    <div class="card-body px-4 pb-4 pt-2">
        <div class="position-relative" style="height: 240px; width: 100%;">
            <canvas id="bookingStatusStackedChart"></canvas>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const statusCtx = document.getElementById('bookingStatusStackedChart').getContext('2d');
    const statusPack = @json($statusDistributionPackage) || {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        confirmed: [45, 52, 60, 75, 82, 95],
        pending: [12, 15, 8, 20, 14, 10],
        cancelled: [5, 8, 4, 6, 9, 3]
    };

    window.bookingStatusChart = new Chart(statusCtx, {
        type: 'bar',
        data: {
            labels: statusPack.labels,
            datasets: [
                {
                    label: 'Confirmed',
                    data: statusPack.confirmed,
                    backgroundColor: '#0f172a',
                    borderRadius: 4,
                    borderSkipped: false,
                    maxBarThickness: 32
                },
                {
                    label: 'Pending',
                    data: statusPack.pending,
                    backgroundColor: '#475569',
                    borderRadius: 4,
                    borderSkipped: false,
                    maxBarThickness: 32
                },
                {
                    label: 'Cancelled / Declined',
                    data: statusPack.cancelled,
                    backgroundColor: '#94a3b8',
                    borderRadius: 4,
                    borderSkipped: false,
                    maxBarThickness: 32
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
                    stacked: true,
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: '#64748b',
                        font: { size: 11, family: 'system-ui, sans-serif', weight: '500' },
                        padding: 8
                    }
                },
                y: {
                    stacked: true,
                    border: { display: false },
                    grid: { 
                        color: '#f1f5f9',
                        drawTicks: false
                    },
                    ticks: {
                        color: '#64748b',
                        font: { size: 11, family: 'system-ui, sans-serif', weight: '500' },
                        padding: 12,
                        precision: 0
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'end',
                    labels: {
                        boxWidth: 6,
                        boxHeight: 6,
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
                        labelColor: function(context) {
                            return {
                                backgroundColor: context.dataset.backgroundColor,
                                borderColor: 'transparent',
                                borderRadius: 2
                            };
                        }
                    }
                }
            }
        }
    });
});
</script>