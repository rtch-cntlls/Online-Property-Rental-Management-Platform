<div class="w-100 overflow-hidden">
    <div class=" pt-4 px-4 pb-2 d-flex justify-content-between align-items-start">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h6 class="fw-bold mb-0" style="color: #0f172a; font-size: 0.95rem; letter-spacing: -0.01em; font-family: Inter, system-ui, sans-serif;">
                    Verification Trend Lifecycle
                </h6>
                <span class="badge rounded-pill" style="background-color: rgba(223, 81, 46, 0.08); color: #df512e; font-size: 0.68rem; font-weight: 600; padding: 4px 10px;">
                    Compliance Sync
                </span>
            </div>
            <p class="mb-0" style="color: #64748b; font-family: Inter, system-ui, sans-serif; font-size: 0.78rem;">
                Longitudinal tracking of verified vs unverified provider vectors
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill" style="background-color: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.725rem; font-weight: 500; color: #475569;">
                <span class="rounded-circle" style="width: 6px; height: 6px; background-color: #22c55e;"></span>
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
        <div class="p-3 rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 1px solid #e2e8f0;">
            <div class="row align-items-center g-3">

                <div class="col-6 col-md-3 border-end" style="border-color: #cbd5e1 !important;">
                    <span class="text-uppercase fw-semibold d-block mb-1" style="font-size: 0.63rem; color: #64748b; letter-spacing: 0.06em;">Verified YTD</span>
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="fw-bold" style="color: #0f172a; font-size: 1.15rem; font-variant-numeric: tabular-nums;">
                            {{ number_format($totalVerifiedSum) }}
                        </span>
                        <span class="fw-semibold" style="color: #df512e; font-size: 0.7rem;">Verified</span>
                    </div>
                </div>

                <div class="col-6 col-md-3 border-end-md" style="border-color: #cbd5e1 !important;">
                    <span class="text-uppercase fw-semibold d-block mb-1" style="font-size: 0.63rem; color: #64748b; letter-spacing: 0.06em;">Unverified Queue</span>
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="fw-bold" style="color: #0f172a; font-size: 1.15rem; font-variant-numeric: tabular-nums;">
                            {{ number_format($totalUnverifiedSum) }}
                        </span>
                        <span class="fw-semibold" style="color: #64748b; font-size: 0.7rem;">Pending</span>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-uppercase fw-semibold" style="font-size: 0.63rem; color: #64748b; letter-spacing: 0.06em;">Overall Compliance Rate</span>
                        <span class="fw-bold" style="font-size: 0.8rem; color: #df512e; font-variant-numeric: tabular-nums;">{{ $conversionRate }}%</span>
                    </div>
                    <div class="progress" style="height: 6px; background-color: #e2e8f0; border-radius: 10px; overflow: hidden;">
                        <div class="progress-bar" role="progressbar" 
                             style="width: {{ $conversionRate }}%; background-color: #df512e; border-radius: 10px;" 
                             aria-valuenow="{{ $conversionRate }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-3 pb-4 px-4">
        <div class="d-flex justify-content-end align-items-center gap-3 mb-2" style="font-size: 0.75rem; font-family: Inter, system-ui, sans-serif;">
            <div class="d-flex align-items-center gap-1" style="color: #475569; font-weight: 500;">
                <span class="rounded-circle" style="width: 8px; height: 8px; background-color: #df512e;"></span>
                Verified Accounts
            </div>
            <div class="d-flex align-items-center gap-1" style="color: #64748b; font-weight: 500;">
                <span class="rounded-circle" style="width: 8px; height: 8px; background-color: #94a3b8;"></span>
                Unverified Accounts
            </div>
        </div>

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