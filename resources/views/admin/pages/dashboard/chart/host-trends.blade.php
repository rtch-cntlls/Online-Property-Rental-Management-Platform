<div class="col-md-8">
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden" style="min-height: 420px;">
        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-0 text-dark">Verification Trend</h6>
                <small class="text-muted">Monthly performance overview</small>
            </div>
        </div>
        <div class="card-body px-4 pb-4">
            <div style="height: 300px; position: relative;">
                <canvas id="verificationTrendChart"
                        data-months='@json($months)'
                        data-verified-trend='@json($verifiedTrend)'
                        data-unverified-trend='@json($unverifiedTrend)'>
                </canvas>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('script/admin/chart/trends.js')}}"></script>
