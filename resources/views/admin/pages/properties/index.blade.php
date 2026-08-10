@extends('layouts.admin')
@section('title', 'Properties')
@section('content')
@include('components.sweetAlert')
<div class="container-fluid pe-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold m-0 tracking-tight app-title">Properties</h4>
                <span class="badge fw-semibold rounded-pill px-2 py-1 app-badge-count">
                    {{ $properties->total() }} total
                </span>
            </div>
            <p class="m-0 app-subtitle">
                View and manage all host property listings across the platform.
            </p>
        </div>
    </div>
    <x-cards :cards="$cards" />
    @include('admin.pages.properties.includes.filter')

    <div class="card border-0 rounded-3 bg-white overflow-hidden app-card-shadow">
        <div class="card-body p-0">
            @if($properties->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0 app-table">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3 text-uppercase fw-bold" style="width: 30%;">Property Details</th>
                                <th class="py-3 text-uppercase fw-bold" style="width: 25%;">Host Account</th>
                                <th class="py-3 text-uppercase fw-bold" style="width: 15%;">Type</th>
                                <th class="py-3 text-uppercase fw-bold" style="width: 15%;">Price / Night</th>
                                <th class="pe-4 py-3 text-end text-uppercase fw-bold" style="width: 5%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($properties as $property)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex flex-column app-col-detail">
                                            <span class="fw-semibold text-dark lh-sm mb-0 text-truncate" title="{{ $property->title }}">
                                                {{ $property->title }}
                                            </span>
                                            <span class="text-muted text-truncate fw-medium" style="font-size: 0.74rem;" title="{{ $property->full_address }}">
                                                {{ $property->full_address }}
                                            </span>
                                        </div>
                                    </td>
            
                                    <td class="py-3">
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-dark lh-sm mb-0">{{ $property->user->name ?? 'System User' }}</span>
                                            <span class="text-muted fw-medium app-subtext">{{ $property->user->email ?? '-' }}</span>
                                        </div>
                                    </td>
            
                                    <td class="py-3">
                                        <span class="badge rounded-2 px-2 py-1 font-monospace app-tag text-uppercase">
                                            {{ $property->type }}
                                        </span>
                                    </td>
            
                                    <td class="py-3 fw-bold text-dark">
                                        ₱{{ number_format($property->price_per_night, 2) }}
                                    </td>

                                    <td class="pe-4 py-3 text-end">
                                        <form id="status-form-{{ $property->id }}" action="{{ route('admin.properties.toggleStatus', $property->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="suspension_note" id="note-input-{{ $property->id }}">
                                            
                                            @if($property->status === 'suspended')
                                                <button type="button" class="btn btn-sm fw-semibold px-2 py-1 app-btn-action-primary btn-toggle-status" data-id="{{ $property->id }}" data-action="unsuspend">
                                                    Unsuspend
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm bg-white fw-semibold px-2 py-1 text-danger app-btn-action-outline btn-toggle-status" data-id="{{ $property->id }}" data-action="suspend">
                                                    Suspend
                                                </button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 bg-white">
                    <div class="py-4">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle app-empty-icon-wrap">
                            <i class="bi bi-house-x app-empty-icon"></i>
                        </div>
                        <h6 class="fw-bold mb-1 app-empty-title">No matching properties found</h6>
                        <p class="mx-auto mb-3 app-empty-text">
                            No items match your active search filters or category parameters.
                        </p>
                        @if(request('type') || request('search'))
                            <a href="{{ route('admin.properties.index') }}" class="btn btn-sm bg-white fw-semibold px-3 app-btn-reset">
                                Reset all filters
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        @if($properties->count() && $properties->hasPages())
            <div class="card-footer ">
                <div class="app-pagination">
                    {!! $properties->links('pagination::bootstrap-5') !!}
                </div>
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
                        text: 'This will restore visibility and make the property available for bookings again.',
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
                        text: 'Please provide a documented reason for suspending this property listing.',
                        input: 'textarea',
                        inputPlaceholder: 'e.g., policy violation, maintenance, or irregular activities...',
                        confirmButtonText: 'Suspend Listing',
                        customClass: {
                            ...baseDialogConfig.customClass,
                            confirmButton: 'btn btn-danger btn-sm order-2 px-3 fw-semibold m-0'
                        },
                        preConfirm: (inputValue) => {
                            if (!inputValue || inputValue.trim() === '') {
                                Swal.showValidationMessage('A suspension note is required.');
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
    });
</script>
@endsection