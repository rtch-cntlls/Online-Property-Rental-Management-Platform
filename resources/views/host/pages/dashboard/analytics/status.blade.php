<div class="card border border-light rounded-4 bg-white p-3 shadow-sm mb-2">
    <div class="card-header bg-transparent border-0 pt-2 px-2 pb-0">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <span class="text-uppercase d-block mb-1" style="font-size: 10px; font-weight: 700; color: #1e293b; letter-spacing: 0.08em;">Operational Tracking</span>
                <h5 class="fw-bold mb-0" style="font-size: 1.05rem; color: #0f172a; letter-spacing: -0.01em;">Booking Status Breakdown</h5>
            </div>
            <button type="button" class="btn btn-sm btn-light border-0 px-3 py-1 rounded-pill text-dark fw-semibold d-flex align-items-center gap-1 shadow-none" style="font-size: 11px; background-color: #f1f5f9 !important;" data-bs-toggle="modal" data-bs-target="#bookingStatusDetailsModal">
                <i class="bi bi-stack text-secondary"></i> View Details
            </button>
        </div>
    </div>

    <div class="card-body px-2 pb-2 pt-3">
        <div class="position-relative" style="height: 240px; width: 100%;">
            <canvas id="bookingStatusStackedChart"></canvas>
        </div>
    </div>
</div>

<div class="modal fade" id="bookingStatusDetailsModal" tabindex="-1" aria-labelledby="bookingStatusDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom px-4 py-3 bg-light">
                <div>
                    <span class="text-uppercase d-block mb-0" style="font-size: 9px; font-weight: 700; color: #64748b; letter-spacing: 0.08em;">Operational Metrics</span>
                    <h6 class="modal-title fw-bold text-dark mb-0" id="bookingStatusDetailsModalLabel" style="font-size: 1rem; color: #0f172a;">6-Month Booking Lifecycle & Status Breakdown</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="row g-2 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-light border border-light">
                            <span class="text-secondary d-block mb-1" style="font-size: 10px; font-weight: 600; text-transform: uppercase;">Total Volume</span>
                            <h4 id="modalTotalBookings" class="fw-bold text-dark mb-0" style="font-size: 1.25rem;">0</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-light border border-light">
                            <span class="text-secondary d-block mb-1" style="font-size: 10px; font-weight: 600; text-transform: uppercase;">Avg Confirmed / Mo</span>
                            <h4 id="modalAvgConfirmed" class="fw-bold text-dark mb-0" style="font-size: 1.25rem;">0</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-light border border-light">
                            <span class="text-secondary d-block mb-1" style="font-size: 10px; font-weight: 600; text-transform: uppercase;">Overall Conversion</span>
                            <h4 id="modalConversionRate" class="fw-bold text-dark mb-0" style="font-size: 1.25rem;">0%</h4>
                        </div>
                    </div>
                </div>

                <div class="table-responsive border rounded-3 overflow-hidden">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light text-uppercase text-secondary" style="font-size: 10px; letter-spacing: 0.05em;">
                            <tr>
                                <th class="py-2 px-3">Period / Month</th>
                                <th class="py-2 text-end">Confirmed</th>
                                <th class="py-2 text-end">Pending</th>
                                <th class="py-2 text-end px-3">Cancelled</th>
                            </tr>
                        </thead>
                        <tbody id="modalStatusTableBody">
                            <!-- Injected dynamically via JS -->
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

    const modalEl = document.getElementById('bookingStatusDetailsModal');
    modalEl.addEventListener('shown.bs.modal', function () {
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

        document.getElementById('modalTotalBookings').textContent = grandTotal;
        document.getElementById('modalAvgConfirmed').textContent = avgConfirmed;
        document.getElementById('modalConversionRate').textContent = conversionRate + '%';

        let tableBody = document.getElementById('modalStatusTableBody');
        tableBody.innerHTML = '';

        labels.forEach((label, index) => {
            let confVal = confirmed[index] || 0;
            let pendVal = pending[index] || 0;
            let cancVal = cancelled[index] || 0;

            let rowHtml = `
                <tr>
                    <td class="px-3 fw-semibold text-dark">${label}</td>
                    <td class="text-end fw-bold text-dark font-monospace">${confVal}</td>
                    <td class="text-end text-secondary font-monospace">${pendVal}</td>
                    <td class="text-end px-3 text-muted font-monospace">${cancVal}</td>
                </tr>
            `;
            tableBody.insertAdjacentHTML('beforeend', rowHtml);
        });
    });
});
</script>