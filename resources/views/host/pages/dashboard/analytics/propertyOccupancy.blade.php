@php
    $occupancyDefault = [
        'labels' => [],
        'rates'  => [],
    ];

    $occupancySource = isset($occupancyRatePackage) && is_array($occupancyRatePackage)
        ? $occupancyRatePackage
        : $occupancyDefault;

    $rawLabels = array_values($occupancySource['labels'] ?? []);
    $rawRates = array_values($occupancySource['rates'] ?? []);

    $cleanItems = [];
    foreach ($rawLabels as $idx => $lbl) {
        $title = trim((string) $lbl);
        if ($title === '') {
            continue;
        }
        $rate = max(0.0, min(100.0, round((float) ($rawRates[$idx] ?? 0), 1)));
        $cleanItems[] = [
            'label' => $title,
            'rate'  => $rate,
        ];
    }

    $occupancyPayload = [
        'labels' => array_column($cleanItems, 'label'),
        'rates'  => array_column($cleanItems, 'rate'),
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/host/occupancy-chart.css') }}">
@endpush

<section class="host-occ-card rounded-3 bg-white border border-light shadow-sm p-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pb-3 mb-4 border-bottom border-light host-occ-header">
        <div>
            <span class="host-eyebrow text-uppercase fw-bold d-block">
                Portfolio Utilization
            </span>
            <h3 class="host-section-title fw-bold mb-0">
                Occupancy Rates (Last 30 Days)
            </h3>
        </div>

        <span class="host-occ-pill rounded-pill border border-light fw-semibold d-inline-flex align-items-center gap-2 align-self-start align-self-sm-center">
            <i class="bi bi-clock-history"></i>
            <span>30-Day Window</span>
        </span>
    </div>

    <!-- Chart & Breakdown Panel -->
    <div class="row g-4 align-items-stretch">
        <div class="col-12 col-lg-7">
            <div class="host-occ-chart-panel rounded-3 border border-light p-3 h-100 d-flex flex-column">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <span class="host-occ-panel-title fw-semibold">
                        Utilization by Listing
                    </span>
                    <span class="host-occ-scale-note ">
                        0% &ndash; 100%
                    </span>
                </div>

                <div class="host-occ-canvas-wrap position-relative flex-grow-1">
                    <canvas id="propertyOccupancyHorizontalChart"
                            aria-label="Property occupancy horizontal bar chart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5 d-flex flex-column">
            <!-- Summary Mini-Cards -->
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <div class="host-occ-kpi rounded-3 border border-light p-3 h-100">
                        <span class="host-occ-kpi-label text-uppercase fw-bold d-block">
                            Average Rate
                        </span>
                        <div id="inlineAvgOccupancy" class="host-occ-kpi-value host-occ-accent fw-bold ">
                            0.0%
                        </div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="host-occ-kpi rounded-3 border border-light p-3 h-100">
                        <span class="host-occ-kpi-label text-uppercase fw-bold d-block">
                            Peak Performer
                        </span>
                        <div id="inlinePeakAsset" class="host-occ-kpi-asset fw-bold text-truncate" title="-">
                            -
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scrollable Property Progress List -->
            <div class="host-occ-list d-flex flex-column gap-2 overflow-auto pe-1 flex-grow-1" id="occupancyMetricsList">
                @if(count($cleanItems) === 0)
                    <div class="host-occ-empty rounded-3 border border-light text-center py-4 px-3 my-auto">
                        <i class="bi bi-building-check d-block mb-1"></i>
                        <span class="fw-semibold d-block">No active listings tracked</span>
                        <small>Occupancy percentages appear once properties are listed.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<script type="application/json" id="propertyOccupancyData">
    {!! json_encode($occupancyPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script src="{{ asset('script/host/dashboard/property-occupancy.js') }}"></script>