@extends('layouts.host')

@section('title', 'My Properties')
@section('page_heading', 'My Properties')

@section('content')
@include('components.sweetAlert')

<div class="host-props-page">
    <!-- Top Portfolio Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="host-props-title fw-bold mb-0">
                    Property Portfolio
                </h2>
                @if(method_exists($properties, 'total'))
                    <span class="host-props-count-pill rounded-pill fw-bold px-2 py-1">
                        {{ $properties->total() }} {{ \Illuminate\Support\Str::plural('Unit', $properties->total()) }}
                    </span>
                @endif
            </div>
            <p class="host-props-subtitle mb-0">
                Manage listing availability, nightly pricing, and unit configurations across your portfolio.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 align-self-start align-self-md-center">
            <a href="{{ route('host.properties.create') }}"
               class="btn btn-sm host-add-btn rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-plus-lg"></i>
                <span>Add Property</span>
            </a>
        </div>
    </div>

    @if($properties->isEmpty())
        <!-- Empty State -->
        <div class="host-props-empty rounded-3 bg-white border border-light shadow-sm text-center py-5 px-4 my-3">
            <div class="host-props-empty-icon rounded-3 d-inline-flex align-items-center justify-content-center mb-3">
                <i class="bi bi-buildings"></i>
            </div>
            <h3 class="host-props-empty-title fw-bold mb-1">
                No properties listed yet
            </h3>
            <p class="host-props-empty-desc mx-auto mb-4">
                Your rental portfolio is currently empty. Publish your first property listing to start accepting guest reservations.
            </p>
            <a href="{{ route('host.properties.create') }}"
               class="btn btn-sm host-add-btn rounded-3 px-4 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Add Your First Property</span>
            </a>
        </div>
    @else
        <!-- Property Grid -->
        <div class="row g-4">
            @foreach($properties as $property)
                @php
                    $imagesCollection = $property->images ?? collect();
                    $photoCount = $imagesCollection->count();
                    $firstImage = $imagesCollection->first();
                    $imageUrl = ($firstImage && !empty($firstImage->image_path)) ? asset($firstImage->image_path) : '';

                    $rawStatus = strtolower(trim((string) ($property->status ?? 'available')));
                    $statusMap = [
                        'available' => ['class' => 'host-prop-status-available', 'label' => 'Available'],
                        'occupied'  => ['class' => 'host-prop-status-occupied',  'label' => 'Occupied'],
                        'suspended' => ['class' => 'host-prop-status-suspended', 'label' => 'Suspended'],
                    ];
                    $statusBadge = $statusMap[$rawStatus] ?? ['class' => 'host-prop-status-suspended', 'label' => ucfirst($rawStatus)];

                    $propTitle = trim((string) ($property->title ?? 'Untitled Listing'));
                    $propType = trim((string) ($property->type ?? 'Property'));
                    $propAddress = trim((string) ($property->full_address ?? 'Address not specified'));
                    $nightlyPrice = (float) ($property->price_per_night ?? 0);

                    $maxGuests = (int) ($property->max_guests ?? 1);
                    $bedrooms = (int) ($property->bedrooms ?? 0);
                    $bathrooms = (int) ($property->bathrooms ?? 0);
                    $minStayLabel = !empty($property->fixed_days)
                        ? ((int) $property->fixed_days . 'd min')
                        : 'Flexible';
                @endphp

                <div class="col-12 col-md-6 col-xl-4">
                    <article class="card host-prop-card rounded-3 bg-white border border-light shadow-sm h-100 overflow-hidden d-flex flex-column">
                        <!-- 16:9 Cover Media -->
                        <div class="position-relative ratio ratio-16x9 host-prop-media-wrap overflow-hidden">
                            <a href="{{ route('host.properties.show', $property->id) }}"
                               class="d-block w-100 h-100 text-decoration-none">
                                @if($imageUrl !== '')
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $propTitle }}"
                                         class="w-100 h-100 object-fit-cover host-prop-img">
                                @else
                                    <div class="w-100 h-100 host-prop-no-img d-flex flex-column align-items-center justify-content-center">
                                        <i class="bi bi-image mb-1"></i>
                                        <span>No cover image</span>
                                    </div>
                                @endif
                            </a>

                            <!-- Top-Left Status Badge -->
                            <span class="host-prop-status-badge rounded-pill fw-semibold d-inline-flex align-items-center gap-2 position-absolute top-0 start-0 m-3 {{ $statusBadge['class'] }}">
                                <span class="host-prop-status-dot rounded-circle"></span>
                                <span>{{ $statusBadge['label'] }}</span>
                            </span>

                            <!-- Bottom-Right Photo Count Pill -->
                            @if($photoCount > 0)
                                <span class="host-prop-photo-pill rounded-2 fw-semibold d-inline-flex align-items-center gap-1 position-absolute bottom-0 end-0 m-3">
                                    <i class="bi bi-images"></i>
                                    <span>{{ $photoCount }}</span>
                                </span>
                            @endif
                        </div>

                        <!-- Card Content -->
                        <div class="card-body p-4 d-flex flex-column flex-grow-1">
                            <!-- Category & Nightly Price Row -->
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="host-prop-category-tag rounded-2 text-uppercase fw-bold">
                                    {{ $propType }}
                                </span>

                                <div class="host-prop-price-wrap text-end">
                                    <span class="host-prop-price fw-bold">
                                        &#8369;{{ number_format($nightlyPrice, 0) }}
                                    </span>
                                    <span class="host-prop-price-unit">/ night</span>
                                </div>
                            </div>

                            <!-- Title -->
                            <h3 class="host-prop-title fw-bold text-truncate mb-1" title="{{ $propTitle }}">
                                <a href="{{ route('host.properties.show', $property->id) }}"
                                   class="text-decoration-none host-prop-title-link">
                                    {{ $propTitle }}
                                </a>
                            </h3>

                            <!-- Address -->
                            <p class="host-prop-address text-truncate mb-3 d-flex align-items-center gap-1" title="{{ $propAddress }}">
                                <i class="bi bi-geo-alt flex-shrink-0"></i>
                                <span class="text-truncate">{{ $propAddress }}</span>
                            </p>

                            <!-- Structured Capacity Specs Bar -->
                            <div class="host-prop-specs-grid rounded-3 border border-light px-3 py-2 mb-3 d-flex align-items-center justify-content-between gap-2">
                                <span class="host-prop-spec-item d-inline-flex align-items-center gap-1" title="Maximum Guests">
                                    <i class="bi bi-people"></i>
                                    <span>{{ $maxGuests }}</span>
                                </span>
                                <span class="host-prop-spec-sep" aria-hidden="true"></span>
                                <span class="host-prop-spec-item d-inline-flex align-items-center gap-1" title="Bedrooms">
                                    <i class="bi bi-door-closed"></i>
                                    <span>{{ $bedrooms }} {{ \Illuminate\Support\Str::plural('Bed', $bedrooms) }}</span>
                                </span>
                                <span class="host-prop-spec-sep" aria-hidden="true"></span>
                                <span class="host-prop-spec-item d-inline-flex align-items-center gap-1" title="Bathrooms">
                                    <i class="bi bi-droplet"></i>
                                    <span>{{ $bathrooms }} Bath</span>
                                </span>
                                <span class="host-prop-spec-sep" aria-hidden="true"></span>
                                <span class="host-prop-spec-item d-inline-flex align-items-center gap-1" title="Minimum Stay">
                                    <i class="bi bi-calendar2-check"></i>
                                    <span>{{ $minStayLabel }}</span>
                                </span>
                            </div>

                            <!-- Footer Actions -->
                            <div class="mt-auto pt-3 border-top border-light d-flex align-items-center justify-content-between gap-2">
                                <a href="{{ route('host.properties.show', $property->id) }}"
                                   class="btn btn-sm host-manage-listing-btn rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center justify-content-center gap-2 flex-grow-1">
                                    <span>Manage Listing</span>
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>

                                <button type="button"
                                        class="btn btn-sm host-delete-prop-btn rounded-3 px-3 py-2 delete-property-btn"
                                        title="Delete Property"
                                        aria-label="Delete {{ $propTitle }}"
                                        data-id="{{ $property->id }}"
                                        data-title="{{ $propTitle }}">
                                    <i class="bi bi-trash3"></i>
                                </button>

                                <form id="delete-form-{{ $property->id }}"
                                      action="{{ route('host.properties.destroy', $property->id) }}"
                                      method="POST"
                                      class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        @if(method_exists($properties, 'hasPages') && $properties->hasPages())
            <div class="d-flex justify-content-center mt-4 pt-2">
                {!! $properties->withQueryString()->links('pagination::bootstrap-5') !!}
            </div>
        @endif
    @endif
</div>
    <script src="{{ asset('script/host/property/hostPropertyAction.js') }}"></script>
@endsection