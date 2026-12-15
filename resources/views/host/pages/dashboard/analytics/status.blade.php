@php
    $statusDefault = [
        'labels'    => [],
        'confirmed' => [],
        'pending'   => [],
        'cancelled' => [],
    ];

    $statusSource = isset($statusDistributionPackage) && is_array($statusDistributionPackage)
        ? $statusDistributionPackage
        : $statusDefault;

    $rawLabels = array_values($statusSource['labels'] ?? []);
    $rawConfirmed = array_values($statusSource['confirmed'] ?? []);
    $rawPending = array_values($statusSource['pending'] ?? []);
    $rawCancelled = array_values($statusSource['cancelled'] ?? []);

    $maxLen = max(count($rawLabels), count($rawConfirmed), count($rawPending), count($rawCancelled));
    $cleanLabels = [];
    $cleanConfirmed = [];
    $cleanPending = [];
    $cleanCancelled = [];

    for ($i = 0; $i < $maxLen; $i++) {
        $lbl = trim((string) ($rawLabels[$i] ?? ''));
        if ($lbl === '') {
            continue;
        }
        $cleanLabels[] = $lbl;
        $cleanConfirmed[] = max(0, (int) ($rawConfirmed[$i] ?? 0));
        $cleanPending[] = max(0, (int) ($rawPending[$i] ?? 0));
        $cleanCancelled[] = max(0, (int) ($rawCancelled[$i] ?? 0));
    }

    $statusPayload = [
        'labels'    => $cleanLabels,
        'confirmed' => $cleanConfirmed,
        'pending'   => $cleanPending,
        'cancelled' => $cleanCancelled,
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/host/status-chart.css') }}">
@endpush

<section class="host-status-card rounded-3 bg-white border border-light shadow-sm p-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pb-3 mb-4 border-bottom border-light host-status-header">
        <div>
            <span class="host-eyebrow text-uppercase fw-bold d-block">
                Operational Tracking
            </span>
            <h3 class="host-section-title fw-bold mb-0">
                6-Month Booking Status &amp; Lifecycle
            </h3>
        </div>

        <span class="host-status-pill rounded-pill border border-light fw-semibold d-inline-flex align-items-center gap-2 align-self-start align-self-sm-center">
            <i class="bi bi-calendar3"></i>
            <span>Last 6 Months</span>
        </span>
    </div>

    <!-- Summary Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-4">
            <div class="host-status-kpi rounded-3 border border-light p-3 d-flex align-items-center justify-content-between gap-2 h-100">
                <div>
                    <span class="host-status-kpi-label text-uppercase fw-bold d-block">
                        Total Volume
                    </span>
                    <div id="statTotalBookings" class="host-status-kpi-value fw-bold ">
                        0
                    </div>
                </div>
                <span class="host-status-kpi-icon rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-stack"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-4">
            <div class="host-status-kpi rounded-3 border border-light p-3 d-flex align-items-center justify-content-between gap-2 h-100">
                <div>
                    <span class="host-status-kpi-label text-uppercase fw-bold d-block">
                        Avg Confirmed / Mo
                    </span>
                    <div id="statAvgConfirmed" class="host-status-kpi-value host-confirmed-text fw-bold ">
                        0
                    </div>
                </div>
                <span class="host-status-kpi-icon host-confirmed-icon rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-check-circle"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-4">
            <div class="host-status-kpi rounded-3 border border-light p-3 d-flex align-items-center justify-content-between gap-2 h-100">
                <div>
                    <span class="host-status-kpi-label text-uppercase fw-bold d-block">
                        Conversion Rate
                    </span>
                    <div id="statConversionRate" class="host-status-kpi-value fw-bold ">
                        0.0%
                    </div>
                </div>
                <span class="host-status-kpi-icon rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-pie-chart"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Stacked Chart & Period Breakdown Table -->
    <div class="row g-4 align-items-stretch">
        <div class="col-12 col-xl-7">
            <div class="host-status-chart-panel rounded-3 border border-light p-3 h-100 d-flex flex-column">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
                    <span class="host-status-panel-title fw-semibold">
                        Monthly Distribution
                    </span>
                    <div class="d-flex flex-wrap align-items-center gap-3 host-status-legend">
                        <span class="d-inline-flex align-items-center gap-1">
                            <span class="host-status-dot host-dot-confirmed"></span>
                            <span>Confirmed</span>
                        </span>
                        <span class="d-inline-flex align-items-center gap-1">
                            <span class="host-status-dot host-dot-pending"></span>
                            <span>Pending</span>
                        </span>
                        <span class="d-inline-flex align-items-center gap-1">
                            <span class="host-status-dot host-dot-cancelled"></span>
                            <span>Cancelled</span>
                        </span>
                    </div>
                </div>

                <div class="table-responsive host-status-scroll flex-grow-1">
                    <div class="host-status-canvas-wrap position-relative">
                        <canvas id="bookingStatusStackedChart"
                                aria-label="6-month booking status stacked bar chart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="table-responsive host-status-table-wrap rounded-3 border border-light bg-white h-100">
                <table class="table host-status-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Period</th>
                            <th class="text-end">Confirmed</th>
                            <th class="text-end">Pending</th>
                            <th class="pe-3 text-end">Cancelled</th>
                        </tr>
                    </thead>
                    <tbody id="statusTableBody">
                        @if(count($cleanLabels) === 0)
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="host-status-empty">
                                        <i class="bi bi-bar-chart-steps d-block mb-1"></i>
                                        <span class="fw-semibold d-block">No booking history yet</span>
                                        <small>Monthly status counts appear as reservations arrive.</small>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script type="application/json" id="bookingStatusData">
    {!! json_encode($statusPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script src="{{ asset('script/host/dashboard/booking-status.js') }}"></script>