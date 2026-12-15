@php
    $typesCollection = collect($propertyTypes ?? [])->values();
    $countsCollection = collect($propertyTypeCounts ?? [])->values();
    $totalListings = (int) $countsCollection->sum();
    $safeListings = $totalListings > 0 ? $totalListings : 1;

    $maxVal = $countsCollection->max();
    $leaderIndex = $maxVal !== null ? $countsCollection->search($maxVal) : false;
    $leaderName = ($leaderIndex !== false && isset($typesCollection[$leaderIndex]))
        ? ucfirst((string) $typesCollection[$leaderIndex])
        : 'N/A';
    $leaderCount = (int) ($maxVal ?? 0);
@endphp

<div class="w-100 d-flex flex-column justify-content-between h-100">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 pb-3 mb-4 border-bottom dash-panel-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="dash-section-title fw-bold mb-0">
                    Top Property Categories
                </h3>
                <span class="dash-live-pill rounded-pill fw-semibold">
                    Active Assets
                </span>
            </div>
            <p class="dash-section-desc mb-0">
                Category mix and volume share across indexed listings
            </p>
        </div>

        @if($totalListings > 0)
            <span class="dash-leader-pill rounded-pill fw-semibold">
                Top: {{ $leaderName }} ({{ number_format($leaderCount) }})
            </span>
        @endif
    </div>

    @if($typesCollection->isNotEmpty() && $totalListings > 0)
        <div class="row align-items-center g-4 my-auto">
            <div class="col-md-5">
                <div class="dash-doughnut-wrap position-relative mx-auto">
                    <canvas id="propertyTypesChart"
                            data-labels='@json($typesCollection->all())'
                            data-values='@json($countsCollection->all())'></canvas>
                    <div class="dash-doughnut-center text-center">
                        <span class="dash-center-label text-uppercase d-block">Total</span>
                        <span class="dash-center-value fw-bold d-block">{{ number_format($totalListings) }}</span>
                        <span class="dash-center-sub d-block">Listings</span>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="d-flex flex-column gap-2 ps-md-3 border-start-md dash-category-list">
                    @php
                        $chartColors = ['#1d6446', '#2e7d5b', '#4b9776', '#74b498', '#a3d1bc', '#cde5da'];
                    @endphp

                    @foreach($typesCollection as $i => $type)
                        @php
                            $count = (int) ($countsCollection[$i] ?? 0);
                            $share = round(($count / $safeListings) * 100, 1);
                            $swatch = $chartColors[$i % count($chartColors)];
                        @endphp

                        <div class="dash-category-row d-flex align-items-center justify-content-between gap-2 px-3 py-2 rounded-3 border">
                            <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                                <span class="dash-color-swatch flex-shrink-0" style="background-color: {{ $swatch }};"></span>
                                <div class="overflow-hidden lh-sm">
                                    <span class="dash-cat-name fw-semibold text-truncate d-block">
                                        {{ ucfirst((string) $type) }}
                                    </span>
                                    <span class="dash-cat-meta d-block">
                                        {{ $share }}% of catalog
                                    </span>
                                </div>
                            </div>

                            <span class="dash-dist-count fw-bold rounded-2 px-2 py-0.5 flex-shrink-0">
                                {{ number_format($count) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <div class="dash-empty-box rounded-3 border text-center py-5 px-3 my-auto">
            <p class="dash-empty-text fw-medium mb-0">No property categories indexed yet.</p>
        </div>
    @endif
</div>

<script src="{{ asset('script/admin/chart/propertyType.js') }}"></script>