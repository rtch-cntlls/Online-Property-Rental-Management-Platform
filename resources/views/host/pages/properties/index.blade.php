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
                                
                                <div class="d-flex align-items-center gap-2">

                                    @php
                                        $status = strtolower($property->status ?? 'available');
                                        $badgeClass = match($status) {
                                            'available' => 'bg-success-subtle text-success border-success-subtle',
                                            'occupied'  => 'bg-primary-subtle text-dark border-primary-subtle',
                                            'suspended' => 'bg-danger-subtle text-danger border-danger-subtle',
                                            default     => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                        };
                                    @endphp

                                    <span class="badge border rounded-1 px-2 py-1 text-uppercase {{ $badgeClass }}" style="font-size: 10px;">
                                        {{ $property->status ?? 'Available' }}
                                    </span>
                            
                                    <a href="{{ route('host.properties.show', $property->id) }}" class="btn btn-dark btn-sm px-2" style="font-size: 12px;">
                                        Manage
                                    </a>
                                </div>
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.delete-property-btn').forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                
                const propertyId = this.getAttribute('data-id');
                const propertyTitle = this.getAttribute('data-title');
                
                Swal.fire({
                    background: '#ffffff',
                    color: '#0f172a',
                    title: 'Delete Property',
                    html: `
                        <div class="modal-text-muted">
                            You are about to permanently delete <strong class="text-dark">"${propertyTitle}"</strong>. 
                            This action is irreversible and will permanently remove all associated layout configurations and data.
                        </div>
                    `,
                    customClass: {
                        popup: 'rounded-2 border border-light-subtle shadow-sm p-4',
                        title: 'fw-bold text-start p-0 m-0 fs-6 text-dark tracking-tight',
                        htmlContainer: 'text-start text-muted m-0 mt-2 p-0 modal-text-muted',
                        actions: 'w-100 justify-content-end gap-2 m-0 mt-4 p-0',
                        confirmButton: 'btn btn-danger btn-sm order-2 px-3 fw-semibold m-0',
                        cancelButton: 'btn btn-light btn-sm order-1 px-3 fw-semibold border text-secondary m-0'
                    },
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: 'Delete Permanently',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${propertyId}`).submit();
                    }
                });
            });
        });
    
        const toggleButtons = document.querySelectorAll('.btn-toggle-status');
        toggleButtons.forEach(button => {
            button.addEventListener('click', function () {
                const propertyId = this.getAttribute('data-id');
                const actionType = this.getAttribute('data-action');
                const targetForm = document.getElementById(`status-form-${propertyId}`);
                const hiddenNoteInput = document.getElementById(`note-input-${propertyId}`);
    
                const baseDialogConfig = {
                    background: '#ffffff',
                    color: '#0f172a',
                    customClass: {
                        popup: 'rounded-2 border border-light-subtle shadow-sm p-4',
                        title: 'fw-bold text-start p-0 m-0 fs-6 text-dark tracking-tight',
                        htmlContainer: 'text-start text-muted m-0 mt-2 p-0 modal-text-muted',
                        actions: 'w-100 justify-content-end gap-2 m-0 mt-4 p-0',
                        confirmButton: 'btn btn-sm order-2 px-3 fw-semibold m-0',
                        cancelButton: 'btn btn-light btn-sm order-1 px-3 fw-semibold border text-secondary m-0',
                        input: 'form-control form-control-sm m-0 mt-3 rounded-1 border-light-subtle modal-text-input'
                    },
                    buttonsStyling: false,
                    showCancelButton: true,
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                };
    
                if (actionType === 'unsuspend') {
                    Swal.fire({
                        ...baseDialogConfig,
                        title: 'Unsuspend Property',
                        text: 'This will restore visibility and make the property layout available for public bookings again.',
                        confirmButtonText: 'Restore Listing',
                        customClass: {
                            ...baseDialogConfig.customClass,
                            confirmButton: 'btn btn-dark btn-sm order-2 px-3 fw-semibold m-0'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            targetForm.submit();
                        }
                    });
                } else {
                    Swal.fire({
                        ...baseDialogConfig,
                        title: 'Suspend Property Listing',
                        text: 'Please provide a documented reason for taking down this property listing.',
                        input: 'textarea',
                        inputPlaceholder: 'e.g., policy violation, maintenance, or irregular activities...',
                        confirmButtonText: 'Suspend Listing',
                        customClass: {
                            ...baseDialogConfig.customClass,
                            confirmButton: 'btn btn-danger btn-sm order-2 px-3 fw-semibold m-0'
                        },
                        preConfirm: (inputValue) => {
                            if (!inputValue || inputValue.trim() === '') {
                                Swal.showValidationMessage('A suspension reference note is required.');
                                const validationMsg = document.querySelector('.swal2-validation-message');
                                if (validationMsg) {
                                    validationMsg.style.fontSize = '12px';
                                    validationMsg.style.background = '#fef2f2';
                                    validationMsg.style.color = '#991b1b';
                                    validationMsg.style.border = '1px solid #fee2e2';
                                    validationMsg.style.padding = '8px 12px';
                                    validationMsg.style.borderRadius = '4px';
                                    validationMsg.style.marginTop = '10px';
                                }
                                return false;
                            }
                            return inputValue;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            hiddenNoteInput.value = result.value;
                            targetForm.submit();
                        }
                    });
                }
            });
        });
    
        @if(session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true,
                background: '#0f172a',
                color: '#f8fafc',
                iconColor: '#38bdf8',
                customClass: {
                    popup: 'rounded-2 shadow-lg border border-dark border-opacity-10 p-3 toast-container',
                    title: 'fw-medium p-0 m-0 toast-header-title'
                }
            });
        @endif
    });
    </script>
    
    <style>
        .modal-text-muted {
            font-size: 13px !important;
            line-height: 1.5 !important;
        }
        
        .modal-text-input {
            font-size: 13px !important;
            min-height: 80px !important;
            box-shadow: none !important;
        }
        .modal-text-input:focus {
            border-color: #94a3b8 !important;
        }
        
        .toast-header-title {
            font-size: 12.5px !important;
            padding-left: 4px !important;
        }
        .swal2-progress-bar {
            background: rgba(56, 189, 248, 0.3) !important;
        }
    </style>
@endsection