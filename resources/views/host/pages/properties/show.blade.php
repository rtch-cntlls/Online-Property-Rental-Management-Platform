@extends('layouts.host')
@section('title', 'Property Details • E-Rent')
@section('content')
@include('components.sweetAlert')
<div class="container">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('host.properties') }}" class="text-decoration-none text-dark d-flex align-items-center">
            <i class="fas fa-arrow-left me-2"></i> Back to My Properties
        </a>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPropertyModal">
            <i class="fas fa-edit me-1"></i> Edit Property
        </button>
        @include('host.pages.properties.edit')
    </div>
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-2">{{ $property->title }}</h3>
            <p class="text-muted mb-1">
                <i class="fas fa-map-marker-alt me-1"></i>
                {{ $property->full_address }}
            </p>
            <p class="mb-1">
                <span class="fw-medium">Type:</span> {{ ucfirst($property->type) }}
            </p>
            <p class="mb-1">
                <span class="fw-medium">Price:</span> ₱{{ number_format($property->price_per_night, 2) }}
            </p>
            @if($property->cleaning_fee)
                <p class="mb-1">
                    <span class="fw-medium">Cleaning Fee:</span> ₱{{ number_format($property->cleaning_fee, 2) }}
                </p>
            @endif
            @if($property->service_fee)
                <p class="mb-1">
                    <span class="fw-medium">Service Fee:</span> ₱{{ number_format($property->service_fee, 2) }}
                </p>
            @endif
            @if($property->fixed_days)
                <p class="mb-1">
                    <span class="fw-medium">Stay In:</span> {{ $property->fixed_days }} days
                </p>
            @endif
            @if($property->check_in_time && $property->check_out_time)
                <p class="mb-1">
                    <span class="fw-medium">Check-in:</span> {{ \Carbon\Carbon::parse($property->check_in_time)->format('H:i') }} 
                    <span class="fw-medium ms-3">Check-out:</span> {{ \Carbon\Carbon::parse($property->check_out_time)->format('H:i') }}
                </p>
            @endif
            <p class="mb-1">
                <span class="fw-medium">Listed At:</span> {{ $property->created_at->format('M d, Y') }}
            </p>
            <div class="mt-3">
                <h6 class="fw-semibold mb-2">Property Capacity</h6>                 
                <div class="d-flex flex-wrap gap-3">
                    <span class="badge bg-light text-dark border px-3 py-2">
                        <i class="fas fa-users me-1"></i>
                        Max Guests: <strong>{{ $property->max_guests ?? 0 }}</strong>
                    </span>
                    <span class="badge bg-light text-dark border px-3 py-2">
                        <i class="fas fa-bed me-1"></i>
                        Bedrooms: <strong>{{ $property->bedrooms ?? 0 }}</strong>
                    </span>
                    <span class="badge bg-light text-dark border px-3 py-2">
                        <i class="fas fa-bath me-1"></i>
                        Bathrooms: <strong>{{ $property->bathrooms ?? 0 }}</strong>
                    </span>
                    <span class="badge bg-light text-dark border px-3 py-2">
                        <i class="fas fa-bed-pulse me-1"></i>
                        Beds: <strong>{{ $property->beds ?? 0 }}</strong>
                    </span>
                </div>
            </div>
            <p class="small mb-3 mt-3">{{ $property->description ?? 'No Description Available' }}</p>
            @if($property->amenities && is_array($property->amenities))
                <div class="mb-3">
                    <h6 class="fw-semibold mb-2">Amenities</h6>
                    @foreach($property->amenities as $amenity)
                        <span class="badge bg-primary bg-opacity-10 text-primary me-1 mb-1" style="font-size: 0.85rem;">
                            {{ $amenity }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    @if($property->images->isNotEmpty())
        <div class="row g-3">
            @foreach($property->images as $image)
                <div class="col-6 col-md-4 col-lg-3">
                    <img src="{{ asset($image->image_path) }}" class="img-fluid rounded-3 shadow-sm w-100" style="object-fit: cover; height: 250px;" alt="Property Image">
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-light rounded-3 shadow-sm d-flex align-items-center justify-content-center" style="height: 400px;">
            <i class="fas fa-home fa-5x text-muted"></i>
        </div>
    @endif
</div>
@endsection
