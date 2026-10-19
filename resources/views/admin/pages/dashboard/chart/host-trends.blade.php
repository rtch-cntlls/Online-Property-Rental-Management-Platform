<div class="w-100 overflow-hidden bg-white rounded-4">
    <div class="pt-4 px-4 pb-2 d-flex justify-content-between align-items-center border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; letter-spacing: -0.01em;">
                Host Verification Trends
            </h5>
            <p class="text-muted mb-0" style="font-size: 0.78rem;">
                Monthly tracking of verified vs. pending host accounts
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill border bg-white" style="font-size: 0.725rem; font-weight: 500; color: #475569;">
                <span class="rounded-circle d-inline-block" style="width: 6px; height: 6px; background-color: #543030;"></span>
                Active Flow
            </span>
        </div>
    </div>

    @php
        $totalVerifiedSum = array_sum($verifiedTrend ?? []);
        $totalUnverifiedSum = array_sum($unverifiedTrend ?? []);
        $combinedTotal = $totalVerifiedSum + $totalUnverifiedSum;
        $conversionRate = $combinedTotal > 0 ? round(($totalVerifiedSum / $combinedTotal) * 100, 1) : 0;
    @endphp

    <div class="px-4 pt-3 pb-1">
        <div class="p-3 rounded-3 border bg-light">
            <div class="row align-items-center g-3">

                <div class="col-6 col-md-3 border-end">
                    <span class="text-uppercase fw-semibold d-block mb-1 text-muted" style="font-size: 0.63rem; letter-spacing: 0.06em;">Verified Hosts</span>
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="fw-bold text-dark" style="font-size: 1.15rem; font-variant-numeric: tabular-nums;">
                            {{ number_format($totalVerifiedSum) }}
                        </span>
                        <span class="fw-semibold" style="color: #543030; font-size: 0.7rem;">Verified</span>
                    </div>
                </div>

                <div class="col-6 col-md-3 border-end-md">
                    <span class="text-uppercase fw-semibold d-block mb-1 text-muted" style="font-size: 0.63rem; letter-spacing: 0.06em;">Pending Verification</span>
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="fw-bold text-dark" style="font-size: 1.15rem; font-variant-numeric: tabular-nums;">
                            {{ number_format($totalUnverifiedSum) }}
                        </span>
                        <span class="fw-semibold text-muted" style="font-size: 0.7rem;">Pending</span>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-uppercase fw-semibold text-muted" style="font-size: 0.63rem; letter-spacing: 0.06em;">Verification Rate</span>
                        <span class="fw-bold" style="font-size: 0.8rem; color: #543030; font-variant-numeric: tabular-nums;">{{ $conversionRate }}%</span>
                    </div>
                    <div class="progress" style="height: 6px; background-color: #e2e8f0; border-radius: 10px; overflow: hidden;">
                        <div class="progress-bar" role="progressbar" 
                             style="width: {{ $conversionRate }}%; background-color: #543030; border-radius: 10px;" 
                             aria-valuenow="{{ $conversionRate }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="pt-3 pb-4 px-4">
        <div class="position-relative" style="height: 250px; width: 100%;">
            <canvas id="verificationTrendChart"
                    data-months='@json($months ?? [])'
                    data-verified-trend='@json($verifiedTrend ?? [])'
                    data-unverified-trend='@json($unverifiedTrend ?? [])'>
            </canvas>
        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/trends.js') }}"></script>