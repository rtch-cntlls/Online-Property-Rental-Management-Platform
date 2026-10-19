@php
    $latestTrend = !empty($joinedTrend) ? end($joinedTrend) : 0;
    $totalYtd = array_sum($joinedTrend ?? []);
    $monthCount = count($joinedTrend ?? []);
    $avgMonthly = $monthCount > 0 ? round($totalYtd / $monthCount, 1) : 0;
@endphp

<div class="w-100 overflow-hidden bg-white rounded-4 border-0">
    <div class="pt-4 px-4 pb-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 border-bottom">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h5 class="fw-bold mb-0 text-dark fs-6" style="letter-spacing: -0.01em;">
                    Host Growth Activity
                </h5>
                <span class="badge rounded-pill fw-semibold" style="background-color: rgba(84, 48, 48, 0.08); color: #543030; font-size: 0.7rem; padding: 4px 10px;">
                    Monthly Growth
                </span>
            </div>
            <p class="mb-0 text-muted small">
                Track monthly host registration and pending review trends
            </p>
        </div>

        <div>
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill border bg-light small fw-medium text-secondary">
                <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background-color: #543030;"></span>
                Current Month: <span class="fw-bold text-dark">+{{ number_format($latestTrend) }} Active</span>
            </div>
        </div>
    </div>

    <div class="mx-4 my-3 p-3 rounded-3 bg-light border d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-4">
            <div>
                <span class="text-uppercase fw-semibold text-muted d-block" style="font-size: 0.65rem; letter-spacing: 0.05em;">YTD Onboarded</span>
                <span class="fw-bold text-dark fs-6" style="font-variant-numeric: tabular-nums;">
                    {{ number_format($totalYtd) }}
                </span>
            </div>
            <div class="vr bg-secondary opacity-25" style="height: 28px;"></div>
            <div>
                <span class="text-uppercase fw-semibold text-muted d-block" style="font-size: 0.65rem; letter-spacing: 0.05em;">Avg. Monthly Pace</span>
                <span class="fw-bold text-dark fs-6" style="font-variant-numeric: tabular-nums;">
                    {{ number_format($avgMonthly, 1) }}/mo
                </span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2 small fw-medium text-secondary">
                <span class="rounded-circle" style="width: 8px; height: 8px; background-color: #543030;"></span>
                <span>Active Onboarded</span>
            </div>
            <div class="d-flex align-items-center gap-2 small fw-medium text-secondary">
                <span class="rounded-circle" style="width: 8px; height: 8px; background-color: #cbd5e1;"></span>
                <span>Pending Approvals</span>
            </div>
        </div>
    </div>

    <div class="p-4 pt-1">
        <div class="position-relative" style="height: 260px; width: 100%;">
            <canvas id="hostActivityChart"
                    data-months='@json($months ?? [])'
                    data-joined-trend='@json($joinedTrend ?? [])'
                    data-pending-trend='@json($unverifiedTrend ?? [])'></canvas>
        </div>
    </div>
</div>

<script>
    window.hostChartData = {
        months: @json($months ?? []),
        joinedTrend: @json($joinedTrend ?? []),
        pendingTrend: @json($unverifiedTrend ?? [])
    };
</script>
<script src="{{ asset('script/admin/chart/activity.js') }}"></script>