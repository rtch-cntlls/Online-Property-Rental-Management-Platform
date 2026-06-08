<div class="d-flex align-items-center justify-content-between mt-2 px-1">
    <div>
        <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: sans-serif;">
            Recent Properties Added
        </h6>
        <p class="text-muted mb-0 fs-8" style="font-family: sans-serif;">Latest real estate workspace listings pending review.</p>
    </div>
</div>

<div class="row g-3">
    @forelse($recentProperties as $property)
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="card border-0 h-100" style="border: 1px solid #e5e7eb !important; border-radius: 10px; background-color: #ffffff; overflow: hidden;">
                
                <div class="bg-light d-flex align-items-center justify-content-center border-bottom" style="height: 130px; position: relative; border-color: #f3f4f6 !important;">
                    @if($property->images && $property->images->count() >= 1)
                        <img src="{{ asset($property->images->first()->image_path) }}" class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="text-center" style="opacity: 0.35;">
                            <i class="bi bi-house-door fs-2 text-secondary"></i>
                            <p class="mb-0 fs-8 fw-medium" style="font-family: sans-serif; margin-top: 2px;">No preview file</p>
                        </div>
                    @endif
                </div>

                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold fs-8 px-2 py-0.5 rounded" style="background-color: #f3f4f6; color: #374151; font-family: sans-serif;">
                                {{ ucfirst($property->type) }}
                            </span>
                            <span class="text-muted fs-8" style="font-size: 0.72rem !important; font-family: sans-serif;">
                                {{ $property->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $property->title }}" style="font-size: 0.88rem; font-family: sans-serif; letter-spacing: -0.01em;">
                            {{ $property->title }}
                        </h6>
                        
                        <p class="text-muted fs-8 mb-2 text-truncate" style="font-family: sans-serif; color: #6b7280 !important;">
                            <i class="bi bi-geo-alt me-1 text-secondary"></i>{{ $property->full_address }}
                        </p>

                        <div class="d-flex align-items-baseline mb-3">
                            <span class="fw-bold text-dark" style="font-size: 1.15rem; letter-spacing: -0.02em; font-family: sans-serif;">
                                ₱{{ number_format($property->price_per_night, 0) }}
                            </span>
                            <span class="text-muted fs-8 ms-1" style="font-family: sans-serif;">/ night</span>
                        </div>
                    </div>

                    <div class="pt-2.5 d-flex align-items-center gap-2" style="border-top: 1px solid #f3f4f6;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center border" style="width: 26px; height: 26px; background-color: #f9fafb; border-color: #e5e7eb !important;">
                            <i class="bi bi-person text-secondary" style="font-size: 0.75rem;"></i>
                        </div>
                        <div class="overflow-hidden" style="line-height: 1.2;">
                            <span class="text-muted d-block fs-8" style="font-size: 0.65rem !important; font-family: sans-serif; font-weight: 500; text-transform: uppercase; letter-spacing: 0.02em; opacity: 0.8;">Host</span>
                            <span class="fw-semibold text-dark text-truncate d-block fs-8" style="font-family: sans-serif;">{{ $property->user->name ?? 'System' }}</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5 rounded-3" style="border: 1px dashed #e5e7eb; background-color: #fafafa;">
                <i class="bi bi-house-exclamation text-muted opacity-50" style="font-size: 1.75rem;"></i>
                <p class="text-muted fs-7 fw-medium mt-2 mb-0" style="font-family: sans-serif;">No properties have been listed yet.</p>
            </div>
        </div>
    @endforelse
</div>