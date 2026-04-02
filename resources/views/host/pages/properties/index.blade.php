@extends('layouts.host')
@section('title', 'My Properties')

@section('content')
@include('components.sweetAlert')

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h4 class="fw-bold text-dark mb-1">My Properties</h4>
            <p class="text-muted small mb-0">You have {{ $properties->count() }} properties listed</p>
        </div>
        <a href="{{ route('host.properties.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm transition-all hover-lift">
            <i class="bi bi-plus-lg me-2"></i> Add New Property
        </a>
    </div>

    @if($properties->isEmpty())
        <div class="text-center py-5">
            <div class="mb-4">
                <img src="{{ asset('images/empty.png') }}" alt="No properties" width="180" class="opacity-75">
            </div>
            <h5 class="text-dark fw-semibold">No properties found</h5>
            <p class="text-muted">Ready to start hosting? List your first property today!</p>
            <a href="{{ route('host.properties.create') }}" class="btn btn-outline-primary rounded-pill px-4 mt-2">
                Get Started
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($properties as $property)
                <div class="col-xl-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 property-card transition-all">
                        <div class="position-relative">
                            <a href="{{ route('host.properties.show', $property->id) }}">
                                @if($property->images->isNotEmpty())
                                    <img src="{{ asset($property->images->first()->image_path) }}" 
                                         class="card-img-top" 
                                         style="height: 220px; object-fit: cover;" 
                                         alt="{{ $property->title }}">
                                @else
                                    <div class="card-img-top d-flex flex-column align-items-center justify-content-center bg-light" style="height: 220px;">
                                        <i class="bi bi-house text-muted fs-1 mb-2"></i>
                                        <span class="text-muted small">No images uploaded</span>
                                    </div>
                                @endif
                            </a>

                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-white text-dark shadow-sm rounded-pill px-3 py-2 fw-bold small">
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="dot bg-success"></span> {{ ucfirst($property->type) }}
                                    </div>
                                </span>
                            </div>

                            <div class="position-absolute bottom-0 start-0 m-3">
                                <div class="bg-dark bg-opacity-75 text-white px-3 py-1 rounded-3 backdrop-blur shadow-sm">
                                    <span class="fw-bold">₱{{ number_format($property->price_per_night) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold text-dark mb-0 text-truncate" style="max-width: 80%;">
                                    {{ $property->title }}
                                </h5>
                                <div class="dropdown">
                                    <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical fs-5"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3">
                                        <li><a class="dropdown-item small py-2" href="{{ route('host.properties.show', $property->id) }}"><i class="bi bi-eye me-2"></i> View Details</a></li>
                                        <li><a class="dropdown-item small py-2" href="#"><i class="bi bi-pencil me-2"></i> Edit Listing</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item small py-2 text-danger" href="#"><i class="bi bi-trash me-2"></i> Delete</a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="d-flex align-items-center text-muted small mb-3">
                                <i class="bi bi-geo-alt me-1 text-primary"></i> 
                                <span class="text-truncate">{{ $property->full_address }}</span>
                            </div>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <div class="d-flex gap-3">
                                    <span class="small text-muted"><i class="bi bi-calendar-event me-1"></i> {{ $property->fixed_days ?? 'Flexible' }} days</span>
                                </div>
                                <a href="{{ route('host.properties.show', $property->id) }}" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold">Manage</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection