@extends('layouts.guest')

@section('title', 'Properties')

@section('content')
@include('components.sweetAlert')

<section class="properties-index-section py-5">
    <div class="container px-3 px-lg-5 my-lg-2">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
            <div>
                <span class="properties-eyebrow text-uppercase fw-bold d-block mb-1">
                    All Listings
                </span>
                <h1 class="properties-heading fw-bold mb-0">
                    Explore Properties
                </h1>
            </div>

            @if(method_exists($properties, 'total'))
                <span class="properties-count">
                    {{ $properties->total() }} {{ \Illuminate\Support\Str::plural('property', $properties->total()) }} available
                </span>
            @endif
        </div>

        @if($properties->isEmpty())
            <div class="properties-empty-box text-center py-5 px-4 rounded-4 border">
                <img src="{{ asset('images/house.svg') }}"
                     alt="No properties found"
                     width="104"
                     class="mb-3 properties-empty-img">
                <h2 class="properties-empty-title fw-bold mb-1">No properties found</h2>
                <p class="properties-empty-copy mx-auto mb-4">Try adjusting your filters or search criteria.</p>
                <a href="{{ route('guest.properties.index') }}"
                   class="btn btn-sm properties-clear-btn rounded-3 px-4 py-2 fw-semibold text-decoration-none">
                    Clear all filters
                </a>
            </div>
        @else
            <div class="row g-4">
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
                        $title = trim((string) ($property->title ?? 'Untitled Property'));
                        $location = trim((string) ($property->full_address ?? ($property->address ?? 'Cebu City')));
                        $type = ucfirst(trim((string) ($property->type ?? 'Residence')));
                        $bedroomCount = max(0, (int) ($property->bedrooms ?? 0));
                        $nightlyRate = (float) ($property->price_per_night ?? 0);
                        $minDays = !empty($property->fixed_days) ? max(1, (int) $property->fixed_days) : null;
                        $reviewCount = $property->reviews ? $property->reviews->count() : 0;
                        $avgRating = $reviewCount > 0 ? number_format((float) $property->reviews->avg('rating'), 1) : null;
                    @endphp

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="{{ route('guest.property.show', $property->id) }}"
                           class="properties-card-link text-decoration-none d-block h-100">
                            <article class="properties-card h-100 d-flex flex-column">
                                <div class="properties-media-frame position-relative rounded-3 overflow-hidden border mb-3">
                                    @if($imageUrl)
                                        <img src="{{ asset($imageUrl) }}"
                                             alt="{{ $title }}"
                                             class="w-100 h-100 object-fit-cover properties-card-img"
                                             loading="lazy">
                                    @else
                                        <div class="properties-placeholder w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <i class="bi bi-building mb-1"></i>
                                            <span>No photo</span>
                                        </div>
                                    @endif

                                    @if($isNew)
                                        <span class="properties-new-badge position-absolute top-0 start-0 m-2 rounded-2 fw-semibold">
                                            New
                                        </span>
                                    @endif
                                </div>

                                <div class="properties-card-body d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <h2 class="properties-title fw-bold text-truncate mb-0" title="{{ $title }}">
                                            {{ $title }}
                                        </h2>

                                        <span class="properties-rating d-inline-flex align-items-center gap-1 flex-shrink-0 fw-semibold">
                                            <i class="bi bi-star-fill properties-star-icon" aria-hidden="true"></i>
                                            @if($avgRating)
                                                <span>{{ $avgRating }}</span>
                                                <span class="properties-rating-count fw-normal">({{ $reviewCount }})</span>
                                            @else
                                                <span class="properties-rating-new fw-medium">New</span>
                                            @endif
                                        </span>
                                    </div>

                                    <p class="properties-location text-truncate mb-1" title="{{ $location }}">
                                        {{ $location }}
                                    </p>

                                    <p class="properties-spec text-truncate mb-2">
                                        {{ $type }}
                                        @if($bedroomCount > 0)
                                            &middot; {{ $bedroomCount }} {{ \Illuminate\Support\Str::plural('bedroom', $bedroomCount) }}
                                        @endif
                                    </p>

                                    <div class="mt-auto pt-1 d-flex align-items-baseline justify-content-between gap-2">
                                        <div>
                                            <span class="properties-price fw-bold">
                                                &#8369;{{ number_format($nightlyRate, 0) }}
                                            </span>
                                            <span class="properties-price-unit">/ night</span>
                                        </div>

                                        @if($minDays)
                                            <span class="properties-stay-tag fw-medium">
                                                {{ $minDays }}d min
                                            </span>
                                        @endif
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
@endsection