@extends('layouts.host')
@section('title', 'Property Details • E-Rent')

@section('content')
@include('components.sweetAlert')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <nav aria-label="breadcrumb" style="font-size: 0.8rem;">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('host.properties') }}" class="text-decoration-none text-muted">Properties</a></li>
                <li class="breadcrumb-item active fw-medium text-dark">Property Details</li>
            </ol>
        </nav>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-dark btn-xs px-3 py-1" style="font-size: 0.75rem;" data-bs-toggle="modal" data-bs-target="#editPropertyModal">
                <i class="bi bi-pencil-square me-1"></i>Edit Listing
            </button>
            @include('host.pages.properties.edit')
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="mb-4">
                <h5 class="fw-bold text-dark mb-1" style="font-size: 1.25rem;">{{ $property->title }}</h5>
                <p class="text-secondary mb-0" style="font-size: 0.85rem;">
                    <i class="bi bi-geo-alt-fill text-primary me-1"></i> {{ $property->full_address }}
                </p>
            </div>

            <div class="row g-2 mb-4 position-relative">
                @if($property->images->isNotEmpty())
                    @php 
                        $imageCount = $property->images->count();
                        $firstImage = $property->images->first(); 
                    @endphp
                    
                    <div class="col-md-8">
                        <img src="{{ asset($firstImage->image_path) }}" class="img-main-hero w-100 shadow-sm clickable-gallery rounded-3" alt="Main Photo" data-bs-toggle="modal" data-bs-target="#galleryModal" style="object-fit: cover; height: 350px;">
                    </div>
            
                    <div class="col-md-4 d-none d-md-block">
                        <div class="d-flex flex-column gap-2 h-100">
                            @foreach($property->images->skip(1)->take(2) as $index => $img)
                                <div class="position-relative" style="height: 171px;">
                                    <img src="{{ asset($img->image_path) }}" class="img-side-hero shadow-sm w-100 h-100 clickable-gallery rounded-3" alt="Property Photo" data-bs-toggle="modal" data-bs-target="#galleryModal" style="object-fit: cover;">
                                    
                                    @if($loop->last && $imageCount > 3)
                                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center rounded-3" style="background: rgba(0,0,0,0.4); cursor: pointer;" data-bs-toggle="modal" data-bs-target="#galleryModal">
                                            <span class="text-white fw-medium" style="font-size: 0.8rem;"><i class="bi bi-grid-3x3-gap me-1.5"></i>View all {{ $imageCount }} photos</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
            
                    <div class="d-md-none mt-2">
                        <button class="btn btn-sm btn-light border w-100 rounded-pill" style="font-size: 0.8rem;" data-bs-toggle="modal" data-bs-target="#galleryModal">
                            <i class="bi bi-images me-1.5"></i>View all {{ $imageCount }} photos
                        </button>
                    </div>
                @else
                    <div class="col-12">
                        <div class="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center border" style="height: 350px;">
                            <i class="bi bi-image text-muted fs-3"></i>
                            <p class="text-muted mt-2" style="font-size: 0.85rem;">No photos uploaded yet</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content border-0 rounded-4">
                        <div class="modal-header border-0 pb-0">
                            <h6 class="fw-bold m-0" style="font-size: 1rem;">Property Gallery</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                @foreach($property->images as $image)
                                    <div class="col-md-6 col-lg-4">
                                        <img src="{{ asset($image->image_path) }}" class="img-fluid rounded-3 shadow-sm w-100 h-100" style="object-fit: cover; min-height: 220px;" alt="Property Image">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4 pt-2">
                <h6 class="fw-bold mb-2.5 text-dark" style="font-size: 0.95rem;">About this place</h6>
                <p class="text-secondary lh-base mb-0" style="white-space: pre-line; font-size: 0.85rem;">
                    {{ $property->description ?? 'No description provided.' }}
                </p>
            </div>

            @if($property->amenities && is_array($property->amenities))
            <div class="mb-4 border-top pt-4">
                <h6 class="fw-bold mb-3 text-dark" style="font-size: 0.95rem;">What this place offers</h6>
                <div class="row g-2.5">
                    @foreach($property->amenities as $amenity)
                        <div class="col-6 col-md-4">
                            <div class="d-flex align-items-center text-dark" style="font-size: 0.85rem;">
                                <i class="bi bi-check2-circle text-primary me-2" style="font-size: 0.9rem;"></i>
                                <span>{{ $amenity }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border border-light-subtle shadow-sm rounded-3 sticky-top" style="top: 2rem;">
                <div class="card-body p-3.5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0" style="font-size: 1.15rem;">₱{{ number_format($property->price_per_night, 2) }} <span class="text-muted fw-normal" style="font-size: 0.75rem;">/ night</span></h5>
                        <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-2.5 py-1" style="font-size: 0.7rem; font-weight: 500;">{{ ucfirst($property->type) }}</span>
                    </div>

                    <div class="border rounded-3 mb-3 overflow-hidden" style="font-size: 0.8rem;">
                        <div class="row g-0 border-bottom">
                            <div class="col-6 p-2 border-end">
                                <label class="fw-bold text-uppercase text-secondary d-block mb-0" style="font-size: 9px;">Check-In</label>
                                <div class="fw-medium text-dark">{{ \Carbon\Carbon::parse($property->check_in_time)->format('h:i A') }}</div>
                            </div>
                            <div class="col-6 p-2">
                                <label class="fw-bold text-uppercase text-secondary d-block mb-0" style="font-size: 9px;">Check-Out</label>
                                <div class="fw-medium text-dark">{{ \Carbon\Carbon::parse($property->check_out_time)->format('h:i A') }}</div>
                            </div>
                        </div>
                        <div class="p-2 bg-light-subtle">
                            <label class="fw-bold text-uppercase text-secondary d-block mb-0" style="font-size: 9px;">Minimum Stay</label>
                            <div class="fw-medium text-dark">{{ $property->fixed_days ?? 1 }} {{ Str::plural('night', $property->fixed_days) }}</div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2.5 text-dark" style="font-size: 0.85rem;">Property Logistics</h6>
                    <div class="d-flex flex-column gap-2 mb-3" style="font-size: 0.8rem;">
                        <div class="d-flex justify-content-between text-secondary">
                            <span><i class="bi bi-people me-2"></i>Max Guests</span>
                            <span class="fw-semibold text-dark">{{ $property->max_guests }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-secondary">
                            <span><i class="bi bi-door-open me-2"></i>Bedrooms</span>
                            <span class="fw-semibold text-dark">{{ $property->bedrooms }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-secondary">
                            <span><i class="bi bi-cup-hot me-2"></i>Beds</span>
                            <span class="fw-semibold text-dark">{{ $property->beds }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-secondary">
                            <span><i class="bi bi-moisture me-2"></i>Bathrooms</span>
                            <span class="fw-semibold text-dark">{{ $property->bathrooms }}</span>
                        </div>
                    </div>

                    @if($property->cleaning_fee || $property->service_fee)
                        <hr class="my-3 text-muted opacity-25">
                        <div class="d-flex flex-column gap-1.5" style="font-size: 0.78rem;">
                            @if($property->cleaning_fee)
                            <div class="d-flex justify-content-between text-secondary">
                                <span>Cleaning Fee</span>
                                <span class="text-dark">₱{{ number_format($property->cleaning_fee, 2) }}</span>
                            </div>
                            @endif
                            @if($property->service_fee)
                            <div class="d-flex justify-content-between text-secondary">
                                <span>Service Fee</span>
                                <span class="text-dark">₱{{ number_format($property->service_fee, 2) }}</span>
                            </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection