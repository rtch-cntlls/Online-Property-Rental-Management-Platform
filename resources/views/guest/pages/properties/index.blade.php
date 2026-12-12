@extends('layouts.guest')
@section('title', 'Properties')
@section('content')
@include('components.sweetAlert')

<section class="properties-index-section py-5 my-5">
    <div class="container px-5">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
            <div>
                <span class="properties-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-1">
                    All Listings
                </span>
                <h1 class="properties-heading fw-bold text-brand-ink mb-0">
                    Explore Properties
                </h1>
            </div>

            @if(method_exists($properties, 'total'))
                <span class="properties-count text-brand-muted">
                    {{ $properties->total() }} {{ \Illuminate\Support\Str::plural('property', $properties->total()) }} available
                </span>
            @endif
        </div>

        @if($properties->isEmpty())
            <div class="properties-empty-box text-center py-5 px-3 rounded-4 border bg-brand-surface">
                <img src="{{ asset('images/house.svg') }}" alt="No properties found" width="128" class="mb-3 properties-empty-img">
                <h2 class="properties-empty-title fw-bold text-brand-ink mb-1">No properties found</h2>
                <p class="properties-empty-copy text-brand-muted mb-3">Try adjusting your filters or search criteria.</p>
                <a href="{{ route('guest.properties.index') }}" class="btn btn-brand-outline btn-sm rounded-pill px-4 py-2 fw-semibold">
                    Clear all filters
                </a>
            </div>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach($properties as $property)
                    @php
                        $firstImage = $property->images->first();
                        $rawPath = $firstImage->image_path ?? $firstImage->path ?? null;
                        $imageUrl = $rawPath
                            ? (\Illuminate\Support\Str::startsWith($rawPath, ['http://', 'https://', '/'])
                                ? ltrim($rawPath, '/')
                                : $rawPath)
                            : null;

                        $isNew = optional($property->created_at)->diffInDays(now()) < 7;
                        $bedroomCount = (int) ($property->bedrooms ?? 1);
                        $reviewCount = $property->reviews ? $property->reviews->count() : 0;
                        $avgRating = $reviewCount > 0 ? number_format((float) $property->reviews->avg('rating'), 1) : null;
                        $locationLabel = $property->full_address ?? ($property->address ?? 'Cebu City');
                    @endphp

                    <div class="col">
                        <a href="{{ route('guest.property.show', $property->id) }}" class="text-decoration-none properties-card-link d-block h-100">
                            <article class="properties-card h-100 d-flex flex-column">

                                <div class="properties-media-box position-relative overflow-hidden rounded-3 border mb-2.5">
                                    @if($imageUrl)
                                        <img src="{{ asset($imageUrl) }}"
                                             class="w-100 h-100 object-fit-cover properties-card-img"
                                             alt="{{ $property->title ?? $locationLabel }}">
                                    @else
                                        <div class="properties-placeholder w-100 h-100 d-flex flex-column align-items-center justify-content-center text-brand-muted">
                                            <i class="bi bi-house-door fs-3 mb-1 properties-placeholder-icon"></i>
                                            <span class="properties-placeholder-text">No Preview</span>
                                        </div>
                                    @endif

                                    @if($isNew)
                                        <span class="properties-new-badge position-absolute top-0 start-0 m-2.5 rounded-pill fw-semibold">
                                            New
                                        </span>
                                    @endif
                                </div>

                                <div class="properties-card-body pt-0.5">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <h2 class="properties-location fw-bold text-brand-ink text-truncate mb-0"
                                            title="{{ $locationLabel }}">
                                            {{ $locationLabel }}
                                        </h2>

                                        <span class="properties-rating d-inline-flex align-items-center gap-1 flex-shrink-0 fw-semibold text-brand-ink">
                                            <i class="bi bi-star-fill properties-star-icon" aria-hidden="true"></i>
                                            @if($avgRating)
                                                <span>{{ $avgRating }}</span>
                                                <span class="text-brand-muted fw-normal">({{ $reviewCount }})</span>
                                            @else
                                                <span>New</span>
                                            @endif
                                        </span>
                                    </div>

                                    <p class="properties-meta text-brand-muted text-truncate mb-1.5">
                                        {{ ucfirst($property->type ?? 'Residence') }} · {{ $bedroomCount }} {{ \Illuminate\Support\Str::plural('bed', $bedroomCount) }}
                                    </p>

                                    <div class="d-flex align-items-baseline gap-1">
                                        <span class="properties-price fw-bold text-brand-ink">
                                            ₱{{ number_format((float) ($property->price_per_night ?? 0)) }}
                                        </span>
                                        <span class="properties-price-unit text-brand-muted">/ night</span>
                                    </div>
                                </div>

                            </article>
                        </a>
                    </div>
                @endforeach
            </div>

            @if(method_exists($properties, 'hasPages') && $properties->hasPages())
                <div class="d-flex justify-content-center mt-5 properties-pagination">
                    {{ $properties->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif

    </div>
</section>