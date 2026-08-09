<div class="w-100 rounded-3 shadow-xs">
    <div class="pt-4 px-4 pb-2 d-flex justify-content-between align-items-start">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h6 class="fw-bold mb-0" style="color: #0f172a; font-size: 0.95rem; letter-spacing: -0.01em; ">
                    Monthly User Growth
                </h6>
                <span class="badge rounded-pill fw-semibold" style="background-color: rgba(15, 23, 42, 0.06); color: #0f172a; font-size: 0.65rem; padding: 4px 10px;">
                    {{ Carbon\Carbon::now()->year }}
                </span>
            </div>
            <p class="mb-0" style="color: #64748b;  font-size: 0.775rem;">
                New customer accounts registered over time
            </p>
        </div>

        <div class="text-end">
            <h4 class="fw-bold mb-0" style="color: #0f172a; font-size: 1.3rem; letter-spacing: -0.02em; font-variant-numeric: tabular-nums;">
                {{ number_format(array_sum($userCounts)) }}
            </h4>
            <span class="d-block fw-bold text-uppercase" style="color: #94a3b8; font-size: 0.625rem; letter-spacing: 0.06em;">
                YTD TOTAL
            </span>
        </div>
    </div>
    
    <div class="px-3 pb-2 pt-2">
        <div class="position-relative" style="height: 260px; width: 100%;">
            <canvas id="userGrowthChart" 
                    data-months='@json($months)' 
                    data-counts='@json($userCounts)'></canvas>
        </div>
    </div>

    <div class="border-top py-3 px-4" style="border-color: #4f505044 !important; ">
        <div class="row g-3">
            @php
                $maxCount = !empty($userCounts) ? max($userCounts) : 0;
                $maxIndex = $maxCount > 0 ? array_search($maxCount, $userCounts) : 0;
                $peakMonth = $months[$maxIndex] ?? 'N/A';
                
                $activeMonths = count(array_filter($userCounts, fn($v) => $v > 0));
                $avgUsers = count($userCounts) > 0 ? round(array_sum($userCounts) / max(1, $activeMonths), 1) : 0;
            @endphp

            <div class="col-4 border-end" style="border-color: #f1f5f9 !important;">
                <span class="d-block text-uppercase fw-semibold mb-0.5" style="font-size: 0.625rem; color: #94a3b8; letter-spacing: 0.05em;">Peak Month</span>
                <span class="fw-bold text-dark d-block" style="font-size: 0.875rem; color: #0f172a;">{{ $peakMonth }}</span>
                <span class="text-muted" style="font-size: 0.7rem;">{{ number_format($maxCount) }} new users</span>
            </div>

            <div class="col-4 border-end" style="border-color: #f1f5f9 !important;">
                <span class="d-block text-uppercase fw-semibold mb-0.5" style="font-size: 0.625rem; color: #94a3b8; letter-spacing: 0.05em;">Monthly Avg</span>
                <span class="fw-bold text-dark d-block" style="font-size: 0.875rem; color: #0f172a;">{{ number_format($avgUsers, 1) }}</span>
                <span class="text-muted" style="font-size: 0.7rem;">Acquisitions / mo</span>
            </div>

            <div class="col-4">
                <span class="d-block text-uppercase fw-semibold mb-0.5" style="font-size: 0.625rem; color: #94a3b8; letter-spacing: 0.05em;">Status</span>
                <span class="fw-semibold text-success d-inline-flex align-items-center gap-1" style="font-size: 0.875rem;">
                    <i class="bi bi-graph-up-arrow" style="font-size: 0.75rem;"></i> Active Growth
                </span>
                <span class="text-muted d-block" style="font-size: 0.7rem;">Stable pipeline</span>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('script/admin/chart/growth-chart.js') }}"></script>
