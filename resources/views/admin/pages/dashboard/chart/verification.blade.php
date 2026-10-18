@php
    $verifiedCount = (int)($verified ?? 0);
    $unverifiedCount = (int)($unverified ?? 0);
    $totalRegistry = $verifiedCount + $unverifiedCount;
    $verifiedPct = $totalRegistry > 0 ? round(($verifiedCount / $totalRegistry) * 100, 1) : 0;
    $unverifiedPct = $totalRegistry > 0 ? round(($unverifiedCount / $totalRegistry) * 100, 1) : 0;
@endphp

<div class="w-100 overflow-hidden bg-white rounded-3">
    <div class="pt-4 px-4 pb-2 d-flex justify-content-between align-items-center border-bottom">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h5 class="fw-bold mb-0 text-dark fs-6" style="letter-spacing: -0.01em;">
                    Identity Distribution
                </h5>
                <span class="badge rounded-pill fw-semibold" style="background-color: rgba(84, 48, 48, 0.08); color: #543030; font-size: 0.7rem; padding: 4px 10px;">
                    Real-time
                </span>
            </div>
            <p class="mb-0 text-muted small">
                Verification status breakdown across registered accounts
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 px-2 py-1 rounded-2 border bg-light small fw-medium text-secondary">
            <span class="rounded-circle" style="width: 8px; height: 8px; background-color: #543030;"></span>
            <span>Verification Rate: <strong style="color: #543030;">{{ $verifiedPct }}%</strong></span>
        </div>
    </div>

    <div class="p-4">
        <div class="row align-items-center g-4">
            
            <div class="col-12 col-md-5 d-flex justify-content-center">
                <div class="position-relative d-flex align-items-center justify-content-center" style="width: 100%; max-width: 220px; aspect-ratio: 1 / 1;">
                    <canvas id="verificationChart" 
                            data-verified="{{ $verifiedCount }}" 
                            data-unverified="{{ $unverifiedCount }}"></canvas>

                    <div id="verificationCenterText"
                         class="position-absolute top-50 start-50 text-center d-flex flex-column align-items-center justify-content-center pointer-events-none"
                         style="transform: translate(-50%, -50%) !important;">
                        <span class="fw-bold lh-1 text-dark fs-3" style="font-variant-numeric: tabular-nums;">
                            {{ number_format($totalRegistry) }}
                        </span>
                        <span class="text-uppercase fw-semibold text-muted small mt-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">
                            Total Accounts
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-7">
                <div class="d-flex flex-column gap-3">
                    
                    <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background-color: rgba(84, 48, 48, 0.04); border: 1px solid rgba(84, 48, 48, 0.15);">
                        <div class="d-flex align-items-center gap-3">
                            <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px; background-color: rgba(84, 48, 48, 0.12); color: #543030;">
                                <i class="bi bi-shield-check fs-6"></i>
                            </span>
                            <div>
                                <span class="d-block fw-bold text-dark small">Verified Accounts</span>
                                <span class="text-muted" style="font-size: 0.75rem;">Fully authenticated identity</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="fw-bold d-block text-dark fs-6" style="font-variant-numeric: tabular-nums;">{{ number_format($verifiedCount) }}</span>
                            <span class="badge fw-semibold" style="background-color: #543030; color: #ffffff; font-size: 0.68rem;">{{ $verifiedPct }}% share</span>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 d-flex align-items-center justify-content-between bg-light border">
                        <div class="d-flex align-items-center gap-3">
                            <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-secondary-subtle text-secondary" style="width: 36px; height: 36px;">
                                <i class="bi bi-hourglass-split fs-6"></i>
                            </span>
                            <div>
                                <span class="d-block fw-bold text-dark small">Unverified Queue</span>
                                <span class="text-muted" style="font-size: 0.75rem;">Pending verification review</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="fw-bold d-block text-dark fs-6" style="font-variant-numeric: tabular-nums;">{{ number_format($unverifiedCount) }}</span>
                            <span class="badge bg-secondary-subtle text-secondary border fw-semibold" style="font-size: 0.68rem;">{{ $unverifiedPct }}% share</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/verification-chart.js') }}"></script>