<div class="w-100 rounded-3 bg-white overflow-hidden">
    <div class="p-4 d-flex justify-content-between align-items-start border-bottom">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold mb-0 text-dark fs-6" style="letter-spacing: -0.01em;">
                    Monthly User Growth
                </h5>
                <span class="badge rounded-pill fw-semibold" style="background-color: rgba(84, 48, 48, 0.08); color: #543030; font-size: 0.7rem; padding: 4px 10px;">
                    {{ Carbon\Carbon::now()->year }}
                </span>
            </div>
            <p class="mb-0 text-secondary small">
                New user registrations over time
            </p>
        </div>

        <div class="text-end">
            <h4 class="fw-bold mb-0 text-dark fs-5" style="letter-spacing: -0.02em; font-variant-numeric: tabular-nums;">
                {{ number_format(array_sum($userCounts)) }}
            </h4>
            <span class="d-block fw-bold text-uppercase text-muted" style="font-size: 0.65rem; letter-spacing: 0.06em;">
                YTD Total
            </span>
        </div>
    </div>
    
    <div class="px-3 pb-2 pt-3">
        <div class="position-relative" style="height: 260px; width: 100%;">
            <canvas id="userGrowthChart" 
                    data-months='@json($months)' 
                    data-counts='@json($userCounts)'></canvas>
        </div>
    </div>

    <div class="border-top py-3 px-4 bg-light">
        <div class="row g-3">
            @php
                $maxCount = !empty($userCounts) ? max($userCounts) : 0;
                $maxIndex = $maxCount > 0 ? array_search($maxCount, $userCounts) : 0;
                $peakMonth = $months[$maxIndex] ?? 'N/A';
                
                $activeMonths = count(array_filter($userCounts, fn($v) => $v > 0));
                $avgUsers = count($userCounts) > 0 ? round(array_sum($userCounts) / max(1, $activeMonths), 1) : 0;
            @endphp

            <div class="col-4 border-end">
                <span class="d-block text-uppercase fw-semibold text-muted mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Peak Month</span>
                <span class="fw-bold text-dark d-block fs-6">{{ $peakMonth }}</span>
                <span class="text-muted small">{{ number_format($maxCount) }} new users</span>
            </div>

            <div class="col-4 border-end">
                <span class="d-block text-uppercase fw-semibold text-muted mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Monthly Avg</span>
                <span class="fw-bold text-dark d-block fs-6" style="font-variant-numeric: tabular-nums;">{{ number_format($avgUsers, 1) }}</span>
                <span class="text-muted small">Registrations / mo</span>
            </div>

            <div class="col-4">
                <span class="d-block text-uppercase fw-semibold text-muted mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Status</span>
                <span class="fw-semibold d-inline-flex align-items-center gap-1 fs-6" style="color: #543030;">
                    <i class="bi bi-graph-up-arrow small"></i> Active Growth
                </span>
                <span class="text-muted d-block small">Steady acquisition</span>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/growth-chart.js') }}"></script>