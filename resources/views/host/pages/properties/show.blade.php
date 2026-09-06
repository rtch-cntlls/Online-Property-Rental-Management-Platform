@extends('layouts.host')
@section('title', $property->title . ' • Host Dashboard')

@section('content')
@include('components.sweetAlert')

<div>
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
        <div>
            <nav aria-label="breadcrumb" class="mb-1">
                <ol class="breadcrumb mb-0 fs-7">
                    <li class="breadcrumb-item"><a href="{{ route('host.properties') }}" class="text-decoration-none text-secondary">Properties</a></li>
                    <li class="breadcrumb-item active fw-semibold text-dark">Property View</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold text-dark mb-0 fs-4">{{ $property->title }}</h4>
            </div>
            <p class="text-muted mb-0 fs-7 mt-1">
                <i class="bi bi-geo-alt text-primary me-1"></i>{{ $property->full_address }}
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#editPropertyModal">
                <i class="bi bi-pencil me-1"></i> Edit Details
            </button>
            @include('host.pages.properties.edit')
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4 overflow-hidden">
        <div class="card-body p-2">
            @if($property->images->isNotEmpty())
                @php 
                    $imageCount = $property->images->count();
                    $firstImage = $property->images->first(); 
                @endphp
                
                <div class="row g-2">
                    <div class="{{ $imageCount > 1 ? 'col-lg-8' : 'col-12' }}">
                        <div class="position-relative h-100 rounded-3 overflow-hidden group-hover" style="min-height: 320px; max-height: 420px;">
                            <img src="{{ asset($firstImage->image_path) }}" class="w-100 h-100 object-fit-cover" alt="Main Photo">
                        </div>
                    </div>
                    
                    @if($imageCount > 1)
                        <div class="col-lg-4 d-none d-lg-block">
                            <div class="d-flex flex-column gap-2 h-100">
                                @foreach($property->images->skip(1)->take(2) as $index => $img)
                                    <div class="position-relative rounded-3 overflow-hidden flex-fill" style="height: 200px;">
                                        <img src="{{ asset($img->image_path) }}" class="w-100 h-100 object-fit-cover" alt="Property Photo">
                                        
                                        @if($loop->last && $imageCount > 3)
                                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-center justify-content-center text-white cursor-pointer" data-bs-toggle="modal" data-bs-target="#galleryModal">
                                                <div class="text-center">
                                                    <i class="bi bi-grid-3x3-gap-fill fs-4 d-block mb-1"></i>
                                                    <span class="fw-medium fs-7">+{{ $imageCount - 3 }} more photos</span>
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
                <div class="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center py-5 border border-dashed">
                    <i class="bi bi-image text-muted display-6 mb-2"></i>
                    <p class="text-muted fs-7 mb-0">No property photos uploaded yet</p>
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header border-bottom px-4 py-3">
                    <h6 class="fw-bold mb-0">Property Gallery ({{ $property->images->count() }})</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        @foreach($property->images as $image)
                            <div class="col-sm-6 col-md-4">
                                <div class="rounded-3 overflow-hidden shadow-sm border" style="height: 220px;">
                                    <img src="{{ asset($image->image_path) }}" class="w-100 h-100 object-fit-cover" alt="Property Image">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8 d-flex flex-column gap-4">
            <div class="row g-3">
                <div class="col-6 col-sm-3">
                    <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                        <div class="text-muted fs-8 text-uppercase fw-semibold mb-1">Capacity</div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-people-fill text-dark fs-5"></i>
                            <span class="fs-5 fw-bold text-dark">{{ $property->max_guests }}</span>
                            <span class="fs-8 text-muted">Guests</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                        <div class="text-muted fs-8 text-uppercase fw-semibold mb-1">Bedrooms</div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-door-closed-fill text-dark fs-5"></i>
                            <span class="fs-5 fw-bold text-dark">{{ $property->bedrooms }}</span>
                            <span class="fs-8 text-muted">Rooms</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                        <div class="text-muted fs-8 text-uppercase fw-semibold mb-1">Beds</div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-house-door-fill text-dark fs-5"></i>
                            <span class="fs-5 fw-bold text-dark">{{ $property->beds }}</span>
                            <span class="fs-8 text-muted">Beds</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                        <div class="text-muted fs-8 text-uppercase fw-semibold mb-1">Bathrooms</div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-droplet-fill text-dark fs-5"></i>
                            <span class="fs-5 fw-bold text-dark">{{ $property->bathrooms }}</span>
                            <span class="fs-8 text-muted">Baths</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 flex-fill">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark fs-6 mb-3">About Property</h6>
                    <p class="text-secondary fs-7 lh-base mb-0" style="white-space: pre-line;">
                        {{ $property->description ?? 'No description provided for this listing.' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <div class="text-muted fs-8 text-uppercase fw-semibold">Nightly Rate</div>
                                <h3 class="fw-bold text-dark mb-0">₱{{ number_format($property->price_per_night, 2) }}</h3>
                            </div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fs-8">
                                {{ ucfirst($property->type) }}
                            </span>
                        </div>

                        <div class="bg-light rounded-3 p-3 mb-3 border">
                            <div class="row g-2 text-center">
                                <div class="col-6 border-end">
                                    <span class="d-block text-muted fs-8 text-uppercase fw-medium">Check-In</span>
                                    <span class="fw-bold text-dark fs-7">{{ \Carbon\Carbon::parse($property->check_in_time)->format('h:i A') }}</span>
                                </div>
                                <div class="col-6">
                                    <span class="d-block text-muted fs-8 text-uppercase fw-medium">Check-Out</span>
                                    <span class="fw-bold text-dark fs-7">{{ \Carbon\Carbon::parse($property->check_out_time)->format('h:i A') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom fs-7">
                            <span class="text-muted"><i class="bi bi-calendar-event me-2"></i>Min. Stay Required</span>
                            <span class="fw-bold text-dark">{{ $property->fixed_days ?? 1 }} {{ Str::plural('night', $property->fixed_days) }}</span>
                        </div>
                    </div>

                    @if($property->cleaning_fee || $property->service_fee)
                        <div class="mt-3 pt-2">
                            <span class="d-block fw-semibold text-dark fs-8 text-uppercase mb-2">Additional Charges</span>
                            @if($property->cleaning_fee)
                            <div class="d-flex justify-content-between py-1 fs-7 text-secondary">
                                <span>Cleaning Fee</span>
                                <span class="fw-medium text-dark">₱{{ number_format($property->cleaning_fee, 2) }}</span>
                            </div>
                            @endif
                            @if($property->service_fee)
                            <div class="d-flex justify-content-between py-1 fs-7 text-secondary">
                                <span>Service Fee</span>
                                <span class="fw-medium text-dark">₱{{ number_format($property->service_fee, 2) }}</span>
                            </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($property->amenities && is_array($property->amenities))
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark mb-3 fs-6">Amenities & Offerings</h6>
                <div class="row g-2 g-md-3">
                    @foreach($property->amenities as $amenity)
                        <div class="col-6 col-md-6 col-lg-4">
                            <div class="d-flex align-items-center p-2 p-md-2 rounded-2 bg-light border border-light h-100">
                                <i class="bi bi-check-circle-fill text-success me-2 fs-7 flex-shrink-0"></i>
                                <span class="fs-7 fw-medium text-dark text-truncate">{{ $amenity }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection