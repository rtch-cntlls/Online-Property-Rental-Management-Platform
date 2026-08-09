@php
    $verifiedCount = (int)($verified ?? 0);
    $unverifiedCount = (int)($unverified ?? 0);
    $totalRegistry = $verifiedCount + $unverifiedCount;
    $verifiedPct = $totalRegistry > 0 ? round(($verifiedCount / $totalRegistry) * 100, 1) : 0;
    $unverifiedPct = $totalRegistry > 0 ? round(($unverifiedCount / $totalRegistry) * 100, 1) : 0;
@endphp

<div class="w-100 overflow-hidden">
    <div class="pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h6 class="fw-bold mb-0" style="color: #0f172a; font-size: 0.95rem; letter-spacing: -0.01em;">
                    Identity Distribution
                </h6>
                <span class="badge rounded-pill fw-semibold" style="background-color: rgba(49, 130, 206, 0.08); color: #3182ce; font-size: 0.68rem; padding: 4px 10px;">
                    Real-time
                </span>
            </div>
            <p class="mb-0" style="color: #64748b; font-size: 0.78rem;">
                Verification state breakdown across active provider vectors
            </p>
        </div>

        <div class="d-flex align-items-center gap-1 px-2 py-1 rounded-2" style="background-color: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.72rem; color: #475569; font-weight: 500;">
            <span class="rounded-circle" style="width: 6px; height: 6px; background-color: #3182ce;"></span>
            Health Rate: <strong style="color: #0f172a;">{{ $verifiedPct }}%</strong>
        </div>
    </div>

    <div class="pt-3 pb-4 px-4">
        <div class="row align-items-center g-4">
            
            <div class="col-12 col-md-5 d-flex justify-content-center">
                <div class="position-relative d-flex align-items-center justify-content-center" style="width: 100%; max-width: 255px; aspect-ratio: 1 / 1;">
                    <canvas id="verificationChart" 
                            data-verified="{{ $verifiedCount }}" 
                            data-unverified="{{ $unverifiedCount }}"></canvas>

                    <div id="verificationCenterText"
                         class="position-absolute top-50 start-50 text-center d-flex flex-column align-items-center justify-content-center"
                         style="pointer-events: none; transform: translate(-50%, -50%) !important;">
                        <span class="fw-bold lh-1" style="color: #0f172a; font-size: 1.65rem; letter-spacing: -0.03em; font-variant-numeric: tabular-nums;">
                            {{ number_format($totalRegistry) }}
                        </span>
                        <span class="text-uppercase fw-semibold mt-1" style="color: #94a3b8; font-size: 0.58rem; letter-spacing: 0.08em;">
                            Total Profiles
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-7">
                <div class="d-flex flex-column gap-3">
                    
                    <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background-color: rgba(49, 130, 206, 0.04); border: 1px solid rgba(49, 130, 206, 0.15);">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: rgba(49, 130, 206, 0.12); color: #3182ce;">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"></path></svg>
                            </span>
                            <div>
                                <span class="d-block fw-semibold" style="font-size: 0.8rem; color: #0f172a;">Verified Profiles</span>
                                <span style="font-size: 0.72rem; color: #64748b;">Fully authenticated accounts</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="fw-bold d-block" style="font-size: 1rem; color: #0f172a; font-variant-numeric: tabular-nums;">{{ number_format($verifiedCount) }}</span>
                            <span class="badge" style="background-color: rgba(49, 130, 206, 0.15); color: #3182ce; font-size: 0.65rem; font-weight: 600;">{{ $verifiedPct }}% share</span>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #e2e8f0; color: #64748b;">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M12 8v4m0 4h.01"></path></svg>
                            </span>
                            <div>
                                <span class="d-block fw-semibold" style="font-size: 0.8rem; color: #0f172a;">Unverified Queue</span>
                                <span style="font-size: 0.72rem; color: #64748b;">Pending compliance check</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="fw-bold d-block" style="font-size: 1rem; color: #0f172a; font-variant-numeric: tabular-nums;">{{ number_format($unverifiedCount) }}</span>
                            <span class="badge" style="background-color: #e2e8f0; color: #475569; font-size: 0.65rem; font-weight: 600;">{{ $unverifiedPct }}% share</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/verification-chart.js') }}"></script>