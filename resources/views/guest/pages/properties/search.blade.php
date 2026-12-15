@extends('layouts.guest')
@section('title', 'Search Properties')
@section('content')
@include('components.sweetAlert')

<section class="search-results-section py-5">
    <div class="container px-3 px-lg-5 my-lg-2">

        @php
            $totalCount = method_exists($properties, 'total') ? $properties->total() : $properties->count();
            $hasActiveFilters = request()->filled('search') || request()->filled('type') || request()->filled('max_price');
        @endphp

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 pb-3 border-bottom search-header-bar">
            <div>
                <span class="search-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-1">
                    Search Results
                </span>
                <h1 class="search-heading fw-bold text-brand-ink mb-1">
                    Available Properties
                </h1>
                <p class="search-summary text-brand-muted mb-0">
                    Showing <strong class="text-brand-ink">{{ $totalCount }}</strong>
                    {{ \Illuminate\Support\Str::plural('result', $totalCount) }} for your search
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                @if($hasActiveFilters)
                    <a href="{{ route('guest.properties.index') }}" class="btn btn-brand-outline btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none">
                        Clear Filters
                    </a>
                @endif
                <a href="{{ route('guest.landing') }}#searchLocation" class="btn btn-brand-primary btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2">
                    <i class="bi bi-sliders2"></i>
                    <span>Refine Search</span>
                </a>
            </div>
        </div>

        @if($hasActiveFilters)
            <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                <span class="search-filter-caption text-brand-muted fw-semibold">Active filters:</span>

                @if(request()->filled('search'))
                    <span class="search-filter-chip rounded-pill d-inline-flex align-items-center gap-1">
                        <i class="bi bi-geo-alt"></i>
                        <span>{{ request('search') }}</span>
                    </span>
                @endif

                @if(request()->filled('type'))
                    <span class="search-filter-chip rounded-pill d-inline-flex align-items-center gap-1">
                        <i class="bi bi-building"></i>
                        <span>{{ request('type') }}</span>
                    </span>
                @endif

                @if(request()->filled('max_price'))
                    <span class="search-filter-chip rounded-pill d-inline-flex align-items-center gap-1">
                        <i class="bi bi-wallet2"></i>
                        <span>Up to &#8369;{{ number_format((float) request('max_price')) }} / night</span>
                    </span>
                @endif
            </div>
        @endif

        @if($properties->isEmpty())
            <div class="search-empty-box text-center py-5 px-4 rounded-4 border bg-brand-surface">
                <img src="{{ asset('images/house.svg') }}" alt="No matching properties" width="112" class="mb-3 search-empty-img">
                <h2 class="search-empty-title fw-bold text-brand-ink mb-1">No results found</h2>
                <p class="search-empty-copy text-brand-muted mx-auto mb-4">
                    Try adjusting your location, property type, or budget filters to find more stays.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('guest.properties.index') }}" class="btn btn-brand-primary rounded-3 px-4 py-2 fw-semibold text-decoration-none">
                        Browse All Properties
                    </a>
                    <a href="{{ route('guest.landing') }}" class="btn btn-brand-outline rounded-3 px-4 py-2 fw-semibold text-decoration-none">
                        Back to Home
                    </a>
                </div>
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

                        $title = trim((string) ($property->title ?? 'Untitled Property'));
                        $location = trim((string) ($property->full_address ?? ($property->address ?? 'Cebu City')));
                        $type = ucfirst(trim((string) ($property->type ?? 'Residence')));
                        $bedrooms = max(0, (int) ($property->bedrooms ?? 0));
                        $nightlyRate = (float) ($property->price_per_night ?? 0);
                        $minDays = !empty($property->fixed_days) ? max(1, (int) $property->fixed_days) : null;
                    @endphp

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="{{ route('guest.property.show', $property->id) }}"
                           class="property-card-link text-decoration-none d-block h-100">
                            <article class="property-card h-100 d-flex flex-column">
                                <div class="property-media-frame rounded-3 overflow-hidden border mb-3">
                                    @if($imageUrl)
                                        <img src="{{ asset($imageUrl) }}"
                                             alt="{{ $title }}"
                                             class="w-100 h-100 object-fit-cover property-card-img"
                                             loading="lazy">
                                    @else
                                        <div class="property-placeholder w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <i class="bi bi-building mb-1"></i>
                                            <span>No photo</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="property-card-body d-flex flex-column flex-grow-1">
                                    <h3 class="property-title fw-bold text-truncate mb-1" title="{{ $title }}">
                                        {{ $title }}
                                    </h3>

                                    <p class="property-location text-truncate mb-1" title="{{ $location }}">
                                        {{ $location }}
                                    </p>

                                    <p class="property-spec text-truncate mb-2">
                                        {{ $type }}
                                        @if($bedrooms > 0)
                                            &middot; {{ $bedrooms }} {{ \Illuminate\Support\Str::plural('bedroom', $bedrooms) }}
                                        @endif
                                    </p>

                                    <div class="mt-auto pt-1 d-flex align-items-baseline justify-content-between gap-2">
                                        <div>
                                            <span class="property-price fw-bold">
                                                &#8369;{{ number_format($nightlyRate, 0) }}
                                            </span>
                                            <span class="property-price-unit">/ night</span>
                                        </div>

                                        @if($minDays)
                                            <span class="property-stay-tag fw-medium">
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
                <div class="d-flex justify-content-center mt-5 search-pagination">
                    {{ $properties->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif

    </div>
</section>
@endsection