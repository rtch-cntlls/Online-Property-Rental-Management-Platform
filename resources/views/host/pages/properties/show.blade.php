@extends('layouts.host')

@section('title', $property->title . ' • Host Dashboard')
@section('page_heading', 'Property Details')

@section('content')
@include('components.sweetAlert')

@php
    $imagesCollection = $property->images ?? collect();
    $imageCount = $imagesCollection->count();
    $firstImage = $imagesCollection->first();

    $rawStatus = strtolower(trim((string) ($property->status ?? 'available')));
    $statusMap = [
        'available' => ['class' => 'host-show-status-available', 'label' => 'Available'],
        'occupied'  => ['class' => 'host-show-status-occupied',  'label' => 'Occupied'],
        'suspended' => ['class' => 'host-show-status-suspended', 'label' => 'Suspended'],
    ];
    $statusBadge = $statusMap[$rawStatus] ?? ['class' => 'host-show-status-suspended', 'label' => ucfirst($rawStatus)];

    $nightlyRate = (float) ($property->price_per_night ?? 0);
    $cleaningFee = (float) ($property->cleaning_fee ?? 0);
    $serviceFee = (float) ($property->service_fee ?? 0);
    $minNights = max(1, (int) ($property->fixed_days ?? 1));

    $minStaySubtotal = ($nightlyRate * $minNights) + $cleaningFee + $serviceFee;
    $platformCut = $minStaySubtotal * 0.03;
    $estimatedNetPayout = max(0, $minStaySubtotal - $platformCut);

    $checkInFormatted = !empty($property->check_in_time)
        ? \Carbon\Carbon::parse($property->check_in_time)->format('h:i A')
        : '2:00 PM';
    $checkOutFormatted = !empty($property->check_out_time)
        ? \Carbon\Carbon::parse($property->check_out_time)->format('h:i A')
        : '12:00 PM';

    $amenitiesList = is_array($property->amenities)
        ? array_values(array_filter(array_map('trim', $property->amenities)))
        : [];
@endphp

