<div class="col-md-12 mt-5">
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-0 text-dark">Top Property Types</h6>
                <p class="text-muted small mb-0">Distribution of listing categories</p>
            </div>
            <div class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-bold small">
                @php
                    $maxVal = $propertyTypeCounts->max();
                    $index = $propertyTypeCounts->search($maxVal);
                    $popularType = $propertyTypes[$index] ?? 'N/A';
                @endphp
                <i class="bi bi-star-fill me-1"></i> Most Popular: {{ $popularType }}
            </div>
        </div>
        <div class="card-body py-4">
            <div class="position-relative" style="height: 350px;">
                <canvas id="propertyTypesChart"
                    data-labels='@json($propertyTypes)'
                    data-values='@json($propertyTypeCounts)'></canvas>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('script/admin/chart/propertyType.js') }}"></script>
