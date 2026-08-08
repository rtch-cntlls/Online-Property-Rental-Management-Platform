<div class="w-100 overflow-hidden">
    <div class="pt-4 px-4 pb-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h6 class="fw-bold mb-0" style="color: #0f172a; font-size: 0.95rem; letter-spacing: -0.01em; font-family: Inter, system-ui, sans-serif;">
                    Host Activity Lifecycle
                </h6>
                <span class="badge rounded-pill" style="background-color: rgba(223, 81, 46, 0.08); color: #df512e; font-size: 0.68rem; font-weight: 600; padding: 4px 10px;">
                    Cohort Velocity
                </span>
            </div>
            <p class="mb-0" style="color: #64748b; font-family: Inter, system-ui, sans-serif; font-size: 0.78rem;">
                Volumetric monitoring of host onboarding and verification speed
            </p>
        </div>

        <div>
            @php
                $latestTrend = !empty($joinedTrend) ? end($joinedTrend) : 0;
            @endphp
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill border" 
                 style="background-color: #fafafa; border-color: #e2e8f0 !important; font-family: Inter, system-ui, sans-serif; font-size: 0.75rem; font-weight: 500; color: #475569;">
                <span class="rounded-circle d-inline-block" style="width: 6px; height: 6px; background-color: #df512e; box-shadow: 0 0 8px rgba(223, 81, 46, 0);"></span>
                Current Month: <span class="fw-bold" style="color: #0f172a;">+{{ number_format($latestTrend) }} Active</span>
            </div>
        </div>
    </div>

    <div class="px-4 py-2 mx-4 rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background-color: #f8fafc; border: 1px solid #f1f5f9;">
        <div class="d-flex align-items-center gap-3">
            <div>
                <div class="text-uppercase fw-semibold" style="font-size: 0.65rem; color: #94a3b8; letter-spacing: 0.05em;">YTD Onboarded</div>
                <div class="fw-bold" style="font-size: 0.95rem; color: #0f172a; font-variant-numeric: tabular-nums;">
                    {{ number_format(array_sum($joinedTrend ?? [])) }}
                </div>
            </div>
            <div style="width: 1px; height: 24px; background-color: #e2e8f0;"></div>
            <div>
                <div class="text-uppercase fw-semibold" style="font-size: 0.65rem; color: #94a3b8; letter-spacing: 0.05em;">Avg. Monthly Pace</div>
                <div class="fw-bold" style="font-size: 0.95rem; color: #0f172a; font-variant-numeric: tabular-nums;">
                    {{ count($joinedTrend ?? []) > 0 ? number_format(array_sum($joinedTrend) / count($joinedTrend), 1) : 0 }}/mo
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-1" style="font-size: 0.75rem; color: #475569; font-weight: 500;">
                <span class="rounded-1" style="width: 10px; height: 10px; background-color: #df512e;"></span>
                Active Onboarded
            </div>
            <div class="d-flex align-items-center gap-1" style="font-size: 0.75rem; color: #475569; font-weight: 500;">
                <span class="rounded-1" style="width: 10px; height: 10px; background-color: #e2e8f0;"></span>
                Pending Approvals
            </div>
        </div>
    </div>

    <div class="pt-3 pb-4 px-4">
        <div class="position-relative" style="height: 240px; width: 100%;">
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