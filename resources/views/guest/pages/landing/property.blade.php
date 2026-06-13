<section id="properties" class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1 tracking-tight" style="font-size: 1.75rem; letter-spacing: -0.5px;">Latest Properties</h3>
                <p class="text-muted small mb-0">Explore our newest curated stays across prime destinations</p>
            </div>
            <a href="{{ route('guest.properties.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-medium transition-all" style="font-size: 0.8rem;">
                View all properties
            </a>
        </div>

        @if($properties->isEmpty())
            <div class="text-center py-5 rounded-4 border border-dashed border-secondary-subtle" style="background: #fafafa; --bs-border-opacity: 0.4;">
                <img src="{{ asset('images/house.svg') }}" alt="No properties available" width="140" class="mb-3 opacity-50">
                <h5 class="text-dark fw-semibold mb-1" style="font-size: 1rem;">No properties available</h5>
                <p class="text-muted small mb-0">Check back later or adjust your active filtering options.</p>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4">
                @foreach($properties->take(10) as $property)
                    <div class="col">
                        <a href="{{ route('guest.property.show', $property->id) }}" class="text-decoration-none property-card-wrapper d-block h-100">
                            <div class="card h-100 border-0 bg-transparent">
                                
                                <div class="position-relative overflow-hidden rounded-4 mb-2 shadow-sm aspect-ratio-box" style="aspect-ratio: 1 / 1; background-color: #f3f4f6;">
                                    @if($property->images->isNotEmpty())
                                        <img src="{{ asset($property->images->first()->image_path) }}" 
                                             class="w-100 h-100 object-fit-cover property-card-img" 
                                             alt="{{ $property->title }}">
                                    @else
                                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center bg-light-subtle text-secondary-subtle">
                                            <i class="fas fa-home fs-3 opacity-25"></i>
                                            <span class="small opacity-50 mt-1" style="font-size: 0.7rem;">No Preview</span>
                                        </div>
                                    @endif
                                    
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge bg-white text-dark shadow-sm fw-bold px-2.5 py-1.5" style="font-size: 0.65rem; border: 1px solid rgba(0,0,0,0.05);">
                                            New
                                        </span>
                                    </div>
                                </div>

                                <div class="card-body p-0 pt-1">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <h6 class="text-dark fw-bold mb-0 text-truncate flex-grow-1" style="font-size: 0.9rem;" title="{{ $property->address ?? 'Cebu City' }}">
                                            {{ $property->full_address ?? 'Cebu City' }}
                                        </h6>
                                        <div class="small d-flex align-items-center flex-shrink-0 text-dark fw-medium" style="font-size: 0.8rem;">
                                            <i class="fas fa-star text-warning me-1" style="font-size: 0.7rem;"></i> 
                                            <span>5.0</span>
                                        </div>
                                    </div>
                                    
                                    <p class="text-muted small mb-1 text-truncate" style="font-size: 0.8rem;">
                                        {{ ucfirst($property->type) }} · {{ $property->bedrooms }} {{ Str::plural('bed', $property->bedrooms) }}
                                    </p>
                                    
                                    <div class="d-flex align-items-baseline flex-wrap gap-1">
                                        <span class="fw-bold text-dark" style="font-size: 0.95rem;">₱{{ number_format($property->price_per_night) }}</span>
                                        <span class="text-muted small fw-normal" style="font-size: 0.75rem;">/ night</span>
                                    </div>
                                    
                                    @if($property->fixed_days)
                                        <div class="mt-1.5">
                                            <span class="badge bg-light text-secondary border fw-normal px-2 py-1" style="font-size: 0.65rem; border-color: rgba(0,0,0,0.06) !important;">
                                                <i class="far fa-calendar-alt me-1"></i> Min stay: {{ $property->fixed_days }} {{ Str::plural('day', $property->fixed_days) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                            </div>
                        </a>
                    </div>
                @endforeach
            </div>        
        @endif
    </div>
</section>

<style>
    .property-card-wrapper {
        perspective: 1000px;
    }
    .property-card-img {
        transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .property-card-wrapper:hover .property-card-img {
        transform: scale(1.06);
    }
    .border-dashed {
        border-style: dashed !important;
    }
</style>