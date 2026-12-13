@php
    $verifiedCount = (int) ($verified ?? 0);
    $unverifiedCount = (int) ($unverified ?? 0);
    $totalRegistry = $verifiedCount + $unverifiedCount;
    $verifiedPct = $totalRegistry > 0 ? round(($verifiedCount / $totalRegistry) * 100, 1) : 0.0;
    $unverifiedPct = $totalRegistry > 0 ? round(($unverifiedCount / $totalRegistry) * 100, 1) : 0.0;
@endphp

<div class="w-100 d-flex flex-column justify-content-between">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 pb-3 mb-3 border-bottom dash-panel-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="dash-section-title fw-bold mb-0">
                    Identity Distribution
                </h3>
                <span class="dash-live-pill rounded-pill fw-semibold">
                    Live Status
                </span>
            </div>
            <p class="dash-section-desc mb-0">
                Verification status breakdown across registered host accounts
            </p>
        </div>

        <span class="dash-leader-pill rounded-pill fw-semibold">
            Verified: {{ number_format($verifiedPct, 1) }}%
        </span>
    </div>

    <!-- Body -->
    <div class="row align-items-center g-4 my-auto py-2">
        <div class="col-12 col-md-5 d-flex justify-content-center">
            <div class="dash-doughnut-wrap position-relative">
                <canvas id="verificationChart"
                        data-verified="{{ $verifiedCount }}"
                        data-unverified="{{ $unverifiedCount }}"></canvas>
                <div id="verificationCenterText" class="dash-doughnut-center text-center">
                    <span class="dash-center-label text-uppercase d-block">Total</span>
                    <span class="dash-center-value fw-bold d-block">{{ number_format($totalRegistry) }}</span>
                    <span class="dash-center-sub d-block">Accounts</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-7">
            <div class="d-flex flex-column gap-3">
                <div class="dash-identity-card is-verified rounded-3 border p-3 d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="dash-color-swatch flex-shrink-0" style="background-color: var(--admin-primary, #1d6446);"></span>
                        <div class="lh-sm">
                            <span class="dash-dist-name fw-semibold d-block">Verified Accounts</span>
                            <span class="dash-cat-meta d-block">Identity approved and active</span>
                        </div>
                    </div>

                    <div class="text-end flex-shrink-0">
                        <span class="dash-stat-primary fw-bold d-block">{{ number_format($verifiedCount) }}</span>
                        <span class="dash-dist-count fw-bold rounded-2 px-2 py-0 d-inline-block mt-1">
                            {{ number_format($verifiedPct, 1) }}%
                        </span>
                    </div>
                </div>

                <div class="dash-identity-card rounded-3 border p-3 d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="dash-color-swatch flex-shrink-0" style="background-color: #c2d6cb;"></span>
                        <div class="lh-sm">
                            <span class="dash-dist-name fw-semibold d-block">Unverified Queue</span>
                            <span class="dash-cat-meta d-block">Pending credential review</span>
                        </div>
                    </div>

                    <div class="text-end flex-shrink-0">
                        <span class="dash-stat-primary fw-bold d-block">{{ number_format($unverifiedCount) }}</span>
                        <span class="dash-meta-chip fw-semibold rounded-pill px-2 py-0 d-inline-block mt-1">
                            {{ number_format($unverifiedPct, 1) }}%
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/verification-chart.js') }}"></script>