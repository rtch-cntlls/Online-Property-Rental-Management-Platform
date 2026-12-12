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
                    <a href="{{ route('guest.properties.index') }}" class="btn btn-brand-outline btn-sm rounded-pill px-3 py-1.5 fw-semibold">
                        Clear Filters
                    </a>
                @endif
                <a href="{{ route('guest.landing') }}#searchLocation" class="btn btn-brand-primary btn-sm rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1">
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
                        <span>Up to ₱{{ number_format((float) request('max_price')) }} / night</span>
                    </span>
                @endif
            </div>
        @endif

        @if($properties->isEmpty())
            <div class="search-empty-box text-center py-5 px-3 rounded-4 border bg-brand-surface">
                <img src="{{ asset('images/house.svg') }}" alt="No matching properties" width="128" class="mb-3 search-empty-img">
                <h2 class="search-empty-title fw-bold text-brand-ink mb-1">No results found</h2>
                <p class="search-empty-copy text-brand-muted mx-auto mb-4">
                    Try adjusting your location, property type, or budget filters to find more stays.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('guest.properties.index') }}" class="btn btn-brand-primary rounded-pill px-4 py-2 fw-semibold">
                        Browse All Properties
                    </a>
                    <a href="{{ route('guest.landing') }}" class="btn btn-brand-outline rounded-pill px-4 py-2 fw-semibold">
                        Back to Home
                    </a>
                </div>
            </div>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach($properties as $property)
                    <div class="col">
                        @include('components.property-card', ['property' => $property])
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