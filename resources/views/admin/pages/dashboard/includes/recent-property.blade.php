<div class="d-flex align-items-center justify-content-between mt-3 px-1 mb-3">
    <div>
        <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
            Recent Properties Added
        </h6>
        <p class="text-muted mb-0" style="font-family: -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.775rem;">
            Latest real estate workspace listings indexed on the platform
        </p>
    </div>
    
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-light text-secondary border fw-medium px-2 py-1 rounded-2" style="font-size: 0.65rem;">
            Real-time Feed
        </span>
    </div>
</div>

<div class="row g-3">
    @forelse($recentProperties as $property)
        <div class="col-md-4">
            <div class="card border-0 h-100 rounded-3 shadow-sm overflow-hidden" style="border: 1px solid #e2e8f0 !important; background-color: #ffffff;">
                
                <div class="bg-light d-flex align-items-center justify-content-center border-bottom position-relative" style="height: 140px; border-color: #f0f4f8 !important;">
                    @if($property->images && $property->images->count() >= 1)
                        <img src="{{ asset($property->images->first()->image_path) }}" class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="text-center" style="opacity: 0.35;">
                            <i class="bi bi-house-door fs-2 text-secondary"></i>
                            <p class="mb-0 fw-medium" style="font-family: -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.725rem; margin-top: 2px;">No preview file</p>
                        </div>
                    @endif

                    <div class="position-absolute top-0 end-0 m-2">
                        <span class="badge bg-dark bg-opacity-75 text-white backdrop-blur px-2 py-1 rounded-pill" style="font-size: 0.625rem; font-weight: 500;">
                            {{ ucfirst($property->type ?? 'Listing') }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-3 d-flex flex-column justify-content-between" style="font-family: -apple-system, BlinkMacSystemFont, sans-serif;">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted" style="font-size: 0.7rem !important;">
                                <i class="bi bi-clock me-1 text-secondary opacity-75"></i>{{ $property->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $property->title }}" style="font-size: 0.85rem; letter-spacing: -0.01em;">
                            {{ $property->title }}
                        </h6>
                        
                        <p class="text-muted mb-2 text-truncate" style="font-size: 0.75rem; color: #697386 !important;">
                            <i class="bi bi-geo-alt me-1 text-secondary"></i>{{ $property->full_address }}
                        </p>

                        <div class="d-flex align-items-baseline mb-3">
                            <span class="fw-bold text-dark" style="font-size: 1.1rem; letter-spacing: -0.02em;">
                                ₱{{ number_format($property->price_per_night, 0) }}
                            </span>
                            <span class="text-muted ms-1" style="font-size: 0.725rem;">/ night</span>
                        </div>
                    </div>

                    <div class="pt-2 d-flex align-items-center gap-2 border-top border-light">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-light border border-light text-dark fw-bold" style="width: 24px; height: 24px; font-size: 0.65rem;">
                            {{ strtoupper(substr($property->user->name ?? 'S', 0, 1)) }}
                        </div>
                        <div class="overflow-hidden" style="line-height: 1.2;">
                            <span class="text-muted d-block" style="font-size: 0.625rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.03em;">Host</span>
                            <span class="fw-semibold text-dark text-truncate d-block" style="font-size: 0.75rem;">{{ $property->user->name ?? 'System' }}</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5 rounded-3 border bg-white" style="border-color: #e2e8f0 !important;">
                <i class="bi bi-house-exclamation text-muted opacity-50" style="font-size: 1.75rem;"></i>
                <p class="text-muted fw-medium mt-2 mb-0" style="font-size: 0.8rem; font-family: -apple-system, BlinkMacSystemFont, sans-serif;">No properties have been listed yet.</p>
            </div>
        </div>
    @endforelse
</div>