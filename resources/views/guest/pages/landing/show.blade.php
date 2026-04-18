@extends('layouts.guest')
@section('title', $property->title)
@section('content')
@include('components.sweetAlert')
<div class="container py-4">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">{{ $property->title }}</h2>
        <div class="d-flex align-items-center gap-2 text-muted">
            <i class="bi bi-geo-alt"></i>
            <span class="text-decoration-underline small fw-medium">{{ $property->full_address }}</span>
            <span class="mx-1">·</span>
            <span class="small">{{ ucfirst($property->type) }}</span>
        </div>
    </div>
    @if($property->images->isNotEmpty())
        <div class="position-relative mb-5">
            <div class="row g-2 overflow-hidden rounded-4 shadow-sm" style="height: 450px;">
                <div class="col-md-6 h-100">
                    <img src="{{ asset($property->images[0]->image_path) }}" 
                        class="w-100 h-100 object-fit-cover hover-brightness cursor-pointer" 
                        data-bs-toggle="modal" data-bs-target="#allPhotosModal" alt="Main Photo">
                </div>
                
                <div class="col-md-6 h-100 d-none d-md-block">
                    <div class="row g-2 h-100">
                        @foreach($property->images->slice(1, 4) as $image)
                            <div class="col-6" style="height: 221px;">
                                <img src="{{ asset($image->image_path) }}" 
                                    class="w-100 h-100 object-fit-cover hover-brightness cursor-pointer" 
                                    data-bs-toggle="modal" data-bs-target="#allPhotosModal" alt="Gallery Photo">
                            </div>
                        @endforeach
                        
                        @for ($i = $property->images->count(); $i < 5; $i++)
                            <div class="col-6 bg-light d-flex align-items-center justify-content-center text-muted" style="height: 221px;">
                                <i class="bi bi-image"></i>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <button class="btn btn-white btn-sm position-absolute bottom-0 end-0 m-3 rounded-3 border shadow-sm fw-semibold px-3 py-2 bg-white hover-shadow" 
                    data-bs-toggle="modal" data-bs-target="#allPhotosModal" 
                    style="z-index: 5;">
                <i class="bi bi-grid-3x3-gap-fill me-2"></i> Show all photos
            </button>
        </div>
    @endif
    <div class="modal fade" id="allPhotosModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header border-0 sticky-top bg-white rounded-top-4 p-4 pb-0">
                    <h5 class="modal-title fw-bold">Photos of {{ $property->title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        @foreach($property->images as $image)
                            <div class="col-md-6 col-lg-4">
                                <div class="rounded-3 overflow-hidden shadow-sm h-100">
                                    <img src="{{ asset($image->image_path) }}" 
                                        class="w-100 object-fit-cover" 
                                        style="min-height: 250px; cursor: zoom-in;" 
                                        alt="Property Photo"
                                        onclick="window.open(this.src, '_blank')">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-4 mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Hosted by {{ $property->user->name ?? 'Host' }}</h4>
                    <p class="text-muted mb-0">
                        {{ $property->max_guests }} guests · {{ $property->bedrooms }} bedrooms · {{ $property->beds }} beds · {{ $property->bathrooms }} bathrooms
                    </p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode($property->user->name ?? 'H') }}&background=random" 
                     class="rounded-circle shadow-sm" width="56" height="56" alt="Host">
            </div>

            <div class="mb-5">
                <div class="d-flex align-items-start gap-3 mb-4">
                    <i class="bi bi-clock fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-0">Check-in / Check-out</h6>
                        <p class="text-muted small">
                            Check-in: <strong>{{ \Carbon\Carbon::parse($property->check_in_time)->format('h:i A') }}</strong> · 
                            Check-out: <strong>{{ \Carbon\Carbon::parse($property->check_out_time)->format('h:i A') }}</strong>
                        </p>
                    </div>
                </div>
                @if($property->fixed_days)
                <div class="d-flex align-items-start gap-3 mb-4">
                    <i class="bi bi-calendar-range fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-0">Stay Requirement</h6>
                        <p class="text-muted small">This host requires a minimum stay of <strong>{{ $property->fixed_days }} days</strong>.</p>
                    </div>
                </div>
                @endif
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-shield-check fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-0">Self check-in</h6>
                        <p class="text-muted small">Check yourself in with the keypad or lockbox.</p>
                    </div>
                </div>
            </div>
            <hr class="my-5 opacity-10">
            <div class="mb-5">
                <h5 class="fw-bold mb-3 text-uppercase tracking-tight" style="font-size: 14px;">About this space</h5>
                <p class="text-secondary leading-relaxed" style="white-space: pre-line;">
                    {{ $property->description }}
                </p>
            </div>
            <hr class="my-5 opacity-10">
            @if($property->amenities)
                <div class="mb-5">
                    <h5 class="fw-bold mb-4">What this place offers</h5>
                    <div class="row g-3">
                        @php
                            $amenityList = is_string($property->amenities) ? explode(',', $property->amenities) : $property->amenities;
                        @endphp
                        @foreach($amenityList as $amenity)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-check2-circle text-success"></i>
                                    <span class="text-secondary">{{ trim($amenity) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border rounded-4 shadow-sm p-4 sticky-top" style="top: 100px; z-index: 10;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="fs-3 fw-bold">₱{{ number_format($property->price_per_night) }}</span>
                        <span class="text-muted fs-6 fw-normal">/ night</span>
                    </div>
                </div>

                <div class="border rounded-3 mb-3">
                    <div class="p-2 px-3 border-bottom">
                        <label class="d-block small fw-bold text-uppercase" style="font-size: 10px;">Max Capacity</label>
                        <span class="small text-muted">{{ $property->max_guests }} guests allowed</span>
                    </div>
                    
                    <div class="p-2 px-3 border-bottom">
                        <label class="d-block small fw-bold text-uppercase" style="font-size: 10px;">Property Layout</label>
                        <div class="d-flex gap-2">
                            <span class="small text-muted">{{ $property->bedrooms }} Bedrooms</span>
                            <span class="small text-muted">•</span>
                            <span class="small text-muted">{{ $property->beds }} Bed(s)</span>
                            <span class="small text-muted">•</span>
                            <span class="small text-muted">{{ $property->bathrooms }} Bath</span>
                        </div>
                    </div>
                    
                    <div class="p-2 px-3">
                        <label class="d-block small fw-bold text-uppercase" style="font-size: 10px;">Minimum Stay</label>
                        <span class="small text-muted">{{ $property->fixed_days ?? 1 }} night(s)</span>
                    </div>
                </div>

                @if($existingReservation)
                    <button class="btn btn-light w-100 py-3 rounded-4 fw-bold mb-3 border text-secondary" disabled>
                        <i class="bi bi-clock-history me-2"></i>Request Sent (Pending Approval)
                    </button>
                    <p class="text-center small text-muted">The host is currently reviewing your request.</p>
                @else
                    <button class="btn btn-primary w-100 py-3 rounded-4 fw-bold fs-5 mb-3 shadow-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#reserveModal"
                            style="background: linear-gradient(to right, #ff385c, #e61e4d); border: none;">
                        Request to Book
                    </button>
                    <p class="text-center small text-muted">You won't be charged yet</p>
                @endif
                <div class="pricing-details">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-decoration-underline text-muted">
                            ₱{{ number_format($property->price_per_night) }} × <span class="selected-nights-count">1</span> night(s)
                        </span>
                        <span id="sidebar-subtotal">₱{{ number_format($property->price_per_night) }}</span>
                    </div>
                    @if($property->cleaning_fee > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-decoration-underline text-muted">Cleaning fee</span>
                            <span>₱{{ number_format($property->cleaning_fee) }}</span>
                        </div>
                    @endif
                    @if($property->service_fee > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-decoration-underline text-muted">Service fee</span>
                            <span>₱{{ number_format($property->service_fee) }}</span>
                        </div>
                    @endif
                    <hr class="my-3">
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span id="sidebar-total">₱{{ number_format($property->price_per_night + ($property->cleaning_fee ?? 0) + ($property->service_fee ?? 0)) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('guest.pages.landing.reserve')
@endsection