<div class="host-prop-show-page">
    <!-- Top Breadcrumb & Action Bar -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb" class="mb-1">
                <ol class="breadcrumb host-show-breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('host.properties') }}" class="text-decoration-none">Properties</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Listing Overview</li>
                </ol>
            </nav>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h2 class="host-show-title fw-bold mb-0">{{ $property->title }}</h2>
                <span class="host-show-status-pill rounded-pill fw-semibold d-inline-flex align-items-center gap-2 {{ $statusBadge['class'] }}">
                    <span class="host-show-status-dot rounded-circle"></span>
                    <span>{{ $statusBadge['label'] }}</span>
                </span>
            </div>

            <p class="host-show-address mb-0 d-flex align-items-center gap-1">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <span>{{ $property->full_address }}</span>
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 align-self-start align-self-md-center">
            @if($imageCount > 0)
                <button type="button"
                        class="btn btn-sm host-show-gallery-btn rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                        data-bs-toggle="modal"
                        data-bs-target="#galleryModal">
                    <i class="bi bi-images"></i>
                    <span>Photos ({{ $imageCount }})</span>
                </button>
            @endif

            <button type="button"
                    class="btn btn-sm host-show-edit-btn rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#editPropertyModal">
                <i class="bi bi-pencil-square"></i>
                <span>Edit Listing</span>
            </button>
            @include('host.pages.properties.edit')
        </div>
    </div>

    <!-- Bento Media Showcase -->
    <div class="host-show-gallery-card rounded-3 bg-white border border-light shadow-sm p-2 mb-4 overflow-hidden">
        @if($imageCount > 0)
            <div class="row g-2">
                <div class="{{ $imageCount > 1 ? 'col-12 col-lg-8' : 'col-12' }}">
                    <div class="host-show-hero-frame position-relative rounded-3 overflow-hidden"
                         role="button"
                         tabindex="0"
                         data-bs-toggle="modal"
                         data-bs-target="#galleryModal">
                        <img src="{{ asset($firstImage->image_path) }}"
                             class="w-100 h-100 object-fit-cover host-show-media-img"
                             alt="{{ $property->title }} primary photo">

                        @if($imageCount === 1)
                            <span class="host-show-photo-badge rounded-2 fw-semibold d-inline-flex align-items-center gap-1 position-absolute bottom-0 end-0 m-3">
                                <i class="bi bi-camera"></i>
                                <span>1 Photo</span>
                            </span>
                        @endif
                    </div>
                </div>

                @if($imageCount > 1)
                    <div class="col-12 col-lg-4 d-none d-lg-block">
                        <div class="d-flex flex-column gap-2 h-100">
                            @foreach($imagesCollection->skip(1)->take(2) as $img)
                                <div class="host-show-side-frame position-relative rounded-3 overflow-hidden flex-fill"
                                     role="button"
                                     tabindex="0"
                                     data-bs-toggle="modal"
                                     data-bs-target="#galleryModal">
                                    <img src="{{ asset($img->image_path) }}"
                                         class="w-100 h-100 object-fit-cover host-show-media-img"
                                         alt="{{ $property->title }} gallery photo">

                                    @if($loop->last)
                                        <div class="host-show-more-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-white">
                                            <div class="text-center px-3">
                                                <i class="bi bi-grid-3x3-gap-fill d-block mb-1"></i>
                                                <span class="fw-semibold d-block">
                                                    @if($imageCount > 3)
                                                        +{{ $imageCount - 3 }} More Photos
                                                    @else
                                                        View All {{ $imageCount }} Photos
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @else
            <div class="host-show-empty-media rounded-3 d-flex flex-column align-items-center justify-content-center py-5">
                <i class="bi bi-image mb-2"></i>
                <p class="mb-0 fw-medium">No property photos uploaded yet</p>
            </div>
        @endif
    </div>

    <!-- Main Two-Column Insights & Specs Grid -->
    <div class="row g-4 mb-4">
        <!-- Left Column: Capacity Metrics, Narrative & Amenities -->
        <div class="col-12 col-lg-8 d-flex flex-column gap-4">
            <!-- Capacity KPI Row -->
            <div class="row g-3">
                <div class="col-6 col-sm-3">
                    <div class="host-show-spec-card rounded-3 bg-white border border-light shadow-sm p-3 h-100">
                        <span class="host-show-spec-label text-uppercase fw-bold d-block mb-2">Capacity</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="host-show-spec-icon rounded-2 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-people"></i>
                            </span>
                            <div>
                                <span class="host-show-spec-num fw-bold">{{ (int) ($property->max_guests ?? 1) }}</span>
                                <span class="host-show-spec-unit">Guests</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-sm-3">
                    <div class="host-show-spec-card rounded-3 bg-white border border-light shadow-sm p-3 h-100">
                        <span class="host-show-spec-label text-uppercase fw-bold d-block mb-2">Bedrooms</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="host-show-spec-icon rounded-2 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-door-closed"></i>
                            </span>
                            <div>
                                <span class="host-show-spec-num fw-bold">{{ (int) ($property->bedrooms ?? 0) }}</span>
                                <span class="host-show-spec-unit">Rooms</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-sm-3">
                    <div class="host-show-spec-card rounded-3 bg-white border border-light shadow-sm p-3 h-100">
                        <span class="host-show-spec-label text-uppercase fw-bold d-block mb-2">Sleeping</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="host-show-spec-icon rounded-2 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-lamp"></i>
                            </span>
                            <div>
                                <span class="host-show-spec-num fw-bold">{{ (int) ($property->beds ?? 0) }}</span>
                                <span class="host-show-spec-unit">Beds</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-sm-3">
                    <div class="host-show-spec-card rounded-3 bg-white border border-light shadow-sm p-3 h-100">
                        <span class="host-show-spec-label text-uppercase fw-bold d-block mb-2">Bathrooms</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="host-show-spec-icon rounded-2 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-droplet"></i>
                            </span>
                            <div>
                                <span class="host-show-spec-num fw-bold">{{ (int) ($property->bathrooms ?? 0) }}</span>
                                <span class="host-show-spec-unit">Baths</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Property Overview Narrative -->
            <div class="card border border-light bg-white rounded-3 shadow-sm">
                <div class="card-header bg-white border-bottom border-light px-4 py-3 d-flex align-items-center justify-content-between">
                    <h3 class="host-show-section-title fw-bold mb-0">About This Property</h3>
                    <span class="host-show-category-pill rounded-2 text-uppercase fw-bold">
                        {{ ucfirst((string) ($property->type ?? 'Property')) }}
                    </span>
                </div>
                <div class="card-body p-4">
                    @if(!empty(trim((string) ($property->description ?? ''))))
                        <p class="host-show-description mb-0">{{ trim((string) $property->description) }}</p>
                    @else
                        <p class="host-show-description-empty fst-italic mb-0">
                            No description provided for this listing. Click "Edit Listing" to add highlights for guests.
                        </p>
                    @endif
                </div>
            </div>

            <!-- Amenities & Offerings -->
            <div class="card border border-light bg-white rounded-3 shadow-sm">
                <div class="card-header bg-white border-bottom border-light px-4 py-3 d-flex align-items-center justify-content-between">
                    <h3 class="host-show-section-title fw-bold mb-0">Amenities &amp; Inclusions</h3>
                    <span class="host-show-amenity-count fw-semibold">
                        {{ count($amenitiesList) }} {{ \Illuminate\Support\Str::plural('Feature', count($amenitiesList)) }}
                    </span>
                </div>
                <div class="card-body p-4">
                    @if(count($amenitiesList) > 0)
                        <div class="row g-3">
                            @foreach($amenitiesList as $amenity)
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="host-show-amenity-chip rounded-3 border border-light px-3 py-2 d-flex align-items-center gap-2 h-100">
                                        <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                                        <span class="text-truncate fw-medium">{{ $amenity }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="host-show-description-empty fst-italic mb-0">
                            No amenities selected yet for this listing.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Pricing, Stay Rules & Payout Insights -->
        <div class="col-12 col-lg-4">
            <div class="card border border-light bg-white rounded-3 shadow-sm h-100">
                <div class="card-header bg-white border-bottom border-light px-4 py-3">
                    <span class="host-show-spec-label text-uppercase fw-bold d-block">Pricing &amp; Stay Policy</span>
                </div>

                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Nightly Rate Hero -->
                        <div class="pb-3 mb-3 border-bottom border-light">
                            <div class="d-flex align-items-baseline justify-content-between gap-2">
                                <div>
                                    <span class="host-show-rate-val fw-bold ">
                                        &#8369;{{ number_format($nightlyRate, 2) }}
                                    </span>
                                    <span class="host-show-rate-unit">/ night</span>
                                </div>
                            </div>
                        </div>

                        <!-- Check-in / Check-out Schedule Box -->
                        <div class="host-show-schedule-box rounded-3 border border-light p-3 mb-3">
                            <div class="row g-2 text-center">
                                <div class="col-6 border-end border-light">
                                    <span class="host-show-spec-label text-uppercase fw-bold d-block mb-1">Check-In</span>
                                    <span class="host-show-time-val fw-bold ">{{ $checkInFormatted }}</span>
                                </div>
                                <div class="col-6">
                                    <span class="host-show-spec-label text-uppercase fw-bold d-block mb-1">Check-Out</span>
                                    <span class="host-show-time-val fw-bold ">{{ $checkOutFormatted }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Policy Rows -->
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-light host-show-policy-row">
                            <span class="host-show-policy-key d-inline-flex align-items-center gap-2">
                                <i class="bi bi-calendar2-check"></i>
                                <span>Minimum Stay</span>
                            </span>
                            <span class="host-show-policy-val fw-bold">
                                {{ $minNights }} {{ \Illuminate\Support\Str::plural('night', $minNights) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-light host-show-policy-row">
                            <span class="host-show-policy-key d-inline-flex align-items-center gap-2">
                                <i class="bi bi-stars"></i>
                                <span>Cleaning Fee</span>
                            </span>
                            <span class="host-show-policy-val fw-semibold ">
                                &#8369;{{ number_format($cleaningFee, 2) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-2 mb-3 host-show-policy-row">
                            <span class="host-show-policy-key d-inline-flex align-items-center gap-2">
                                <i class="bi bi-shield-check"></i>
                                <span>Service Fee</span>
                            </span>
                            <span class="host-show-policy-val fw-semibold ">
                                &#8369;{{ number_format($serviceFee, 2) }}
                            </span>
                        </div>
                    </div>

                    <!-- Insightful Host Earnings Simulator Box -->
                    <div class="host-show-earnings-card rounded-3 border border-light p-3 mt-2">
                        <span class="host-show-spec-label text-uppercase fw-bold d-block mb-2">
                            Min-Stay Earnings Insight ({{ $minNights }} {{ \Illuminate\Support\Str::plural('Night', $minNights) }})
                        </span>

                        <div class="d-flex justify-content-between align-items-center mb-1 host-show-insight-line">
                            <span>Guest Booking Total</span>
                            <span class="fw-semibold ">&#8369;{{ number_format($minStaySubtotal, 2) }}</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2 host-show-insight-line">
                            <span>Platform Fee (3%)</span>
                            <span class="host-show-insight-fee fw-semibold ">- &#8369;{{ number_format($platformCut, 2) }}</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light host-show-insight-total">
                            <span class="fw-bold">Est. Net Payout</span>
                            <span class="host-show-insight-net fw-bold ">
                                &#8369;{{ number_format($estimatedNetPayout, 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Gallery Lightbox Modal -->
    @if($imageCount > 0)
        <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content rounded-3 border border-light shadow overflow-hidden bg-white">
                    <div class="modal-header host-show-modal-header border-bottom border-light px-4 py-3">
                        <h6 class="modal-title fw-bold mb-0" id="galleryModalLabel">
                            Property Gallery ({{ $imageCount }} {{ \Illuminate\Support\Str::plural('Photo', $imageCount) }})
                        </h6>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            @foreach($imagesCollection as $index => $image)
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="host-show-modal-thumb rounded-3 overflow-hidden border border-light shadow-sm position-relative">
                                        <img src="{{ asset($image->image_path) }}"
                                             class="w-100 h-100 object-fit-cover"
                                             alt="{{ $property->title }} photo {{ $index + 1 }}">
                                        <span class="host-show-photo-badge rounded-2 fw-semibold position-absolute bottom-0 end-0 m-2">
                                            #{{ $index + 1 }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection