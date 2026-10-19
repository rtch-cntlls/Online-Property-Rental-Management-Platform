<div class="card rounded-4 bg-white p-4 shadow-sm">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between pb-3 mb-4 border-bottom gap-2">
        <div>
            <span class="text-uppercase d-block mb-1 font-monospace" style="font-size: 10px; font-weight: 700; color: #64748b; letter-spacing: 0.08em;">Operational Tracking</span>
            <h5 class="fw-bold mb-0" style="font-size: 1.1rem; color: #0f172a; letter-spacing: -0.01em;">6-Month Booking Status & Lifecycle</h5>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill fw-medium" style="font-size: 11px;">
                <i class="bi bi-calendar3 me-1"></i> Last 6 Months
            </span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-4">
            <div class="p-3 rounded-4 bg-light border border-light d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary d-block mb-1 text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 0.05em;">Total Volume</span>
                    <h4 id="statTotalBookings" class="fw-bold text-dark mb-0" style="font-size: 1.35rem;">0</h4>
                </div>
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-dark shadow-sm" style="width: 38px; height: 38px;">
                    <i class="bi bi-stack fs-6 text-slate"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="p-3 rounded-4 bg-light border border-light d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary d-block mb-1 text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 0.05em;">Avg Confirmed / Mo</span>
                    <h4 id="statAvgConfirmed" class="fw-bold text-dark mb-0" style="font-size: 1.35rem;">0</h4>
                </div>
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-dark shadow-sm" style="width: 38px; height: 38px;">
                    <i class="bi bi-check-circle-fill fs-6 text-dark"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="p-3 rounded-4 bg-light border border-light d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary d-block mb-1 text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 0.05em;">Conversion Rate</span>
                    <h4 id="statConversionRate" class="fw-bold text-dark mb-0" style="font-size: 1.35rem;">0%</h4>
                </div>
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-dark shadow-sm" style="width: 38px; height: 38px;">
                    <i class="bi bi-pie-chart-fill fs-6 text-secondary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-center">
        <div class="col-12 col-xl-7">
            <div class="p-3 bg-light rounded-4 border border-light">
                <div class="d-flex align-items-center justify-content-between mb-3 px-1">
                    <span class="fw-semibold text-dark" style="font-size: 12px;">Monthly Distribution</span>
                    <div class="d-flex align-items-center gap-3" style="font-size: 11px;">
                        <span class="d-inline-flex align-items-center text-secondary">
                            <span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background-color: #0f172a;"></span> Confirmed
                        </span>
                        <span class="d-inline-flex align-items-center text-secondary">
                            <span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background-color: #475569;"></span> Pending
                        </span>
                        <span class="d-inline-flex align-items-center text-secondary">
                            <span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background-color: #94a3b8;"></span> Cancelled
                        </span>
                    </div>
                </div>
                
                <div class="chart-scroll-wrapper">
                    <div class="chart-canvas-container">
                        <canvas id="bookingStatusStackedChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="border rounded-4 overflow-hidden bg-white">
                <div class="chart-scroll-wrapper" style="max-height: 350px;">
                    <div style="min-width: 450px; width: 100%;">
                        <table class="table table-borderless align-middle mb-0" style="font-size: 12px;">
                            <thead class="sticky-top bg-light border-bottom text-uppercase text-secondary" style="font-size: 9px; letter-spacing: 0.05em; z-index: 1;">
                                <tr>
                                    <th class="py-2 px-3">Period</th>
                                    <th class="py-2 text-end">Confirmed</th>
                                    <th class="py-2 text-end">Pending</th>
                                    <th class="py-2 text-end px-3">Cancelled</th>
                                </tr>
                            </thead>
                            <tbody id="statusTableBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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

    const labels = statusPack.labels || [];
    const confirmed = statusPack.confirmed || [];
    const pending = statusPack.pending || [];
    const cancelled = statusPack.cancelled || [];

    let totalConfirmed = confirmed.reduce((a, b) => a + b, 0);
    let totalPending = pending.reduce((a, b) => a + b, 0);
    let totalCancelled = cancelled.reduce((a, b) => a + b, 0);
    let grandTotal = totalConfirmed + totalPending + totalCancelled;

    let avgConfirmed = labels.length > 0 ? (totalConfirmed / labels.length).toFixed(1) : 0;
    let conversionRate = grandTotal > 0 ? ((totalConfirmed / grandTotal) * 100).toFixed(1) : 0;

    document.getElementById('statTotalBookings').textContent = grandTotal;
    document.getElementById('statAvgConfirmed').textContent = avgConfirmed;
    document.getElementById('statConversionRate').textContent = conversionRate + '%';

    const tableBody = document.getElementById('statusTableBody');
    tableBody.innerHTML = '';

    labels.forEach((label, index) => {
        let confVal = confirmed[index] || 0;
        let pendVal = pending[index] || 0;
        let cancVal = cancelled[index] || 0;

        let rowHtml = `
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td class="px-3 fw-semibold text-dark">${label}</td>
                <td class="text-end fw-bold text-dark font-monospace">${confVal}</td>
                <td class="text-end text-secondary font-monospace">${pendVal}</td>
                <td class="text-end px-3 text-muted font-monospace">${cancVal}</td>
            </tr>
        `;
        tableBody.insertAdjacentHTML('beforeend', rowHtml);
    });

    window.bookingStatusChart = new Chart(statusCtx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Confirmed',
                    data: confirmed,
                    backgroundColor: '#0f172a',
                    borderRadius: 4,
                    borderSkipped: false,
                    maxBarThickness: 28
                },
                {
                    label: 'Pending',
                    data: pending,
                    backgroundColor: '#475569',
                    borderRadius: 4,
                    borderSkipped: false,
                    maxBarThickness: 28
                },
                {
                    label: 'Cancelled / Declined',
                    data: cancelled,
                    backgroundColor: '#94a3b8',
                    borderRadius: 4,
                    borderSkipped: false,
                    maxBarThickness: 28
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            events: [],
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
                        padding: 6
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
                        padding: 8,
                        precision: 0
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: { enabled: false }
            }
        }
    });
});
</script>