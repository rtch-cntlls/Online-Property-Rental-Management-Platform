@php
    $perfDefault = ['labels' => [], 'data' => []];
    $perfSource = isset($propertyPerformancePackage) && is_array($propertyPerformancePackage)
        ? $propertyPerformancePackage
        : $perfDefault;

    $rawLabels = $perfSource['labels'] ?? [];
    $rawData = $perfSource['data'] ?? [];

    $cleanItems = [];
    foreach ($rawLabels as $idx => $lbl) {
        $amount = (float) ($rawData[$idx] ?? 0);
        $title = trim((string) $lbl);
        if ($title !== '' && strtolower($title) !== 'no revenue recorded' && strtolower($title) !== 'no data' && $amount > 0) {
            $cleanItems[] = [
                'label' => $title,
                'value' => $amount,
            ];
        }
    }

    $hasRevenueData = count($cleanItems) > 0;
    $chartPayload = $hasRevenueData
        ? [
            'has_data' => true,
            'labels'   => array_column($cleanItems, 'label'),
            'data'     => array_column($cleanItems, 'value'),
        ]
        : [
            'has_data' => false,
            'labels'   => [],
            'data'     => [],
        ];
@endphp

<section class="host-perf-card rounded-3 bg-white border border-light shadow-sm p-4 h-100 d-flex flex-column">
    <div class="pb-3 mb-3 border-bottom border-light host-perf-header">
        <span class="host-eyebrow text-uppercase fw-bold d-block">
            Revenue Mix
        </span>
        <h3 class="host-section-title fw-bold mb-1">
            Property Performance Split
        </h3>
        <p class="host-perf-subtitle mb-0">
            Approved host earnings distribution across your top properties.
        </p>
    </div>

    <!-- Interactive Doughnut Stage -->
    <div class="host-perf-chart-box rounded-3 border border-light p-3 mb-3 d-flex align-items-center justify-content-center">
        <div class="host-perf-canvas-wrap position-relative">
            <canvas id="propertyPerformanceDoughnutChart"
                    aria-label="Property performance revenue doughnut chart"></canvas>
        </div>
    </div>

    <!-- Performance Insights Summary -->
    <div class="host-perf-summary rounded-3 border border-light p-3 mb-3">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-graph-up-arrow host-perf-insight-icon"></i>
            <span class="host-perf-summary-title fw-bold">Performance Insights</span>
        </div>

        <p class="host-perf-summary-text mb-3" id="perfInsightCopy">
            Compares confirmed host earnings across active listings to highlight top revenue drivers.
        </p>

        <div class="d-flex flex-column gap-2 pt-2 border-top border-light host-perf-meta-list">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <span class="host-perf-meta-label">Top Earning Asset</span>
                <span class="host-perf-meta-value fw-bold text-truncate" id="topAssetSummary">-</span>
            </div>
            <div class="d-flex align-items-center justify-content-between gap-2">
                <span class="host-perf-meta-label">Top Listing Share</span>
                <span class="host-perf-meta-value fw-semibold " id="topAssetShareSummary">0.0%</span>
            </div>
        </div>
    </div>

    <!-- Breakdown Table -->
    <div class="table-responsive host-perf-table-wrap rounded-3 border border-light flex-grow-1">
        <table class="table host-perf-table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Property</th>
                    <th class="text-end">Earnings</th>
                    <th class="pe-3 text-end">Share</th>
                </tr>
            </thead>
            <tbody id="performanceTableBody">
                @unless($hasRevenueData)
                    <tr>
                        <td colspan="3" class="text-center py-4">
                            <div class="host-perf-empty">
                                <i class="bi bi-pie-chart d-block mb-1"></i>
                                <span class="fw-semibold d-block">No approved revenue yet</span>
                                <small>Revenue split appears once bookings are approved.</small>
                            </div>
                        </td>
                    </tr>
                @endunless
            </tbody>
        </table>
    </div>
</section>

<script type="application/json" id="propertyPerformanceData">
    {!! json_encode($chartPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script src="{{ asset('script/host/dashboard/property-performance.js') }}"></script>