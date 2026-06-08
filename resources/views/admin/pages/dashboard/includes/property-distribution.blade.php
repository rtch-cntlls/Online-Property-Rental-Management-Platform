<div class=" px-1">
    <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: sans-serif;">
        Property Distribution
    </h6>
    <p class="text-muted mb-0 fs-8" style="font-family: sans-serif;">Volumetric tracking across distinct property types.</p>
</div>

<div class="card border-0" style="border: 1px solid #e5e7eb !important; border-radius: 12px; background-color: #ffffff;">
    <div class="card-body p-4">
        @if(!empty($commonProperties) && $commonProperties->count())
            @php 
                $maxCount = $commonProperties->max('count') ?: 1; 
            @endphp
            <div class="d-flex flex-column gap-3.5">
                @foreach($commonProperties as $property)
                    <div style="font-family: sans-serif;">
                        <div class="d-flex justify-content-between align-items-center mb-1.5">
                            <span class="fw-semibold text-dark fs-8">{{ ucfirst($property->type) }}</span>
                            <span class="fw-bold text-dark fs-8">
                                {{ $property->count }} <span class="text-muted fw-medium ms-0.5" style="font-size: 0.72rem;">units</span>
                            </span>
                        </div>
                        <div class="progress" style="height: 6px; background-color: #f3f4f6; border-radius: 4px; overflow: hidden;">
                            <div class="progress-bar border-0" 
                                 role="progressbar" 
                                 style="width: {{ ($property->count / $maxCount) * 100 }}%; background-color: #4e94d1; border-radius: 4px; transition: width 0.6s cubic-bezier(0.16, 1, 0.3, 1);"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-muted py-5">
                <i class="bi bi-bar-chart text-muted opacity-40 mb-2 d-block" style="font-size: 1.5rem;"></i>
                <p class="mb-0 fs-8 fw-medium">No distribution files found.</p>
            </div>
        @endif
    </div>            
</div>

<style>
    .gap-3\.5 { gap: 0.85rem !important; }
    .fs-8 { font-size: 0.75rem !important; }
</style>