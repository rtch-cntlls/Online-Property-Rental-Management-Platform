<div class="card border-0 w-100 h-100" style="border: 1px solid #e2e8f0 !important; border-radius: 14px; background: #ffffff;">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-start">
        <div>
            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; letter-spacing: -0.02em; font-family: system-ui, -apple-system, sans-serif;">
                Identity Distribution
            </h6>
            <p class="text-muted small mb-0" style="font-family: system-ui, -apple-system, sans-serif; font-size: 0.78rem; opacity: 0.85;">
                Real-time index of provider verification states
            </p>
        </div>
    </div>

    <div class="card-body d-flex flex-column justify-content-between pt-3 pb-4 px-4">

        <div class="position-relative mx-auto my-auto d-flex align-items-center justify-content-center" style="width: 100%; max-width: 190px; aspect-ratio: 1 / 1;">
            <canvas id="verificationChart" 
                    data-verified="{{ $verified }}" 
                    data-unverified="{{ $unverified }}"></canvas>

            <div id="verificationCenterText"
                 class="position-absolute top-50 start-50 translate-middle text-center d-flex flex-column align-items-center justify-content-center"
                 style="font-family: system-ui, -apple-system, sans-serif; pointer-events: none; transform: translate(-50%, -50%) !important;">
                <span class="fw-bold text-dark lh-1" style="font-size: 1.6rem; letter-spacing: -0.03em; font-variant-numeric: tabular-nums;">
                    {{ number_format($verified + $unverified) }}
                </span>
                <span class="text-uppercase fw-semibold tracking-wider mt-1.5 text-muted" style="font-size: 0.58rem; letter-spacing: 0.08em; opacity: 0.75;">
                    Total Registry
                </span>
            </div>
        </div>

        <div class="d-flex justify-content-center align-items-center gap-4 mt-3 pt-2 border-top" style="border-color: #f1f5f9 !important;">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle" style="width: 7px; height: 7px; background-color: #4e94d1; box-shadow: 0 0 8px rgba(78,148,209,0.45);"></span>
                <span style="font-size: 0.75rem; font-family: system-ui, -apple-system, sans-serif; color: #4b5563; fw-medium">
                    Verified (<span class="fw-bold text-dark" style="font-variant-numeric: tabular-nums;">{{ $verified }}</span>)
                </span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle" style="width: 7px; height: 7px; background-color: #94a3b8;"></span>
                <span style="font-size: 0.75rem; font-family: system-ui, -apple-system, sans-serif; color: #4b5563; fw-medium">
                    Unverified (<span class="fw-bold text-dark" style="font-variant-numeric: tabular-nums;">{{ $unverified }}</span>)
                </span>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/verification-chart.js') }}"></script>