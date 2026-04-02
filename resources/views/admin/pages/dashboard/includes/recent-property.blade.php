<div class="d-flex align-items-center justify-content-between mb-4 mt-5 px-1">
    <h5 class="fw-bold mb-0 text-dark">
        <i class="bi bi-building-add text-primary me-2"></i>Recent Properties Added
    </h5>
    <a href="#" class="btn btn-sm btn-link text-decoration-none p-0 text-primary fw-semibold small">View All</a>
</div>

<div class="row g-4">
    @forelse($recentProperties as $property)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-shadow-lg transition-all">
                
                <div class="bg-light d-flex align-items-center justify-content-center border-bottom" style="height: 140px;">
                    @if($property->images && count($property->images) > 0)
                        <img src="{{ asset($property->images[0]) }}" class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="text-center opacity-25">
                            <i class="bi bi-house-door fs-1 text-muted"></i>
                            <p class="small mb-0">No Preview</p>
                        </div>
                    @endif
                </div>

                <div class="card-body p-4 pt-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 rounded-pill px-2 py-1 small">
                            {{ ucfirst($property->type) }}
                        </span>
                        <small class="text-muted" style="font-size: 0.75rem;">
                            <i class="bi bi-clock me-1"></i>{{ $property->created_at->diffForHumans() }}
                        </small>
                    </div>

                    <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $property->title }}">
                        {{ $property->title }}
                    </h6>
                    
                    <p class="text-muted small mb-3 text-truncate">
                        <i class="bi bi-geo-alt me-1 text-danger opacity-75"></i>{{ $property->full_address }}
                    </p>

                    <div class="d-flex align-items-center mb-3">
                        <span class="h5 fw-bold text-success mb-0">
                            ₱{{ number_format($property->price_per_night, 0) }}
                        </span>
                        <span class="text-muted small ms-1">/ night</span>
                    </div>

                    <div class="p-2 rounded-3 bg-light border border-light-subtle d-flex align-items-center">
                        <div class="bg-white rounded-circle shadow-sm p-1 me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person text-primary small"></i>
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-muted small mb-0" style="font-size: 0.7rem;">HOSTED BY</p>
                            <p class="fw-bold text-dark mb-0 small text-truncate">{{ $property->user->name ?? 'System' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5 bg-light rounded-4 border border-dashed">
                <i class="bi bi-house-exclamation fs-1 text-muted opacity-25"></i>
                <p class="text-muted mt-2 mb-0">No properties have been listed yet.</p>
            </div>
        </div>
    @endforelse
</div>