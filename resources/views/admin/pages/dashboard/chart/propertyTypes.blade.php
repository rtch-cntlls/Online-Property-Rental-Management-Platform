<div class="card border-0 w-100" style="border: 1px solid #e5e7eb !important; border-radius: 12px; background-color: #ffffff;">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: sans-serif;">
                Top Property Types
            </h6>
            <p class="text-muted small mb-0" style="font-family: sans-serif; font-size: 0.8rem;">
                Distribution of current listing categories
            </p>
        </div>
        
        @php
            $maxVal = $propertyTypeCounts->max();
            $index = $propertyTypeCounts->search($maxVal);
            $popularType = $propertyTypes[$index] ?? 'N/A';
        @endphp
        
        @if($maxVal > 0)
            <div class="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-2" 
                 style="border: 1px solid #e5e7eb; background-color: #fafafa; font-family: sans-serif; font-size: 0.72rem; font-weight: 600; color: #374151;">
                <i class="bi bi-star-fill" style="color: #f59e0b; font-size: 0.7rem;"></i>
                Most Popular: <span class="text-dark fw-bold ms-0.5">{{ ucfirst($popularType) }}</span>
            </div>
        @endif
    </div>

    <div class="card-body py-4 px-4">
        <div class="position-relative" style="height: 260px; width: 100%;">
            <canvas id="propertyTypesChart"
                    data-labels='@json($propertyTypes)'
                    data-values='@json($propertyTypeCounts)'></canvas>
        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/propertyType.js') }}"></script>