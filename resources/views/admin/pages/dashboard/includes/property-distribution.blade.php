<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 pb-3 mb-4 border-bottom dash-panel-header">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="dash-section-title fw-bold mb-0">
                Property Distribution
            </h3>
            <span class="dash-live-pill rounded-pill fw-semibold">
                Asset Density
            </span>
        </div>
        <p class="dash-section-desc mb-0">
            Volumetric share and unit counts across distinct asset classifications
        </p>
    </div>

    <span class="dash-meta-chip rounded-pill fw-semibold">
        Live Registry
    </span>
</div>

@php
    $collection = collect($commonProperties ?? []);
    $totalUnits = (int) $collection->sum('count');
    $safeTotal = $totalUnits > 0 ? $totalUnits : 1;
    $palette = ['#1d6446', '#2e7d5b', '#4b9776', '#74b498', '#a3d1bc'];
@endphp

@if($collection->isNotEmpty())
    @php
        $topItem = $collection->first();
        $topType = ucfirst((string) ($topItem->type ?? 'Listing'));
        $topCount = (int) ($topItem->count ?? 0);
        $topShare = round(($topCount / $safeTotal) * 100, 1);
    @endphp

    <!-- Segmented Share Bar -->
    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="dash-mini-caption text-uppercase fw-bold">
                Category Share Breakdown
            </span>
            <span class="dash-insight-text fw-semibold">
                Leading: {{ $topType }} ({{ $topShare }}%)
            </span>
        </div>

        <div class="dash-segmented-bar d-flex w-100 rounded-pill overflow-hidden p-1"
             role="img"
             aria-label="Property category share bar">
            @foreach($collection as $index => $property)
                @php
                    $count = (int) ($property->count ?? 0);
                    $percentage = round(($count / $safeTotal) * 100, 1);
                    $segmentColor = $palette[$index % count($palette)];
                    $label = ucfirst((string) ($property->type ?? 'Listing'));
                @endphp
                <div class="dash-segment-fill rounded-pill"
                     style="width: {{ $percentage }}%; background-color: {{ $segmentColor }};"
                     title="{{ $label }}: {{ number_format($count) }} units ({{ $percentage }}%)"></div>
            @endforeach
        </div>
    </div>

    <!-- Detailed Rows with Share Progress -->
    <div class="d-flex flex-column gap-2.5">
        @foreach($collection as $index => $property)
            @php
                $count = (int) ($property->count ?? 0);
                $percentage = round(($count / $safeTotal) * 100, 1);
                $dotColor = $palette[$index % count($palette)];
                $label = ucfirst((string) ($property->type ?? 'Listing'));
            @endphp

            <div class="dash-dist-row rounded-3 border p-3">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                        <span class="dash-color-swatch flex-shrink-0" style="background-color: {{ $dotColor }};"></span>
                        <span class="dash-dist-name fw-semibold text-truncate">{{ $label }}</span>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <span class="dash-dist-share fw-semibold">{{ $percentage }}%</span>
                        <span class="dash-dist-count fw-bold rounded-2 px-2 py-0.5">
                            {{ number_format($count) }} {{ \Illuminate\Support\Str::plural('unit', $count) }}
                        </span>
                    </div>
                </div>

                <div class="dash-row-track rounded-pill overflow-hidden">
                    <div class="dash-row-fill rounded-pill"
                         style="width: {{ min($percentage, 100) }}%; background-color: {{ $dotColor }};"></div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Summary Footer -->
    <div class="mt-4 pt-3 border-top dash-panel-footer d-flex align-items-center justify-content-between gap-2">
        <span class="dash-footer-label">Total Tracked Inventory</span>
        <span class="dash-total-badge fw-bold rounded-2 px-2.5 py-1">
            {{ number_format($totalUnits) }} Total {{ \Illuminate\Support\Str::plural('Unit', $totalUnits) }}
        </span>
    </div>
@else
    <div class="dash-empty-box rounded-4 border text-center py-5 px-3">
        <p class="dash-empty-text fw-medium mb-0">No property distribution datasets available.</p>
    </div>
@endif