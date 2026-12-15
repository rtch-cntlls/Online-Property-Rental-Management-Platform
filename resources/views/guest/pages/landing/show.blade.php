@extends('layouts.guest')

@section('title', $property->title)

@section('content')
@include('components.sweetAlert')

@php
    $imagesCollection = $property->images ?? collect();
    $imageCount = $imagesCollection->count();
    $firstImage = $imagesCollection->first();

    $title = trim((string) ($property->title ?? 'Untitled Property'));
    $address = trim((string) ($property->full_address ?? ($property->address ?? 'Cebu City')));
    $type = ucfirst(trim((string) ($property->type ?? 'Residence')));

    $nightlyRate = (float) ($property->price_per_night ?? 0);
    $cleaningFee = (float) ($property->cleaning_fee ?? 0);
    $serviceFee = (float) ($property->service_fee ?? 0);
    $minNights = max(1, (int) ($property->fixed_days ?? 1));

    $oneNightTotal = $nightlyRate + $cleaningFee + $serviceFee;
    $minStayTotal = ($nightlyRate * $minNights) + $cleaningFee + $serviceFee;

    $checkInFormatted = !empty($property->check_in_time)
        ? \Carbon\Carbon::parse($property->check_in_time)->format('h:i A')
        : '2:00 PM';
    $checkOutFormatted = !empty($property->check_out_time)
        ? \Carbon\Carbon::parse($property->check_out_time)->format('h:i A')
        : '12:00 PM';

    $amenitiesRaw = $property->amenities ?? [];
    $amenityList = is_string($amenitiesRaw)
        ? explode(',', $amenitiesRaw)
        : (is_array($amenitiesRaw) ? $amenitiesRaw : []);
    $amenityList = array_values(array_filter(array_map('trim', $amenityList)));

    $reviewsCollection = $property->reviews ?? collect();
    $reviewCount = $reviewsCollection->count();
    $avgRating = $reviewCount > 0 ? number_format((float) $reviewsCollection->avg('rating'), 1) : null;

    $hostName = trim((string) ($property->user->name ?? 'Host'));
    $hostInitial = strtoupper(mb_substr($hostName !== '' ? $hostName : 'H', 0, 1));
    $hostEmail = $property->user->email ?? null;
    $hostPhone = $property->user->hostProfile->phone ?? null;
    $hostNationality = $property->user->hostProfile->nationality ?? null;
@endphp

