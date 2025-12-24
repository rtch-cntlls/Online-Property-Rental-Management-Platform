<div class="p-2 mt-4">
    <h5>Recent Property Added</h5>
</div>
<div class="row g-4">
    @forelse($recentProperties as $property)
        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body p-4">
                    <span class="badge bg-primary mb-2">
                        {{ ucfirst($property->type) }}
                    </span>
                    <h6 class="fw-bold mb-1 text-truncate">
                        {{ $property->title }}
                    </h6>
                    <p class="text-muted small mb-2 text-truncate">
                        {{ $property->full_address }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-success">
                            ₱{{ number_format($property->price_per_night, 2) }}
                        </span>
                        <small class="text-muted">
                            {{ $property->created_at->diffForHumans() }}
                        </small>
                    </div>
                    <hr class="my-2">
                    <small>
                        Host: <span class="fw-bold logo">{{ $property->user->name ?? 'N/A' }}</span>
                    </small>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center text-muted">
            No properties added yet.
        </div>
    @endforelse
</div>