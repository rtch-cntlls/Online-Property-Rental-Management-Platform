@php
    $monthsList = is_array($months ?? null) ? $months : collect($months ?? [])->all();
    $joinedList = array_map(fn ($v) => (int) $v, is_array($joinedTrend ?? null) ? $joinedTrend : collect($joinedTrend ?? [])->all());
    $pendingList = array_map(fn ($v) => (int) $v, is_array($unverifiedTrend ?? null) ? $unverifiedTrend : collect($unverifiedTrend ?? [])->all());

    $latestJoined = !empty($joinedList) ? (int) end($joinedList) : 0;
    $totalYtdJoined = array_sum($joinedList);
    $totalYtdPending = array_sum($pendingList);
    $activeMonths = count(array_filter($joinedList, fn ($v) => $v > 0));
    $avgMonthlyPace = $activeMonths > 0 ? round($totalYtdJoined / $activeMonths, 1) : 0.0;
@endphp

<div class="w-100 d-flex flex-column justify-content-between">
    <!-- Section Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3 pb-3 mb-3 border-bottom dash-panel-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="dash-section-title fw-bold mb-0">
                    Host Growth Activity
                </h3>
                <span class="dash-live-pill rounded-pill fw-semibold">
                    Monthly Breakdown
                </span>
            </div>
            <p class="dash-section-desc mb-0">
                Monthly onboarded hosts compared against pending verification volume
            </p>
        </div>

        <div class="host-current-badge d-inline-flex align-items-center gap-2 rounded-pill px-3 py-1">
            <span class="host-legend-dot is-primary"></span>
            <span class="host-current-label">Latest Month:</span>
            <strong class="host-current-val">+{{ number_format($latestJoined) }} Onboarded</strong>
        </div>
    </div>

    <!-- Telemetry Strip & Legend -->
    <div class="host-activity-strip rounded-3 border p-3 mb-3 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div class="d-flex flex-wrap align-items-center gap-4">
            <div>
                <span class="dash-stat-eyebrow text-uppercase fw-bold d-block">YTD Onboarded</span>
                <span class="dash-stat-primary fw-bold">{{ number_format($totalYtdJoined) }}</span>
            </div>

            <div class="host-strip-divider d-none d-sm-block"></div>

            <div>
                <span class="dash-stat-eyebrow text-uppercase fw-bold d-block">YTD Pending Queue</span>
                <span class="dash-stat-primary fw-bold">{{ number_format($totalYtdPending) }}</span>
            </div>

            <div class="host-strip-divider d-none d-sm-block"></div>

            <div>
                <span class="dash-stat-eyebrow text-uppercase fw-bold d-block">Active Monthly Pace</span>
                <span class="dash-stat-primary dash-stat-accent fw-bold">{{ number_format($avgMonthlyPace, 1) }}/mo</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4">
            <div class="d-flex align-items-center gap-2 host-legend-item">
                <span class="host-legend-dot is-primary"></span>
                <span>Onboarded</span>
            </div>
            <div class="d-flex align-items-center gap-2 host-legend-item">
                <span class="host-legend-dot is-pending"></span>
                <span>Pending Review</span>
            </div>
        </div>
    </div>

    <!-- Chart Canvas -->
    <div class="dash-growth-canvas-wrap position-relative">
        <canvas id="hostActivityChart"
                data-months='@json($monthsList)'
                data-joined-trend='@json($joinedList)'
                data-pending-trend='@json($pendingList)'></canvas>
    </div>
</div>

<script src="{{ asset('script/admin/chart/activity.js') }}"></script>