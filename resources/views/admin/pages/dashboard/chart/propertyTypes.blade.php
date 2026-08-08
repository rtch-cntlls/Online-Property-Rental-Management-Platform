<div class="card border-0 w-100 rounded-3 shadow-xs" style="border: 1px solid #e2e8f0 !important; background-color: #ffffff;">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h6 class="fw-bold text-dark mb-0" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                    Top Property Categories
                </h6>
                <span class="badge bg-light text-secondary border fw-medium px-2 py-0.5 rounded-pill" style="font-size: 0.65rem;">
                    Active Assets
                </span>
            </div>
            <p class="text-muted mb-0" style="font-family: -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.775rem;">
                Volumetric distribution across property classifications
            </p>
        </div>
        
        <div>
            @php
                $maxVal = $propertyTypeCounts->max() ?: 0;
                $index = $propertyTypeCounts->search($maxVal);
                $popularType = $propertyTypes[$index] ?? 'N/A';
            @endphp
        </div>
    </div>

    <div class="card-body py-3 px-4">
        <div class="row align-items-center g-3">
            <div class="col-md-5">
                <div class="position-relative mx-auto" style="height: 190px; width: 100%; max-width: 220px;">
                    <canvas id="propertyTypesChart"
                            data-labels='@json($propertyTypes)'
                            data-values='@json($propertyTypeCounts)'></canvas>
                </div>
            </div>
            <div class="col-md-7">
                <div class="d-flex flex-column gap-2 border-start ps-md-3 border-light">
                    @php 
                        $totalListings = $propertyTypeCounts->sum() ?: 1;
                        $colorPalette = ['#0a2540', '#3182ce', '#4299e1', '#63b3ed', '#90cdf4'];
                    @endphp

                    @forelse($propertyTypes as $i => $type)
                        @if($i < 4)
                            @php 
                                $count = $propertyTypeCounts[$i] ?? 0;
                                $share = round(($count / $totalListings) * 100, 1);
                                $dotColor = $colorPalette[$i % count($colorPalette)];
                            @endphp
                            <div class="d-flex align-items-center justify-content-between py-1">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle d-inline-block" style="width: 7px; height: 7px; background-color: {{ $dotColor }};"></span>
                                    <span class="text-dark fw-medium" style="font-size: 0.775rem;">{{ ucfirst($type) }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="text-muted" style="font-size: 0.7rem;">{{ $share }}%</span>
                                    <span class="fw-bold text-dark px-2 py-0.5 bg-light border rounded-2" style="font-size: 0.725rem; min-width: 36px; text-align: center;">
                                        {{ $count }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-muted small text-center py-3">No property categories indexed.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/propertyType.js') }}"></script>