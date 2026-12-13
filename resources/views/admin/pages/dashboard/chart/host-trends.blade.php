@php
    $monthsList = is_array($months ?? null) ? $months : collect($months ?? [])->all();
    $verifiedList = array_map(fn ($v) => (int) $v, is_array($verifiedTrend ?? null) ? $verifiedTrend : collect($verifiedTrend ?? [])->all());
    $unverifiedList = array_map(fn ($v) => (int) $v, is_array($unverifiedTrend ?? null) ? $unverifiedTrend : collect($unverifiedTrend ?? [])->all());

    $totalVerifiedSum = array_sum($verifiedList);
    $totalUnverifiedSum = array_sum($unverifiedList);
    $combinedTotal = $totalVerifiedSum + $totalUnverifiedSum;
    $conversionRate = $combinedTotal > 0 ? round(($totalVerifiedSum / $combinedTotal) * 100, 1) : 0.0;
@endphp

<div class="w-100 d-flex flex-column justify-content-between">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 pb-3 mb-3 border-bottom dash-panel-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="dash-section-title fw-bold mb-0">
                    Host Verification Trends
                </h3>
                <span class="dash-live-pill rounded-pill fw-semibold">
                    Compliance Flow
                </span>
            </div>
            <p class="dash-section-desc mb-0">
                Monthly tracking of verified host approvals against pending review queue
            </p>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="dash-legend-item d-inline-flex align-items-center gap-1">
                <span class="host-legend-dot is-primary"></span>
                <span>Verified</span>
            </span>
            <span class="dash-legend-item d-inline-flex align-items-center gap-1">
                <span class="dash-legend-dot is-pending"></span>
                <span>Pending</span>
            </span>
        </div>
    </div>

    <!-- KPI Strip -->
    <div class="dash-growth-stats rounded-3 border p-3 mb-3">
        <div class="row align-items-center g-3">
            <div class="col-6 col-md-3">
                <div class="pe-md-3 border-md-end">
                    <span class="dash-stat-eyebrow text-uppercase fw-bold d-block mb-1">
                        Verified Hosts
                    </span>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="dash-stat-primary dash-stat-accent fw-bold">
                            {{ number_format($totalVerifiedSum) }}
                        </span>
                        <span class="dash-stat-sub">Approved</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="px-md-2 border-md-end">
                    <span class="dash-stat-eyebrow text-uppercase fw-bold d-block mb-1">
                        Pending Queue
                    </span>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="dash-stat-primary fw-bold">
                            {{ number_format($totalUnverifiedSum) }}
                        </span>
                        <span class="dash-stat-sub">Awaiting</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="ps-md-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="dash-stat-eyebrow text-uppercase fw-bold">
                            Verification Conversion Rate
                        </span>
                        <span class="dash-insight-text fw-bold" style="font-variant-numeric: tabular-nums;">
                            {{ number_format($conversionRate, 1) }}%
                        </span>
                    </div>
                    <div class="dash-row-track rounded-pill overflow-hidden">
                        <div class="dash-row-fill rounded-pill"
                             style="width: {{ min($conversionRate, 100) }}%; background-color: var(--admin-primary, #1d6446);"
                             role="progressbar"
                             aria-valuenow="{{ $conversionRate }}"
                             aria-valuemin="0"
                             aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Line Chart Canvas -->
    <div class="dash-growth-canvas-wrap position-relative">
        <canvas id="verificationTrendChart"
                data-months='@json($monthsList)'
                data-verified-trend='@json($verifiedList)'
                data-unverified-trend='@json($unverifiedList)'></canvas>
    </div>
</div>

<script src="{{ asset('script/admin/chart/trends.js') }}"></script>