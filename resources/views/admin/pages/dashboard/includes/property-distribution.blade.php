<div class="d-flex justify-content-between align-items-end mb-3 pb-2 border-bottom border-light">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h6 class="fw-bold mb-0" style="color: #0f172a; font-size: 0.95rem; letter-spacing: -0.01em; font-family: Inter, system-ui, sans-serif;">
                Property Distribution
            </h6>
            <span class="badge rounded-pill" style="background-color: rgba(223, 81, 46, 0.08); color: #df512e; font-size: 0.68rem; font-weight: 600; padding: 4px 10px;">
                Asset Density
            </span>
        </div>
        <p class="mb-0" style="color: #64748b; font-family: Inter, system-ui, sans-serif; font-size: 0.775rem;">
            Volumetric share across distinct asset classifications
        </p>
    </div>
    
    <span class="badge rounded-pill" style="background-color: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-size: 0.68rem; font-weight: 500; padding: 5px 10px;">
        Live Registry
    </span>
</div>

<div>
    @if(!empty($commonProperties) && $commonProperties->count())
        @php 
            $totalUnits = $commonProperties->sum('count') ?: 1; 
            
            $colors = [
                '#df512e',
                '#f97316',
                '#fb923c',
                '#fdba74',
                '#fed7aa'
            ];
        @endphp

        <div class="mb-4">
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
                <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background-color: #f8fafc; border: 1px solid #f1f5f9; font-family: Inter, system-ui, sans-serif;">
                    
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background-color: {{ $dotColor }}; box-shadow: 0 0 6px {{ $dotColor }}66;"></span>
                        <span class="fw-semibold" style="color: #0f172a; font-size: 0.825rem;">{{ ucfirst($property->type) }}</span>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <span class="fw-semibold" style="color: #64748b; font-size: 0.75rem; font-variant-numeric: tabular-nums;">
                            {{ round($percentage, 1) }}%
                        </span>
                        <span class="fw-bold px-2 py-0 rounded-2" style="background-color: #ffffff; color: #0f172a; border: 1px solid #e2e8f0; font-size: 0.775rem; min-width: 48px; text-align: center; font-variant-numeric: tabular-nums;">
                            {{ number_format($property->count) }}
                        </span>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="mt-3 pt-3 d-flex justify-content-between align-items-center border-top" style="border-color: #f1f5f9 !important; font-size: 0.75rem; font-family: Inter, system-ui, sans-serif;">
            <span style="color: #64748b;">Total Tracked Inventory</span>
            <span class="fw-bold px-2 py-1 rounded-2" style="background-color: rgba(223, 81, 46, 0.08); color: #df512e; font-size: 0.75rem; font-variant-numeric: tabular-nums;">
                {{ number_format($totalUnits) }} Units
            </span>
        </div>

    @else
        <div class="text-center py-5 rounded-3" style="background-color: #f8fafc; border: 1px dashed #e2e8f0;">
            <i class="bi bi-pie-chart mb-2 d-block" style="font-size: 1.75rem; color: #cbd5e1;"></i>
            <p class="mb-0 fw-medium" style="font-size: 0.8rem; color: #64748b;">No property distribution datasets available.</p>
        </div>
    @endif
</div>