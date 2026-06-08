<div class="card border-0 w-100" style="border: 1px solid #e5e7eb !important; border-radius: 12px; background-color: #ffffff;">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: sans-serif;">
                Verification Trend
            </h6>
            <p class="text-muted small mb-0" style="font-family: sans-serif; font-size: 0.8rem;">
                Monthly trend analysis of active account state lifecycles
            </p>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="position-relative" style="height: 280px; width: 100%;">
            <canvas id="verificationTrendChart"
                    data-months='@json($months)'
                    data-verified-trend='@json($verifiedTrend)'
                    data-unverified-trend='@json($unverifiedTrend)'>
            </canvas>
        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/trends.js') }}"></script>