@extends('layouts.host')
@section('title', 'My Properties')

@section('content')
@include('components.sweetAlert')

<div class="">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold text-dark tracking-tight mb-1">My Properties</h5>
            <p class="text-muted mb-0" style="font-size: 0.8rem;">
                You have {{ $properties->total() }} {{ Str::plural('property', $properties->total()) }} listed
            </p>
        </div>
        <a href="{{ route('host.properties.create') }}" style="font-size: 12px; background-color: #df512e; " class="btn btn-dark btn-sm px-3 fw-semibold border-0">
            <i class="bi bi-plus-lg me-1"></i> Add Property
        </a>
    </div>

    @if($properties->isEmpty())
        <div class="text-center py-5 bg-white rounded-4 border border-dashed" style="border-color: #cbd5e1 !important;">
            <div class="mb-3">
                <img src="{{ asset('images/empty.png') }}" alt="No properties" width="140" class="opacity-50">
            </div>
            <h6 class="text-dark fw-bold mb-1">No properties found</h6>
            <p class="text-muted mx-auto mb-3" style="font-size: 0.85rem; max-width: 320px;">
                Ready to start hosting? List your first property on our platform today.
            </p>
            <a href="{{ route('host.properties.create') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-semibold">
                Get Started
            </a>
        </div>
    @else
        <div class="row g-3">
            @foreach($properties as $property)
                <div class="col-xl-4 col-md-6">
                    <div class="card h-100 border bg-white rounded-0 overflow-hidden shadow-sm transition-all hover-lift" style="border-color: #e2e8f0 !important;">
                        
                        <div class="position-relative overflow-hidden ratio ratio-16x9 bg-light">
                            <a href="{{ route('host.properties.show', $property->id) }}">
                                @if($property->images->isNotEmpty())
                                    <img src="{{ asset($property->images->first()->image_path) }}" 
                                         class="w-100 h-100 object-fit-cover" 
                                         alt="{{ $property->title }}">
                                @else
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-secondary opacity-75">
                                        <i class="bi bi-house-door fs-3 mb-1"></i>
                                        <span style="font-size: 0.75rem;" class="fw-medium">No images uploaded</span>
                                    </div>
                                @endif
                            </a>

                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge bg-white text-dark shadow-sm rounded-pill px-2 py-1 fw-bold border" style="font-size: 0.7rem; border-color: #f1f5f9 !important;">
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="d-inline-block rounded-circle bg-success" style="width: 6px; height: 6px; box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.2);"></span> 
                                        {{ ucfirst($property->type) }}
                                    </div>
                                </span>
                            </div>

                        </div>

                        <div class="card-body p-3 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <h6 class="card-title fw-bold text-dark mb-0 text-truncate" style="font-size: 0.925rem;">
                                    <a href="{{ route('host.properties.show', $property->id) }}" class="text-dark text-decoration-none hover-primary">
                                        {{ $property->title }}
                                    </a>
                                </h6>
                                
                                <div class="dropdown">
                                    <button class="btn btn-link text-muted p-0 border-0 lh-1" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots fs-6"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3 py-1" style="min-width: 140px; border: 1px solid #e2e8f0 !important;">
                                        <li>
                                            <a class="dropdown-item py-1" href="{{ route('host.properties.show', $property->id) }}" style="font-size: 0.8rem;">
                                                <i class="bi bi-eye text-muted me-2"></i>View details
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider my-1" style="border-color: #f1f5f9;"></li>
                                        <li>
                                            <a class="dropdown-item py-1 text-danger delete-property-btn" 
                                               href="#" 
                                               style="font-size: 0.8rem;" 
                                               data-id="{{ $property->id }}"
                                               data-title="{{ $property->title }}">
                                                <i class="bi bi-trash me-2"></i>Delete listing
                                            </a>
                                            
                                            <form id="delete-form-{{ $property->id }}" action="{{ route('host.properties.destroy', $property->id) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="d-flex align-items-center text-muted mb-3" style="font-size: 0.775rem;">
                                <i class="bi bi-geo-alt me-1 text-secondary"></i> 
                                <span class="text-truncate" title="{{ $property->full_address }}">{{ $property->full_address }}</span>
                            </div>

                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center" style="border-color: #f1f5f9 !important;">
                                <div class="d-flex align-items-center text-muted" style="font-size: 0.75rem;">
                                    <i class="bi bi-calendar-range me-1 text-secondary"></i> 
                                    <span class="fw-medium">{{ $property->fixed_days ?? 'Flexible' }} days minimum</span>
                                </div>
                                <a href="{{ route('host.properties.show', $property->id) }}" class="btn btn-dark btn-sm px-2" style="font-size: 12px;">
                                    Manage
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        @if($properties->hasPages())
            <div class="card-footer bg-white border border-top-0 border-light-subtle px-4 py-3 d-flex justify-content-end">
                {!! $properties->withQueryString()->links('pagination::bootstrap-5') !!}
            </div>
        @endif
    @endif
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-property-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            
            const propertyId = this.getAttribute('data-id');
            const propertyTitle = this.getAttribute('data-title');
            
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to permanently delete "${propertyTitle}". This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#212529',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${propertyId}`).submit();
                }
            });
        });
    });
});
</script>
@endsection