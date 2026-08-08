<div class="card border-0 w-100 rounded-3 shadow-xs" style="border: 1px solid #e2e8f0 !important; background-color: #ffffff;">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-start">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h6 class="fw-bold text-dark mb-0" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                    Monthly User Growth
                </h6>
                <span class="badge bg-light text-secondary border fw-medium px-2 py-0.5 rounded-pill" style="font-size: 0.65rem;">
                    {{ Carbon\Carbon::now()->year }}
                </span>
            </div>
            <p class="text-muted mb-0" style="font-family: -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.775rem;">
                New customer accounts registered over time
            </p>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="text-end" style="font-family: -apple-system, BlinkMacSystemFont, sans-serif;">
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 1.25rem; letter-spacing: -0.02em;">
                    {{ number_format(array_sum($userCounts)) }}
                </h4>
                <span class="text-muted d-block fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.03em;">
                    YTD TOTAL
                </span>
            </div>
            <button type="button" class="btn btn-light btn-sm border px-2 py-1 text-secondary rounded-2 hover-dark" data-bs-toggle="modal" data-bs-target="#userGrowthInsightsModal" title="Platform Insights">
                <i class="bi bi-info-circle me-2" style="font-size: 0.9rem;"></i>View Details
            </button>
        </div>
    </div>
    
    <div class="card-body px-3 pb-3 pt-0">
        <div class="position-relative" style="height: 308px; width: 100%;">
            <canvas id="userGrowthChart" 
                    data-months='@json($months)' 
                    data-counts='@json($userCounts)'></canvas>
        </div>
    </div>
</div>

<div class="modal fade" id="userGrowthInsightsModal" tabindex="-1" aria-labelledby="userGrowthInsightsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark fs-6" id="userGrowthInsightsModalLabel">
                    <i class="bi bi-graph-up-arrow me-2 text-primary"></i>User Growth Intelligence
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light bg-opacity-50">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-white border rounded-2 shadow-xs">
                            <span class="text-muted d-block mb-1" style="font-size: 0.725rem; font-weight: 500;">PEAK MONTH</span>
                            @php
                                $maxCount = !empty($userCounts) ? max($userCounts) : 0;
                                $maxIndex = $maxCount > 0 ? array_search($maxCount, $userCounts) : 0;
                                $peakMonth = $months[$maxIndex] ?? 'N/A';
                            @endphp
                            <h5 class="fw-bold text-dark mb-0 fs-5">{{ $peakMonth }} <span class="text-muted fw-normal fs-6">({{ $maxCount }} users)</span></h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-white border rounded-2 shadow-xs">
                            <span class="text-muted d-block mb-1" style="font-size: 0.725rem; font-weight: 500;">MONTHLY AVERAGE</span>
                            <h5 class="fw-bold text-dark mb-0 fs-5">
                                {{ count($userCounts) > 0 ? round(array_sum($userCounts) / max(1, count(array_filter($userCounts, fn($v) => $v > 0))), 1) : 0 }}
                            </h5>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-white border rounded-2 shadow-xs">
                            <span class="text-muted d-block mb-2" style="font-size: 0.725rem; font-weight: 500;">ADMINISTRATOR HEALTH SUMMARY</span>
                            <p class="text-secondary mb-0" style="font-size: 0.825rem; line-height: 1.4;">
                                User acquisition is holding a steady baseline tracking across the current fiscal year. Monitor marketing alignment during months displaying lower volume indices to optimize growth pipelines.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-white px-4 py-2">
                <button type="button" class="btn btn-dark btn-sm px-3 rounded-2" data-bs-dismiss="modal" style="font-size: 0.8rem;">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/growth-chart.js') }}"></script>