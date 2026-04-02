<section id="properties" class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h3 class="fw-bold mb-1">Latest Properties</h3>
                <p class="text-muted small mb-0">Explore our newest stays across the region</p>
            </div>
            <a href="{{ route('guest.properties.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                View all
            </a>
        </div>

        @if($properties->isEmpty())
            <div class="text-center py-5">
                <img src="{{ asset('images/house.svg') }}" alt="No properties" width="180" class="mb-3 opacity-75">
                <p class="text-muted">No properties available at the moment.</p>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4">
                @foreach($properties->take(10) as $property)
                    <div class="col">
                        <a href="{{ route('guest.property.show', $property->id) }}" class="text-decoration-none group">
                            <div class="card h-100 border-0 bg-transparent">
                                <div class="position-relative overflow-hidden rounded-4 mb-2 shadow-sm" style="aspect-ratio: 1/1;">
                                    @if($property->images->isNotEmpty())
                                        <img src="{{ asset($property->images->first()->image_path) }}" 
                                             class="w-100 h-100 object-fit-cover transition-transform" 
                                             alt="{{ $property->title }}">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                            <i class="bi bi-house-door fs-2 text-secondary"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge bg-white text-dark shadow-sm fw-bold">New</span>
                                    </div>
                                </div>

                                <div class="card-body p-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="text-dark fw-bold mb-0 text-truncate" style="max-width: 80%;">
                                            {{ $property->address ?? 'Cebu City' }}
                                        </h6>
                                        <div class="small d-flex align-items-center">
                                            <i class="bi bi-star-fill text-warning me-1" style="font-size: 10px;"></i>
                                        </div>
                                    </div>
                                    
                                    <p class="text-muted small mb-1 text-truncate">
                                        {{ ucfirst($property->type) }} · {{ $property->bedrooms }} beds
                                    </p>
                                    
                                    <div class="mt-1">
                                        <span class="fw-bold text-dark">₱{{ number_format($property->price_per_night) }}</span>
                                        <span class="text-muted small fw-normal">/ night</span>
                                    </div>
                                    
                                    @if($property->fixed_days)
                                        <div class="badge bg-light text-secondary border fw-normal mt-1" style="font-size: 10px;">
                                            Min: {{ $property->fixed_days }} days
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
</section><hr>
