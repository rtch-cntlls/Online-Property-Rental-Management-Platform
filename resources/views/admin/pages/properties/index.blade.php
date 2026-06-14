@extends('layouts.admin')
@section('title', 'Properties')

@section('content')
<div>
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Property List</h6>
            <p class="text-muted mb-0" style="font-size: 0.78rem;">View and manage all host listings across the platform.</p>
        </div>
        <div>
            <form method="GET" action="{{ route('admin.properties.index') }}" class="d-flex align-items-center gap-2">
                <div class="position-relative">
                    <i class="bi bi-search position-absolute text-muted" style="left: 10px; top: 50%; transform: translateY(-50%); font-size: 0.75rem;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="form-control form-control-sm border-light-subtle bg-light-subtle" 
                           style="border-radius: 6px; padding-left: 28px; font-size: 0.78rem; min-width: 220px; height: 32px;" 
                           placeholder="Search listings...">
                </div>
                
                <div>
                    <select name="type" class="form-select form-select-sm border-light-subtle bg-light-subtle text-secondary" style="border-radius: 6px; font-size: 0.78rem; height: 32px;">
                        <option value="">All Categories</option>
                        @foreach($allTypes as $type)
                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="d-flex gap-1">
                    <button class="btn btn-dark btn-sm px-2.5 d-inline-flex align-items-center" type="submit" style="border-radius: 6px; height: 32px; font-size: 0.78rem; font-weight: 500;">
                        Apply
                    </button>
                    <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-secondary btn-sm px-2.5 d-inline-flex align-items-center" style="border-radius: 6px; height: 32px; font-size: 0.78rem;">
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 rounded-0 overflow-hidden bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-borderless align-middle mb-0" style="white-space: nowrap; font-size: 0.82rem; --bs-table-striped-bg: #f8fafc; --bs-table-hover-bg: #f1f5f9;">
                    <thead class="table-light-subtle text-secondary fw-bold border-bottom border-light" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="ps-4 py-2 text-uppercase text-muted" style="width: 30%;">Property Details</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 25%;">Host Account</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 15%;">Type</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 15%;">Price / Night</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 10%;">Status</th>
                            <th class="pe-4 py-2 text-end text-uppercase text-muted" style="width: 5%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($properties as $property)
                            <tr style="transition: background-color 0.15s ease-in-out;">
                                <td class="ps-4 py-2">
                                    <div class="d-flex flex-column" style="max-width: 280px;">
                                        <span class="fw-semibold text-dark lh-sm mb-0 text-truncate" title="{{ $property->title }}">
                                            {{ $property->title }}
                                        </span>
                                        <span class="text-muted text-truncate fw-medium" style="font-size: 0.74rem;" title="{{ $property->full_address }}">
                                            {{ $property->full_address }}
                                        </span>
                                    </div>
                                </td>
        
                                <td class="py-2">
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold text-dark lh-sm mb-0">{{ $property->user->name ?? 'System User' }}</span>
                                        <span class="text-muted fw-medium" style="font-size: 0.74rem;">{{ $property->user->email ?? '-' }}</span>
                                    </div>
                                </td>
        
                                <td class="py-2">
                                    <span class="badge bg-light text-secondary border border-light-subtle rounded-1 text-uppercase" style="font-size: 9px; font-weight: 600; padding: 2px 5px; letter-spacing: 0.2px;">
                                        {{ $property->type }}
                                    </span>
                                </td>
        
                                <td class="py-2 fw-bold text-dark">
                                    ₱{{ number_format($property->price_per_night, 2) }}
                                </td>
        
                                <td class="py-2">
                                    @php
                                        $statusStyles = [
                                            'available' => 'background-color: #0f766e; color: #ffffff; border-color: #0f766e !important;',
                                            'occupied'  => 'background-color: #1e3a8a; color: #ffffff; border-color: #1e3a8a !important;',
                                            'suspended' => 'background-color: #334155; color: #ffffff; border-color: #334155 !important;'
                                        ];
                                
                                        $statusLabels = [
                                            'available' => 'Available',
                                            'occupied'  => 'Occupied',
                                            'suspended' => 'Suspended'
                                        ];
                                
                                        $style = $statusStyles[$property->status] ?? 'background-color: #64748b; color: #ffffff; border-color: #64748b !important;';
                                        $label = $statusLabels[$property->status] ?? ucfirst($property->status);
                                    @endphp
                                    
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <span class="badge border rounded-1 px-2 py-1 d-inline-flex align-items-center gap-1" style="font-size: 0.7rem; font-weight: 600; {{ $style }}">
                                            <span class="d-inline-block rounded-circle" style="width: 4px; height: 4px; background-color: currentColor;"></span>
                                            {{ $label }}
                                        </span>
                                        @if($property->status === 'suspended' && $property->suspension_note)
                                            <i class="bi bi-info-circle-fill text-secondary cursor-help" style="font-size: 0.85rem;" title="Reason: {{ $property->suspension_note }}"></i>
                                        @endif
                                    </div>
                                </td>

                                <td class="pe-4 py-2 text-end">
                                    <form id="status-form-{{ $property->id }}" action="{{ route('admin.properties.toggleStatus', $property->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="suspension_note" id="note-input-{{ $property->id }}">
                                        
                                        @if($property->status === 'suspended')
                                            <button type="button" class="btn btn-sm btn-light border text-success fw-semibold px-2 py-1 shadow-none btn-toggle-status" data-id="{{ $property->id }}" data-action="unsuspend" style="font-size: 0.72rem; border-radius: 4px;">
                                                Unsuspend
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-light border text-danger fw-semibold px-2 py-1 shadow-none btn-toggle-status" data-id="{{ $property->id }}" data-action="suspend" style="font-size: 0.72rem; border-radius: 4px;">
                                                Suspend
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 bg-white">
                                    <div class="py-4">
                                        <div class="mb-2 text-muted opacity-25">
                                            <i class="bi bi-funnel display-6"></i>
                                        </div>
                                        <h6 class="text-secondary fw-bold mb-1" style="font-size: 0.85rem;">No matching properties found</h6>
                                        <p class="text-muted mx-auto mb-2.5" style="max-width: 280px; font-size: 0.72rem;">No items match your search strings or category filter flags.</p>
                                        <a href="{{ route('admin.properties.index') }}" class="btn btn-xs btn-outline-secondary px-2.5 py-1" style="border-radius: 4px; font-size: 0.72rem;">Reset Filters</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($properties->hasPages())
            <div class="card-footer bg-white border-top border-light-subtle px-4 py-3 d-flex justify-content-end">
                {!! $properties->links('pagination::bootstrap-5') !!}
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.btn-toggle-status');
        buttons.forEach(button => {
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
                    popup: 'rounded-2 shadow-lg border border-dark border-opacity-10 p-3 toast-container-box',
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