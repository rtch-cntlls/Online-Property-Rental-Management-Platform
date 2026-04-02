@extends('layouts.host')
@section('title', 'Property Details • E-Rent')

@section('content')
@include('components.sweetAlert')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('host.properties') }}" class="text-decoration-none text-muted">Properties</a></li>
                <li class="breadcrumb-item active fw-semibold text-dark">Property Details</li>
            </ol>
        </nav>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-dark rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#editPropertyModal">
                <i class="bi bi-pencil-square me-2"></i>Edit Listing
            </button>
            @include('host.pages.properties.edit')
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mb-4">
                <h2 class="fw-bold text-dark mb-1">{{ $property->title }}</h2>
                <p class="text-secondary mb-0">
                    <i class="bi bi-geo-alt-fill text-primary me-1"></i> {{ $property->full_address }}
                </p>
            </div>

            <div class="row g-2 mb-5 position-relative">
                @if($property->images->isNotEmpty())
                    @php 
                        $imageCount = $property->images->count();
                        $firstImage = $property->images->first(); 
                    @endphp
                    
                    <div class="col-md-8">
                        <img src="{{ asset($firstImage->image_path) }}" class="img-main-hero w-100 shadow-sm clickable-gallery" alt="Main Photo" data-bs-toggle="modal" data-bs-target="#galleryModal">
                    </div>
            
                    <div class="col-md-4 d-none d-md-block">
                        <div class="d-flex flex-column gap-2 h-100">
                            @foreach($property->images->skip(1)->take(2) as $index => $img)
                                <div class="position-relative h-50">
                                    <img src="{{ asset($img->image_path) }}" class="img-side-hero shadow-sm w-100 h-100 clickable-gallery" alt="Property Photo" data-bs-toggle="modal" data-bs-target="#galleryModal">
                                    
                                    @if($loop->last && $imageCount > 3)
                                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center rounded-end-4" style="background: rgba(0,0,0,0.4); cursor: pointer;" data-bs-toggle="modal" data-bs-target="#galleryModal">
                                            <span class="text-white fw-bold"><i class="bi bi-grid-3x3-gap me-2"></i>View all {{ $imageCount }} photos</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
            
                    <div class="d-md-none mt-2">
                        <button class="btn btn-sm btn-light border w-100 rounded-pill" data-bs-toggle="modal" data-bs-target="#galleryModal">
                            <i class="bi bi-images me-2"></i>View all {{ $imageCount }} photos
                        </button>
                    </div>
                @else
                    <div class="col-12">
                        <div class="bg-light rounded-4 d-flex flex-column align-items-center justify-content-center border" style="height: 400px;">
                            <i class="bi bi-image text-muted fs-1"></i>
                            <p class="text-muted mt-2">No photos uploaded yet</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content border-0 rounded-4">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="fw-bold m-0">Property Gallery</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                @foreach($property->images as $image)
                                    <div class="col-md-6 col-lg-4">
                                        <img src="{{ asset($image->image_path) }}" class="img-fluid rounded-3 shadow-sm w-100 h-100" style="object-fit: cover; min-height: 250px;" alt="Property Image">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mb-5">
                <h5 class="fw-bold mb-3">About this place</h5>
                <p class="text-secondary leading-relaxed" style="white-space: pre-line;">
                    {{ $property->description ?? 'No description provided.' }}
                </p>
            </div>

            @if($property->amenities && is_array($property->amenities))
            <div class="mb-4">
                <h5 class="fw-bold mb-3">What this place offers</h5>
                <div class="row g-3">
                    @foreach($property->amenities as $amenity)
                        <div class="col-6 col-md-4">
                            <div class="d-flex align-items-center text-dark">
                                <i class="bi bi-check2-circle text-primary me-2"></i>
                                <span>{{ $amenity }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 2rem;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0">₱{{ number_format($property->price_per_night, 2) }} <span class="text-muted fw-normal fs-6"></span></h4>
                        <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3">{{ ucfirst($property->type) }}</span>
                    </div>

                    <div class="border rounded-3 mb-4 overflow-hidden">
                        <div class="row g-0 border-bottom">
                            <div class="col-6 p-3 border-end">
                                <label class="small fw-bold text-uppercase text-secondary" style="font-size: 10px;">Check-In</label>
                                <div class="fw-medium text-dark">{{ \Carbon\Carbon::parse($property->check_in_time)->format('h:i A') }}</div>
                            </div>
                            <div class="col-6 p-3">
                                <label class="small fw-bold text-uppercase text-secondary" style="font-size: 10px;">Check-Out</label>
                                <div class="fw-medium text-dark">{{ \Carbon\Carbon::parse($property->check_out_time)->format('h:i A') }}</div>
                            </div>
                        </div>
                        <div class="p-3 bg-light-subtle">
                            <label class="small fw-bold text-uppercase text-secondary" style="font-size: 10px;">Minimum Stay</label>
                            <div class="fw-medium text-dark">{{ $property->fixed_days ?? 1 }} {{ Str::plural('night', $property->fixed_days) }}</div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3">Property Logistics</h6>
                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex justify-content-between text-secondary">
                            <span><i class="bi bi-people me-2"></i>Max Guests</span>
                            <span class="fw-bold text-dark">{{ $property->max_guests }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-secondary">
                            <span><i class="bi bi-door-open me-2"></i>Bedrooms</span>
                            <span class="fw-bold text-dark">{{ $property->bedrooms }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-secondary">
                            <span><i class="bi bi-cup-hot me-2"></i>Beds</span>
                            <span class="fw-bold text-dark">{{ $property->beds }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-secondary">
                            <span><i class="bi bi-moisture me-2"></i>Bathrooms</span>
                            <span class="fw-bold text-dark">{{ $property->bathrooms }}</span>
                        </div>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <div class="d-flex flex-column gap-2">
                        @if($property->cleaning_fee)
                        <div class="d-flex justify-content-between small text-secondary">
                            <span>Cleaning Fee</span>
                            <span>₱{{ number_format($property->cleaning_fee, 2) }}</span>
                        </div>
                        @endif
                        @if($property->service_fee)
                        <div class="d-flex justify-content-between small text-secondary">
                            <span>Service Fee</span>
                            <span>₱{{ number_format($property->service_fee, 2) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection