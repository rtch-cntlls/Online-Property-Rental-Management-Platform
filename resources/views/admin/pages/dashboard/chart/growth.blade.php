@php
    $monthsList = is_array($months ?? null) ? $months : collect($months ?? [])->all();
    $countsList = array_map(fn ($v) => (int) $v, is_array($userCounts ?? null) ? $userCounts : collect($userCounts ?? [])->all());

    $ytdTotal = array_sum($countsList);
    $maxCount = !empty($countsList) ? max($countsList) : 0;
    $maxIndex = ($maxCount > 0 && !empty($countsList)) ? (int) array_search($maxCount, $countsList, true) : 0;
    $peakMonth = $monthsList[$maxIndex] ?? '—';

    $activeMonthsCount = count(array_filter($countsList, fn ($v) => $v > 0));
    $avgUsers = $activeMonthsCount > 0 ? round($ytdTotal / $activeMonthsCount, 1) : 0.0;

    $latestCount = !empty($countsList) ? (int) end($countsList) : 0;
    $previousCount = count($countsList) >= 2 ? (int) $countsList[count($countsList) - 2] : 0;
    $momDelta = $latestCount - $previousCount;
    $momLabel = $momDelta > 0 ? '+' . number_format($momDelta) . ' vs prev mo' : ($momDelta < 0 ? number_format($momDelta) . ' vs prev mo' : 'Flat vs prev mo');
@endphp

<div class="w-100 d-flex flex-column justify-content-between">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-start justify-content-between gap-3 pb-3 mb-3 border-bottom dash-panel-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="dash-section-title fw-bold mb-0">
                    Monthly User Growth
                </h3>
                <span class="dash-live-pill rounded-pill fw-semibold">
                    {{ now()->year }}
                </span>
            </div>
            <p class="dash-section-desc mb-0">
                New user registrations and monthly acquisition pace
            </p>
        </div>

        <div class="text-sm-end">
            <span class="dash-ytd-label text-uppercase fw-bold d-block">
                YTD Registrations
            </span>
            <div class="dash-ytd-value fw-bold">
                {{ number_format($ytdTotal) }}
            </div>
            <span class="dash-mom-tag fw-semibold d-block">
                {{ $momLabel }}
            </span>
        </div>
    </div>

    <!-- Line Chart Canvas -->
    <div class="dash-growth-canvas-wrap position-relative my-2">
        <canvas id="userGrowthChart"
                data-months='@json($monthsList)'
                data-counts='@json($countsList)'></canvas>
    </div>

    <!-- Summary Strip -->
    <div class="dash-growth-stats rounded-3 border mt-3 p-3">
        <div class="row g-3 text-start">
            <div class="col-12 col-sm-4">
                <div class="dash-stat-cell pe-sm-3 border-sm-end">
                    <span class="dash-stat-eyebrow text-uppercase fw-bold d-block mb-1">
                        Peak Month
                    </span>
                    <div class="dash-stat-primary fw-bold">
                        {{ $maxCount > 0 ? $peakMonth : 'No Data' }}
                    </div>
                    <span class="dash-stat-sub">
                        {{ number_format($maxCount) }} new {{ \Illuminate\Support\Str::plural('user', $maxCount) }}
                    </span>
                </div>
            </div>

            <div class="col-12 col-sm-4">
                <div class="dash-stat-cell px-sm-2 border-sm-end">
                    <span class="dash-stat-eyebrow text-uppercase fw-bold d-block mb-1">
                        Active Monthly Avg
                    </span>
                    <div class="dash-stat-primary fw-bold">
                        {{ number_format($avgUsers, 1) }}
                    </div>
                    <span class="dash-stat-sub">
                        Across {{ $activeMonthsCount }} active {{ \Illuminate\Support\Str::plural('month', $activeMonthsCount) }}
                    </span>
                </div>
            </div>

            <div class="col-12 col-sm-4">
                <div class="dash-stat-cell ps-sm-2">
                    <span class="dash-stat-eyebrow text-uppercase fw-bold d-block mb-1">
                        Latest Month
                    </span>
                    <div class="dash-stat-primary dash-stat-accent fw-bold">
                        {{ number_format($latestCount) }}
                    </div>
                    <span class="dash-stat-sub">
                        Current month signups
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/growth-chart.js') }}"></script>