<section class="guest-show-section py-4 py-lg-5"
         id="propertyDetailRoot"
         data-booked-dates='@json($bookedDates ?? [])'>
    <div class="container px-3 px-lg-5">

        <!-- Header -->
        <div class="pb-4 mb-4 border-bottom border-light">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb guest-show-breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('guest.properties.index') }}" class="text-decoration-none">Properties</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $type }}</li>
                </ol>
            </nav>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <h1 class="guest-show-title fw-bold mb-0">{{ $title }}</h1>

                <div class="d-flex align-items-center gap-2">
                    <span class="guest-show-type-pill rounded-2 text-uppercase fw-bold">{{ $type }}</span>
                    @if($avgRating)
                        <span class="guest-show-rating-pill rounded-pill fw-semibold d-inline-flex align-items-center gap-1">
                            <i class="bi bi-star-fill"></i>
                            <span>{{ $avgRating }}</span>
                            <span class="guest-show-rating-muted fw-normal">({{ $reviewCount }})</span>
                        </span>
                    @endif
                </div>
            </div>

            <p class="guest-show-address mb-0 d-flex align-items-center gap-1">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <span>{{ $address }}</span>
            </p>
        </div>

        <!-- Gallery -->
        @if($imageCount > 0)
            <div class="guest-show-gallery-wrap position-relative rounded-4 overflow-hidden border border-light mb-4 mb-lg-5">
                <div class="row g-2">
                    <div class="{{ $imageCount > 1 ? 'col-12 col-md-7' : 'col-12' }}">
                        <div class="guest-show-main-photo overflow-hidden"
                             role="button"
                             tabindex="0"
                             data-bs-toggle="modal"
                             data-bs-target="#allPhotosModal">
                            <img src="{{ asset($firstImage->image_path) }}"
                                 alt="{{ $title }} main photo"
                                 class="w-100 h-100 object-fit-cover guest-show-zoom-img">
                        </div>
                    </div>

                    @if($imageCount > 1)
                        <div class="col-md-5 d-none d-md-block">
                            <div class="d-flex flex-column gap-2 h-100">
                                @foreach($imagesCollection->slice(1, 2) as $img)
                                    <div class="guest-show-side-photo position-relative overflow-hidden rounded-3 flex-fill"
                                         role="button"
                                         tabindex="0"
                                         data-bs-toggle="modal"
                                         data-bs-target="#allPhotosModal">
                                        <img src="{{ asset($img->image_path) }}"
                                             alt="{{ $title }} view"
                                             class="w-100 h-100 object-fit-cover guest-show-zoom-img">

                                        @if($loop->last && $imageCount > 3)
                                            <div class="guest-show-more-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-white fw-semibold">
                                                <span>+{{ $imageCount - 3 }} more photos</span>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <button type="button"
                        class="btn btn-sm guest-show-photos-btn rounded-3 px-3 py-2 fw-semibold shadow-sm position-absolute bottom-0 end-0 m-3 d-inline-flex align-items-center gap-2"
                        data-bs-toggle="modal"
                        data-bs-target="#allPhotosModal">
                    <i class="bi bi-grid-3x3-gap"></i>
                    <span>All photos ({{ $imageCount }})</span>
                </button>
            </div>
        @endif

        <!-- Main Split Layout -->
        <div class="row g-4 g-lg-5 align-items-start">
            <!-- Left Editorial Column -->
            <div class="col-12 col-lg-8 order-2 order-lg-1">
                <!-- Host Strip -->
                <div class="d-flex align-items-center justify-content-between gap-3 pb-4 mb-4 border-bottom border-light">
                    <div>
                        <h2 class="guest-show-host-heading fw-bold mb-1">
                            Hosted by {{ $hostName }}
                        </h2>
                        <p class="guest-show-capacity-line mb-0">
                            Up to {{ (int) ($property->max_guests ?? 1) }} {{ \Illuminate\Support\Str::plural('guest', (int) ($property->max_guests ?? 1)) }}
                            &middot; {{ (int) ($property->bedrooms ?? 0) }} {{ \Illuminate\Support\Str::plural('bedroom', (int) ($property->bedrooms ?? 0)) }}
                            &middot; {{ (int) ($property->beds ?? 0) }} {{ \Illuminate\Support\Str::plural('bed', (int) ($property->beds ?? 0)) }}
                            &middot; {{ (int) ($property->bathrooms ?? 0) }} {{ \Illuminate\Support\Str::plural('bathroom', (int) ($property->bathrooms ?? 0)) }}
                        </p>
                    </div>

                    <span class="guest-show-host-avatar rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0">
                        {{ $hostInitial }}
                    </span>
                </div>

                <!-- Navigation Tabs -->
                <div class="mb-4">
                    <ul class="nav nav-pills guest-show-tabs gap-2" id="propertyTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2"
                                    id="desc-tab"
                                    data-bs-toggle="pill"
                                    data-bs-target="#desc-content"
                                    type="button"
                                    role="tab"
                                    aria-controls="desc-content"
                                    aria-selected="true">
                                <i class="bi bi-file-text"></i>
                                <span>Overview</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2"
                                    id="amenities-tab"
                                    data-bs-toggle="pill"
                                    data-bs-target="#amenities-content"
                                    type="button"
                                    role="tab"
                                    aria-controls="amenities-content"
                                    aria-selected="false">
                                <i class="bi bi-check2-circle"></i>
                                <span>Amenities ({{ count($amenityList) }})</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2"
                                    id="reviews-tab"
                                    data-bs-toggle="pill"
                                    data-bs-target="#reviews-content"
                                    type="button"
                                    role="tab"
                                    aria-controls="reviews-content"
                                    aria-selected="false">
                                <i class="bi bi-star"></i>
                                <span>Reviews ({{ $reviewCount }})</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Tab Content -->
                <div class="tab-content pb-4 mb-4 border-bottom border-light" id="propertyTabContent">
                    <!-- Overview -->
                    <div class="tab-pane fade show active" id="desc-content" role="tabpanel" aria-labelledby="desc-tab">
                        <div class="row g-3 pb-4 mb-4 border-bottom border-light">
                            <div class="col-12 col-sm-6">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="guest-show-info-icon rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                                        <i class="bi bi-clock"></i>
                                    </span>
                                    <div>
                                        <span class="guest-show-info-title fw-bold d-block">Check-In &amp; Check-Out</span>
                                        <span class="guest-show-info-copy">
                                            In after {{ $checkInFormatted }} &middot; Out before {{ $checkOutFormatted }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="guest-show-info-icon rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                                        <i class="bi bi-calendar2-check"></i>
                                    </span>
                                    <div>
                                        <span class="guest-show-info-title fw-bold d-block">Minimum Stay</span>
                                        <span class="guest-show-info-copy">
                                            {{ $minNights }} {{ \Illuminate\Support\Str::plural('night', $minNights) }} minimum per stay
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="guest-show-section-title fw-bold mb-2">About this place</h3>
                            @if(!empty(trim((string) ($property->description ?? ''))))
                                <p class="guest-show-description mb-0">{{ trim((string) $property->description) }}</p>
                            @else
                                <p class="guest-show-empty-text fst-italic mb-0">No description provided for this listing.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Amenities -->
                    <div class="tab-pane fade" id="amenities-content" role="tabpanel" aria-labelledby="amenities-tab">
                        <h3 class="guest-show-section-title fw-bold mb-3">What this place offers</h3>
                        @if(count($amenityList) > 0)
                            <div class="row g-2">
                                @foreach($amenityList as $amenity)
                                    <div class="col-12 col-sm-6">
                                        <div class="guest-show-amenity-row py-2 border-bottom border-light d-flex align-items-center gap-2">
                                            <i class="bi bi-check2 flex-shrink-0"></i>
                                            <span class="text-truncate fw-medium">{{ $amenity }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="guest-show-empty-text fst-italic mb-0">No amenities listed for this property.</p>
                        @endif
                    </div>

                    <!-- Reviews -->
                    <div class="tab-pane fade" id="reviews-content" role="tabpanel" aria-labelledby="reviews-tab">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <h3 class="guest-show-section-title fw-bold mb-0">Guest Reviews</h3>
                            @if($avgRating)
                                <span class="guest-show-rating-pill rounded-pill fw-semibold d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-star-fill"></i>
                                    <span>{{ $avgRating }} / 5.0</span>
                                </span>
                            @endif
                        </div>

                        @if($reviewsCollection->isEmpty())
                            <p class="guest-show-empty-text fst-italic mb-0">No reviews have been written for this property yet.</p>
                        @else
                            <div class="d-flex flex-column">
                                @foreach($reviewsCollection as $review)
                                    @php
                                        $reviewerName = trim((string) ($review->user->name ?? 'Guest'));
                                        $reviewerInitial = strtoupper(mb_substr($reviewerName !== '' ? $reviewerName : 'G', 0, 1));
                                        $stars = max(0, min(5, (int) ($review->rating ?? 0)));
                                    @endphp
                                    <div class="py-3 {{ !$loop->last ? 'border-bottom border-light' : '' }}">
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="guest-show-review-avatar rounded-circle d-inline-flex align-items-center justify-content-center fw-bold">
                                                    {{ $reviewerInitial }}
                                                </span>
                                                <div>
                                                    <span class="d-block fw-semibold guest-show-reviewer-name">{{ $reviewerName }}</span>
                                                    <span class="d-block guest-show-review-date">
                                                        {{ optional($review->created_at)->format('F Y') }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="guest-show-stars d-inline-flex align-items-center gap-1" aria-label="{{ $stars }} out of 5 stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="bi {{ $i <= $stars ? 'bi-star-fill' : 'bi-star guest-show-star-empty' }}"></i>
                                                @endfor
                                            </div>
                                        </div>

                                        <p class="guest-show-review-comment mb-0">
                                            {{ $review->comment ?: 'No written comment provided.' }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Host Contact -->
                <div>
                    <h3 class="guest-show-section-title fw-bold mb-3">Host Information</h3>
                    <div class="d-flex flex-column gap-2 guest-show-host-meta">
                        @if($hostEmail)
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-envelope"></i>
                                <span class="text-break">{{ $hostEmail }}</span>
                            </div>
                        @endif
                        @if($hostPhone)
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-telephone"></i>
                                <span>{{ $hostPhone }}</span>
                            </div>
                        @endif
                        @if($hostNationality)
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-globe2"></i>
                                <span>{{ $hostNationality }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Booking & Availability Column (Flat Panel, No Cards) -->
            <div class="col-12 col-lg-4 order-1 order-lg-2">
                <div class="guest-show-sticky-stack d-flex flex-column gap-4">
                    <div class="guest-show-booking-panel rounded-4 border border-light p-4">
                        <div class="d-flex align-items-baseline justify-content-between gap-2 pb-3 mb-3 border-bottom border-light">
                            <div>
                                <span class="guest-show-price fw-bold ">
                                    &#8369;{{ number_format($nightlyRate, 0) }}
                                </span>
                                <span class="guest-show-price-unit">/ night</span>
                            </div>
                            <span class="guest-show-min-badge rounded-2 fw-semibold">
                                {{ $minNights }}d min stay
                            </span>
                        </div>

                        <div class="pb-3 mb-3 border-bottom border-light">
                            <div class="d-flex justify-content-between align-items-center mb-2 guest-show-summary-row">
                                <span>Max Guests</span>
                                <span class="fw-semibold">{{ (int) ($property->max_guests ?? 1) }} guests</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2 guest-show-summary-row">
                                <span>Layout</span>
                                <span class="fw-semibold">
                                    {{ (int) ($property->bedrooms ?? 0) }} bd &middot; {{ (int) ($property->beds ?? 0) }} bed &middot; {{ (int) ($property->bathrooms ?? 0) }} ba
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center guest-show-summary-row">
                                <span>Min. Stay Estimate</span>
                                <span class="fw-bold ">&#8369;{{ number_format($minStayTotal, 0) }}</span>
                            </div>
                        </div>

                        @if($existingReservation)
                            <button type="button"
                                    class="btn btn-sm guest-show-pending-btn w-100 rounded-3 py-2 fw-semibold mb-2"
                                    disabled>
                                <i class="bi bi-hourglass-split me-1"></i> Booking Pending Approval
                            </button>
                            <p class="guest-show-helper-note text-center mb-3">
                                Your reservation request is awaiting host confirmation.
                            </p>
                        @else
                            <button type="button"
                                    class="btn btn-sm guest-show-book-btn w-100 rounded-3 py-2 fw-semibold mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#reserveModal">
                                Request to Book
                            </button>
                            <p class="guest-show-helper-note text-center mb-3">
                                You will not be charged until the host reviews your request.
                            </p>
                        @endif

                        <div class="pt-3 border-top border-light">
                            <div class="d-flex justify-content-between align-items-center mb-2 guest-show-breakdown-line">
                                <span>Nightly rate (1 night)</span>
                                <span class="">&#8369;{{ number_format($nightlyRate, 2) }}</span>
                            </div>

                            @if($cleaningFee > 0)
                                <div class="d-flex justify-content-between align-items-center mb-2 guest-show-breakdown-line">
                                    <span>Cleaning fee</span>
                                    <span class="">&#8369;{{ number_format($cleaningFee, 2) }}</span>
                                </div>
                            @endif

                            @if($serviceFee > 0)
                                <div class="d-flex justify-content-between align-items-center mb-2 guest-show-breakdown-line">
                                    <span>Service fee</span>
                                    <span class="">&#8369;{{ number_format($serviceFee, 2) }}</span>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light guest-show-breakdown-total">
                                <span class="fw-bold">1-Night Total</span>
                                <span class="fw-bold ">&#8369;{{ number_format($oneNightTotal, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="guest-show-calendar-panel rounded-4 border border-light p-4">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <span class="guest-show-eyebrow text-uppercase fw-bold">
                                Availability Calendar
                            </span>
                            <div class="d-flex align-items-center gap-3 guest-show-cal-legend">
                                <span class="d-inline-flex align-items-center gap-1">
                                    <span class="guest-show-cal-dot guest-show-cal-dot-open"></span>
                                    <span>Available</span>
                                </span>
                                <span class="d-inline-flex align-items-center gap-1">
                                    <span class="guest-show-cal-dot guest-show-cal-dot-booked"></span>
                                    <span>Booked</span>
                                </span>
                            </div>
                        </div>

                        <div id="inline-availability-calendar"></div>

                        <p class="guest-show-helper-note text-center mt-3 mb-0">
                            Strikethrough dates are already booked.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@if($imageCount > 0)
    <div class="modal fade" id="allPhotosModal" tabindex="-1" aria-labelledby="allPhotosModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border border-light shadow overflow-hidden bg-white">
                <div class="modal-header guest-show-modal-header border-bottom border-light px-4 py-3">
                    <h6 class="modal-title fw-bold mb-0 text-truncate" id="allPhotosModalLabel">
                        Photo Gallery &mdash; {{ $title }}
                    </h6>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 guest-show-modal-body">
                    <div class="row g-3">
                        @foreach($imagesCollection as $image)
                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="guest-show-modal-thumb rounded-3 overflow-hidden border border-light bg-white">
                                    <a href="{{ asset($image->image_path) }}" target="_blank" rel="noopener" class="d-block w-100 h-100">
                                        <img src="{{ asset($image->image_path) }}"
                                             alt="{{ $title }} photo"
                                             class="w-100 h-100 object-fit-cover">
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

@include('guest.pages.landing.reserve')
<script src="{{ asset('script/guest/reserveModal.js') }}"></script>
<script src="{{ asset('script/guest/propertyShow.js') }}"></script>
@endsection