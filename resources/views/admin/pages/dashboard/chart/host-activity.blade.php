<div class="card border-0 w-100" style="border: 1px solid #e5e7eb !important; border-radius: 12px; background-color: #ffffff;">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-baseline">
        <div>
            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: sans-serif;">
                Host Activity
            </h6>
            <p class="text-muted small mb-0" style="font-family: sans-serif; font-size: 0.8rem;">
                Volumetric monitoring of total hosts onboarding per lifecycle block
            </p>
        </div>
        
        <div>
            <span class="d-inline-flex align-items-center gap-1.5 fw-semibold fs-8" style="color: #4e94d1; font-family: sans-serif; font-size: 0.75rem;">
                <span class="rounded-circle d-inline-block" style="width: 6px; height: 6px; background-color: #4e94d1;"></span>
                +{{ end($joinedTrend) ?? 0 }} This Month
            </span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="position-relative" style="height: 260px; width: 100%;">
            <canvas id="hostActivityChart"
                    data-months='@json($months ?? [])'
                    data-joined-trend='@json($joinedTrend ?? [])'></canvas>
        </div>
    </div>
</div>

<script>
    window.hostChartData = {
        months: @json($months ?? []),
        joinedTrend: @json($joinedTrend ?? [])
    };
</script>
<script src="{{ asset('script/admin/chart/activity.js') }}"></script>