@extends('layouts.host')
@section('title', 'Billing Transactions')

@section('content')
@include('components.sweetAlert')

<div class="container-fluid px-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="font-size: 1.25rem; color: #0f172a; letter-spacing: -0.02em;">Incoming Revenue Track</h4>
            <p class="text-muted mb-0" style="font-size: 0.85rem;">Monitor real-time guest payouts, e-wallet transaction flows, and settlement clearances.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-white border border-light-subtle shadow-sm px-3 py-2 d-flex align-items-center gap-2 text-dark fw-semibold rounded-2" style="font-size: 0.78rem;">
                <i class="bi bi-download text-secondary"></i> Export CSV
            </button>
        </div>
    </div>

    @include('host.pages.billing.card')

    @include('host.pages.billing.filter')

    <!-- Added overflow: visible to card wrapper to prevent dropdown clipping -->
    <div class="card border border-light-subtle rounded-3 bg-white shadow-sm mb-4" style="overflow: visible !important;">
        <div class="card-body p-0" style="overflow: visible !important;">
            <div class="table-responsive" style="overflow: visible !important;">
                <table class="table table-hover align-middle mb-0" style="white-space: nowrap; font-size: 0.84rem;">
                    <thead class="bg-light text-uppercase text-secondary fw-bold border-bottom border-light-subtle" style="font-size: 0.7rem; letter-spacing: 0.06em;">
                        <tr>
                            <th class="ps-4 py-3 text-muted" style="width: 28%;">Guest Details</th>
                            <th class="py-3 text-muted" style="width: 28%;">Property Unit</th>
                            <th class="py-3 text-muted" style="width: 16%;">Net Share</th>
                            <th class="py-3 text-muted" style="width: 14%;">Settlement</th>
                            <th class="pe-4 py-3 text-end text-muted" style="width: 14%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $tx)
                            <tr style="transition: background-color 0.1s ease-in-out;">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex justify-content-center align-items-center fw-bold shadow-sm border border-light-subtle text-uppercase flex-shrink-0"
                                             style="width: 36px; height: 36px; background: #f8fafc; color: #2563eb; font-size: 0.78rem;">
                                            {{ substr($tx->user->name ?? 'G', 0, 1) }}
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-dark lh-sm mb-1" style="font-size: 0.85rem;">
                                                {{ $tx->user->name ?? 'Deleted Profile' }}
                                            </span>
                                            <span class="text-muted" style="font-size: 0.75rem;">
                                                {{ $tx->user->email ?? 'No email available' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                
                                <td class="py-3">
                                    <div class="fw-semibold text-dark text-truncate d-block mb-1" style="max-width: 260px; font-size: 0.85rem;" title="{{ $tx->property->title }}">
                                        {{ $tx->property->title }}
                                    </div>
                                    <span class="badge bg-light text-secondary border border-light-subtle rounded-1 text-uppercase px-2 py-1" style="font-size: 9px; font-weight: 600; letter-spacing: 0.3px;">
                                        {{ $tx->property->type ?? 'Property' }}
                                    </span>
                                </td>
                
                                <td class="py-3 fw-bold text-dark font-monospace" style="font-size: 0.88rem;">
                                    ₱{{ number_format($tx->host_earnings, 2) }}
                                </td>
                
                                <td class="py-3">
                                    @php
                                        if (!empty($tx->paid_at)) {
                                            $statusConfig = ['class' => 'bg-success bg-opacity-10 text-success border-success-subtle', 'label' => 'Paid'];
                                        } else {
                                            if ($tx->status === 'rejected' || $tx->status === 'cancelled') {
                                                $statusConfig = ['class' => 'bg-danger bg-opacity-10 text-danger border-danger-subtle', 'label' => 'Cancelled'];
                                            } else {
                                                $statusConfig = ['class' => 'bg-warning bg-opacity-10 text-warning-emphasis border-warning-subtle', 'label' => 'Pending'];
                                            }
                                        }
                                    @endphp
                                    <span class="badge {{ $statusConfig['class'] }} border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 fw-semibold" style="font-size: 0.72rem;">
                                        <span class="d-inline-block rounded-circle" style="width: 5px; height: 5px; background-color: currentColor;"></span>
                                        {{ $statusConfig['label'] }}
                                    </span>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <button class="btn btn-sm btn-light border border-light-subtle text-secondary fw-semibold px-2 py-1 shadow-none" data-bs-toggle="modal" data-bs-target="#txModal{{ $tx->id }}" style="font-size: 0.75rem; border-radius: 6px;">
                                            Details
                                        </button>
                                
                                        @if(empty($tx->paid_at) && $tx->status !== 'cancelled' && $tx->status !== 'rejected')
                                            <div class="dropdown d-inline-block position-static">
                                                <button class="btn btn-sm btn-dark px-2 py-1 dropdown-toggle shadow-none fw-semibold" type="button" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false" style="font-size: 0.75rem; border-radius: 6px;">
                                                    Manage
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border border-light-subtle py-1 mt-1" style="font-size: 0.78rem; border-radius: 8px; z-index: 1050;">
                                                    <li>
                                                        <form action="{{ route('host.billing.complete-cash', $tx->id) }}" method="POST" class="confirm-action-form" data-type="cash">
                                                            @csrf
                                                            <button type="button" class="dropdown-item text-success d-flex align-items-center gap-2 py-2 fw-medium">
                                                                <i class="bi bi-cash-coin fs-6"></i> Paid in Cash
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li><hr class="dropdown-divider my-1 border-light-subtle"></li>
                                                    <li>
                                                        <form action="{{ route('host.billing.cancel', $tx->id) }}" method="POST" class="confirm-action-form" data-type="cancel">
                                                            @csrf
                                                            <button type="button" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 fw-medium">
                                                                <i class="bi bi-x-circle-fill fs-6"></i> Guest Cancelled / No Stay
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @include('host.pages.billing.view', ['tx' => $tx])
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 bg-white">
                                    <div class="py-4">
                                        <div class="mb-3 text-secondary opacity-50">
                                            <i class="bi bi-receipt display-6"></i>
                                        </div>
                                        <h6 class="text-dark fw-bold mb-1" style="font-size: 0.95rem;">No transaction records found</h6>
                                        <p class="text-muted mb-0" style="font-size: 0.8rem;">Try altering your search or filter parameters to inspect historical reports.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($transactions->hasPages())
            <div class="card-footer mt-5 border-top border-light-subtle bg-white py-3">
                <div class="text-muted mb-2" style="font-size: 0.78rem;">
                    Showing revenue transactions for active property listings
                </div>
                <div>
                    {!! $transactions->withQueryString()->links('pagination::bootstrap-5') !!}
                </div>
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const actionForms = document.querySelectorAll('.confirm-action-form');
    
    actionForms.forEach(form => {
        const triggerBtn = form.querySelector('.trigger-submit-btn') || form.querySelector('button[type="button"]');
        
        if(triggerBtn) {
            triggerBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const actionType = form.getAttribute('data-type');
                
                let title = '';
                let text = '';
                let confirmButtonText = '';
                let confirmButtonClass = '';

                if (actionType === 'cash') {
                    title = 'Collect Cash Payment?';
                    text = 'Confirm that cash payment has been collected manually from the guest.';
                    confirmButtonText = 'Confirm Payment';
                    confirmButtonClass = 'btn btn-success btn-sm order-2 px-3 fw-semibold m-0';
                } else {
                    title = 'Cancel Booking Reference?';
                    text = 'Are you sure you want to log this booking as a cancellation or a no-show?';
                    confirmButtonText = 'Cancel Booking';
                    confirmButtonClass = 'btn btn-danger btn-sm order-2 px-3 fw-semibold m-0';
                }

                Swal.fire({
                    background: '#ffffff',
                    color: '#0f172a',
                    title: title,
                    text: text,
                    icon: 'question',
                    iconColor: actionType === 'cash' ? '#10b981' : '#ef4444',
                    buttonsStyling: false,
                    showCancelButton: true,
                    cancelButtonText: 'Dismiss',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-3 border border-light-subtle shadow-sm p-4',
                        title: 'fw-bold text-start p-0 m-0 fs-6 text-dark tracking-tight',
                        htmlContainer: 'text-start text-muted m-0 mt-2 p-0 modal-text-muted',
                        actions: 'w-100 justify-content-end gap-2 m-0 mt-4 p-0',
                        confirmButton: confirmButtonClass,
                        cancelButton: 'btn btn-light btn-sm order-1 px-3 fw-semibold border text-secondary m-0'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        }
    });
});
</script>
@endsection