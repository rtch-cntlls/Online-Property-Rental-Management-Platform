<div class="d-flex justify-content-between align-items-end mb-5 pb-2 border-bottom" style="border-color: #f1f5f9 !important;">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h6 class="fw-bold mb-0" style="color: #0f172a; font-size: 0.95rem; letter-spacing: -0.01em; font-family: Inter, system-ui, sans-serif;">
                Property Distribution
            </h6>
            <span class="badge rounded-pill fw-semibold" style="background-color: rgba(15, 23, 42, 0.06); color: #0f172a; font-size: 0.68rem; padding: 4px 10px;">
                Asset Density
            </span>
        </div>
        <p class="mb-0" style="color: #64748b; font-family: Inter, system-ui, sans-serif; font-size: 0.775rem;">
            Volumetric share across distinct asset classifications
        </p>
    </div>
    
    <span class="badge rounded-pill" style="background-color: #ffffff; color: #475569; border: 1px solid #e2e8f0; font-size: 0.68rem; font-weight: 500; padding: 5px 10px; font-family: Inter, system-ui, sans-serif;">
        Live Registry
    </span>
</div>

<div>
    @if(!empty($commonProperties) && $commonProperties->count())
        @php 
            $totalUnits = $commonProperties->sum('count') ?: 1; 
            
            $colors = [
                '#0f172a',
                '#2563eb',
                '#0284c7',
                '#4f46e5',
                '#64748b'
            ];
        @endphp

        <div class="mb-5">
            <div class="d-flex w-100 rounded-pill overflow-hidden" style="height: 8px; background-color: #f1f5f9; gap: 2px; padding: 1px;">
                @foreach($commonProperties as $index => $property)
                    @php 
                        $percentage = ($property->count / $totalUnits) * 100;
                        $barColor = $colors[$index % count($colors)];
                    @endphp
                    <div style="width: {{ $percentage }}%; background-color: {{ $barColor }}; border-radius: 4px; transition: width 0.6s ease;" 
                         title="{{ ucfirst($property->type) }}: {{ round($percentage, 1) }}%"></div>
                @endforeach
            </div>
        </div>

        <div class="d-flex flex-column gap-2">
            @foreach($commonProperties as $index => $property)
                @php 
                    $percentage = ($property->count / $totalUnits) * 100;
                    $dotColor = $colors[$index % count($colors)];
                @endphp
                <div class="d-flex align-items-center justify-content-between p-2 px-2 rounded-3 distribution-row-hover" 
                     style="background-color: transparent; border: 1px solid #e2e8f0; transition: all 0.2s ease;">
                    
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background-color: {{ $dotColor }}; box-shadow: 0 0 6px {{ $dotColor }}40;"></span>
                        <span class="fw-semibold" style="color: #0f172a; font-size: 0.825rem;">{{ ucfirst($property->type) }}</span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-semibold" style="color: #64748b; font-size: 0.725rem; font-variant-numeric: tabular-nums;">
                            {{ round($percentage, 1) }}%
                        </span>
                        <span class="fw-bold px-2 py-0 rounded-2" style="background-color: #f8fafc; color: #0f172a; border: 1px solid #e2e8f0; font-size: 0.75rem; min-width: 48px; text-align: center; font-variant-numeric: tabular-nums;">
                            {{ number_format($property->count) }}
                        </span>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="mt-3 pt-3 d-flex justify-content-between align-items-center border-top" style="border-color: #f1f5f9 !important; font-size: 0.75rem; font-family: Inter, system-ui, sans-serif;">
            <span style="color: #64748b;">Total Tracked Inventory</span>
            <span class="fw-bold px-2 py-1 rounded-2" style="background-color: rgba(15, 23, 42, 0.06); color: #0f172a; font-size: 0.75rem; font-variant-numeric: tabular-nums;">
                {{ number_format($totalUnits) }} Units
            </span>
        </div>

    @else
        <div class="text-center py-5 rounded-3" style="background-color: transparent; border: 1px dashed #cbd5e1; font-family: Inter, system-ui, sans-serif;">
            <i class="bi bi-pie-chart mb-2 d-block" style="font-size: 1.75rem; color: #94a3b8;"></i>
            <p class="mb-0 fw-medium" style="font-size: 0.8rem; color: #64748b;">No property distribution datasets available.</p>
        </div>
    @endif
</div>

<style>
    .distribution-row-hover:hover {
        background-color: #f8fafc !important;
        border-color: #cbd5e1 !important;
    }
</style>