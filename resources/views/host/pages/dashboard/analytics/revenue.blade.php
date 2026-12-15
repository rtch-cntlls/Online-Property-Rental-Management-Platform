@php
    $emptySeries = [
        'labels'    => [],
        'earnings'  => [],
        'confirmed' => [],
        'pending'   => [],
    ];

    $rawMatrix = isset($chartDataPackage) && is_array($chartDataPackage)
        ? $chartDataPackage
        : [];

    $normalizedMatrix = [];
    foreach (['thirty_days', 'this_year', 'last_year'] as $rangeKey) {
        $entry = isset($rawMatrix[$rangeKey]) && is_array($rawMatrix[$rangeKey])
            ? $rawMatrix[$rangeKey]
            : $emptySeries;

        $normalizedMatrix[$rangeKey] = [
            'labels'    => array_values($entry['labels'] ?? []),
            'earnings'  => array_map(static fn($v) => (float) $v, array_values($entry['earnings'] ?? [])),
            'confirmed' => array_map(static fn($v) => (int) $v, array_values($entry['confirmed'] ?? [])),
            'pending'   => array_map(static fn($v) => (int) $v, array_values($entry['pending'] ?? [])),
        ];
    }
@endphp

<section class="host-rev-card rounded-3 bg-white border border-light shadow-sm p-4">
    <!-- Header & Range Switcher -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pb-3 mb-3 border-bottom border-light host-rev-header">
        <div>
            <span class="host-eyebrow text-uppercase fw-bold d-block">
                Financial &amp; Booking Trends
            </span>
            <h3 class="host-section-title fw-bold mb-0">
                Earnings &amp; Booking Volume
            </h3>
        </div>

        <div class="host-range-group rounded-3 border border-light p-1 d-inline-flex align-items-center gap-1"
             role="group"
             aria-label="Chart time range">
            <button type="button"
                    class="btn host-range-btn btn-sm rounded-2 fw-semibold px-3"
                    data-range="thirty_days">
                30 Days
            </button>
            <button type="button"
                    class="btn host-range-btn btn-sm rounded-2 fw-semibold px-3 is-active"
                    data-range="this_year">
                This Year
            </button>
            <button type="button"
                    class="btn host-range-btn btn-sm rounded-2 fw-semibold px-3"
                    data-range="last_year">
                Last Year
            </button>
        </div>
    </div>

    <!-- Summary KPI Strip -->
    <div class="row g-2 host-rev-strip rounded-3 border border-light p-3 mb-4 mx-0">
        <div class="col-12 col-sm-4 host-rev-metric">
            <span class="host-rev-metric-label d-block">Total Payout</span>
            <span class="host-rev-metric-value fw-bold " id="stripTotalEarnings">&#8369;0</span>
        </div>

        <div class="col-6 col-sm-4 host-rev-metric">
            <span class="host-rev-metric-label d-block">Confirmed</span>
            <span class="host-rev-metric-value host-rev-confirmed fw-bold " id="stripTotalConfirmed">0</span>
        </div>

        <div class="col-6 col-sm-4 host-rev-metric">
            <span class="host-rev-metric-label d-block">Pending</span>
            <span class="host-rev-metric-value host-rev-pending fw-bold " id="stripTotalPending">0</span>
        </div>
    </div>

    <!-- Chart Canvas -->
    <div class="table-responsive host-rev-scroll">
        <div class="host-rev-canvas-wrap position-relative">
            <canvas id="combinedTrendsChart"
                    aria-label="Earnings and booking volume line chart"></canvas>
        </div>
    </div>
</section>

<script type="application/json" id="revenueTrendsData">
    {!! json_encode($normalizedMatrix, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script src="{{ asset('script/host/dashboard/revenue-trends.js') }}"></script>