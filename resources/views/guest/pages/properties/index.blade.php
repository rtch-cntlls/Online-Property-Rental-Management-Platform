@extends('layouts.guest')
@section('title', 'Properties')
@section('content')
<section class="py-5 min-vh-100">
    <div class="container min-vh-100">
        @if($properties->isEmpty())
            <div class="text-center py-5">
                <div class="display-1 text-muted opacity-25 mb-3"><i class="bi bi-search"></i></div>
                <h3 class="fw-bold">No properties found</h3>
                <p class="text-muted">Try adjusting your filters or search criteria.</p>
                <a href="{{ route('guest.properties.index') }}" class="btn btn-dark rounded-pill">Clear all filters</a>
            </div>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 min-vh-100">
                @foreach($properties as $property)
                    <div class="col">
                        <div class="property-card h-100 position-relative">
                            <a href="{{ route('guest.property.show', $property->id) }}" class="text-decoration-none">
                                <div class="card border-0 bg-transparent h-100">
                                    <div class="position-relative overflow-hidden rounded-4 mb-3 shadow-sm" style="aspect-ratio: 1/1;">
                                        @if($property->images->isNotEmpty())
                                            <img src="{{ asset($property->images->first()->image_path) }}" 
                                                 class="w-100 h-100 object-fit-cover transition-transform hover-zoom" 
                                                 alt="{{ $property->title }}">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-secondary-subtle">
                                                <i class="bi bi-house-door fs-1 text-secondary"></i>
                                            </div>
                                        @endif
                                        
                                        <button class="btn btn-link position-absolute top-0 end-0 m-2 text-white p-0" style="z-index: 10;">
                                            <i class="bi bi-heart fs-5 shadow-filter"></i>
                                        </button>

                                        @if($property->created_at->diffInDays() < 7)
                                            <span class="badge bg-white text-dark position-absolute top-0 start-0 m-3 shadow-sm fw-bold">New</span>
                                        @endif
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="d-flex justify-content-between mb-1 align-items-center">
                                            <h6 class="text-dark fw-bold mb-0 text-truncate">{{ $property->full_address ?? 'Cebu City' }}</h6>
                                            <span class="small fw-semibold text-dark">
                                                <i class="bi bi-star-fill text-warning me-1"></i>
                                                @if($property->reviews->isNotEmpty())
                                                    {{ number_format($property->reviews->avg('rating'), 1) }}
                                                    <span class="text-muted fw-normal">({{ $property->reviews->count() }})</span>
                                                @else
                                                    New
                                                @endif
                                            </span>
                                        </div>
                                        
                                        <p class="text-muted small mb-1">
                                            {{ ucfirst($property->type) }} · {{ $property->bedrooms }} beds
                                        </p>
                                        
                                        <div class="d-flex align-items-baseline gap-1">
                                            <span class="fw-bold text-dark fs-5">₱{{ number_format($property->price_per_night) }}</span>
                                            <span class="text-muted small">night</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center mt-5">
                {{ $properties->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>
@endsection