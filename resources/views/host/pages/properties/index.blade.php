@extends('layouts.host')
@section('title', 'My Properties')

@section('content')
@include('components.sweetAlert')
<div>
    
    <div class="d-flex justify-content-between align-items-center gy-3 mb-4">
        <div class="col-md-6">
            <h5 class="fw-bold text-dark tracking-tight mb-1">Property Portfolio</h5>
            <p class="text-muted small mb-0">Manage, track performance, and list your rental units</p>
        </div>
        <div class="col-md-6 d-flex justify-content-md-end gap-2">
            <a href="{{ route('host.properties.create') }}" class="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-plus-circle-fill text-white-50"></i>
                <span>Add Property</span>
            </a>
        </div>
    </div>

    @if($properties->isEmpty())
        <div class="glass-card rounded-4 text-center py-5 px-3 my-4">
            <div class="mb-3 d-inline-block rounded-circle bg-light p-4">
                <i class="bi bi-house-add text-secondary display-5"></i>
            </div>
            <h5 class="text-dark fw-bold mb-1">No properties listed yet</h5>
            <p class="text-muted mx-auto mb-4 small" style="max-width: 380px;">
                Your portfolio is empty. Get started by creating your first listing to reach guests and manage bookings.
            </p>
            <a href="{{ route('host.properties.create') }}" class="btn btn-dark rounded-4 px-4 py-2 btn-sm fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Add Your First Property
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($properties as $property)
                <div class="col-xl-4 col-md-6">
                    <div class="card glass-card rounded-4 h-100 border-0 overflow-hidden">
                        
                        <div class="position-relative ratio ratio-16x9 img-zoom-container bg-light">
                            <a href="{{ route('host.properties.show', $property->id) }}" class="d-block w-100 h-100">
                                @if($property->images->isNotEmpty())
                                    <img src="{{ asset($property->images->first()->image_path) }}" 
                                         class="w-100 h-100 object-fit-cover" 
                                         alt="{{ $property->title }}">
                                @else
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-secondary opacity-50">
                                        <i class="bi bi-image fs-1"></i>
                                        <span class="small fw-medium mt-1">No images provided</span>
                                    </div>
                                @endif
                            </a>

                            <div class="position-absolute top-0 star-0 m-3">
                                @php
                                    $status = strtolower($property->status ?? 'available');
                                    $badgeClass = match($status) {
                                        'available' => 'bg-secondary',
                                        'occupied'  => 'bg-secondary',
                                        'suspended' => 'bg-secondary',
                                        default     => 'bg-danger',
                                    };
                                @endphp
                                <span class="badge rounded px-2 py-2 text-uppercase fw-bold {{ $badgeClass }}" style="font-size: 0.65rem;">
                                    {{ $property->status ?? 'Available' }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body p-3 d-flex flex-column">
                            <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $property->title }}">
                                <a href="{{ route('host.properties.show', $property->id) }}" class="text-dark text-decoration-none">
                                    {{ $property->title }}
                                </a>
                            </h6>

                            <p class="text-muted small mb-3 text-truncate d-flex align-items-center gap-1" style="font-size: 0.8rem;">
                                <i class="bi bi-geo-alt text-danger"></i>
                                <span>{{ $property->full_address }}</span>
                            </p>

                            <div class="bg-light bg-opacity-50 rounded-4 p-2 mb-3 d-flex justify-content-between align-items-center" style="font-size: 0.78rem;">
                                <span class="text-muted d-flex align-items-center gap-1">
                                    <i class="bi bi-calendar-check text-primary"></i> Minimum Stay
                                </span>
                                <span class="fw-semibold text-dark">{{ $property->fixed_days ?? 'Flexible' }} days</span>
                            </div>

                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                               <a href="{{ route('host.properties.show', $property->id) }}" class="btn btn-primary btn-sm rounded-4 px-3 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.8rem;">
                                    <span>Manage Listing</span>
                                    <i class="bi bi-arrow-right-short fs-6"></i>
                                </a>
                                <button class="btn btn-action btn-outline-danger border-0 delete-property-btn" 
                                        type="button"
                                        title="Delete Property"
                                        data-id="{{ $property->id }}"
                                        data-title="{{ $property->title }}">
                                    <i class="bi bi-trash3"></i>
                                </button>

                                <form id="delete-form-{{ $property->id }}" action="{{ route('host.properties.destroy', $property->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        @if($properties->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {!! $properties->withQueryString()->links('pagination::bootstrap-5') !!}
            </div>
        @endif
    @endif
</div>

<script src="{{ asset('script/host/property/hostPropertyAction.js') }}"></script>
@endsection