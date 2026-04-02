<div class="col-md-12">
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-0 text-dark">Host Activity</h6>
                <p class="text-muted small mb-0">Total hosts joined per month</p>
            </div>
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 small fw-bold">
                <i class="bi bi-graph-up me-1"></i> Growth: +{{ end($joinedTrend) ?? 0 }} this month
            </span>
        </div>
        <div class="card-body px-4 pb-4">
            <div style="height: 320px;">
                <canvas id="hostActivityChart"
                        data-months='@json($months)'
                        data-joined-trend='@json($joinedTrend)'></canvas>
            </div>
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
