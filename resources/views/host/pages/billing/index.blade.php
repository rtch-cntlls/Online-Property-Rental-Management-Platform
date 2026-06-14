@extends('layouts.host')
@section('title', 'Billing Transactions')

@section('content')
@include('components.sweetAlert')
<div class="container-fluid px-0">
   
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Incoming Revenue Track</h6>
            <p class="text-muted mb-0" style="font-size: 0.78rem;">Monitor real-time guest payouts, e-wallet transaction flows, and settlement clearances.</p>
        </div>
        <div>
            <button class="btn btn-dark border border-light-subtle shadow-sm px-2 py-1 d-flex align-items-center gap-1" style="font-size: 0.75rem; font-weight: 600; border-radius: 6px;">
                <i class="bi bi-download"></i> Export CSV
            </button>
        </div>
    </div>

    @include('host.pages.billing.card')

    @include('host.pages.billing.filter')

    <div class="card border-0 rounded-0 bg-white"> <div class="card-body p-0">
        <div class="table-responsive" style="overflow: visible !important;">
            <table class="table table-striped table-hover table-borderless align-middle mb-0" style="white-space: nowrap; font-size: 0.82rem; --bs-table-striped-bg: #f8fafc; --bs-table-hover-bg: #f1f5f9;">
                <thead class="table-light-subtle text-secondary fw-bold border-bottom border-light" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                    <tr>
                        <th class="ps-4 py-2 text-uppercase text-muted">Guest Details</th>
                        <th class="py-2 text-uppercase text-muted">Property Unit</th>
                        <th class="py-2 text-uppercase text-muted">Net Share</th>
                        <th class="py-2 text-uppercase text-muted">Settlement</th>
                        <th class="pe-4 py-2 text-end text-uppercase text-muted">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                        <tr style="transition: background-color 0.15s ease-in-out;">
                            <td class="ps-4 py-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex justify-content-center align-items-center fw-bold shadow-sm border border-light-subtle text-uppercase"
                                         style="width: 30px; height: 30px; background: #f0f7ff; color: #1d4ed8; font-size: 0.72rem;">
                                        {{ substr($tx->user->name ?? 'G', 0, 1) }}
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold text-dark lh-sm mb-0">
                                            {{ $tx->user->name ?? 'Deleted Profile' }}
                                        </span>
                                        <span class="text-muted lh-1" style="font-size: 0.72rem;">
                                            {{ $tx->user->email ?? '' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
            
                            <td class="py-2">
                                <div class="fw-semibold text-dark text-truncate d-block mb-0" style="max-width: 280px;" title="{{ $tx->property->title }}">
                                    {{ $tx->property->title }}
                                </div>
                                <span class="badge bg-light text-secondary border border-light-subtle rounded-1 text-uppercase" style="font-size: 9px; font-weight: 600; padding: 1px 4px; letter-spacing: 0.2px;">
                                    {{ $tx->property->type ?? 'Property' }}
                                </span>
                            </td>
            
                            <td class="py-2 fw-bold text-success">
                                ₱{{ number_format($tx->host_earnings, 2) }}
                            </td>
            
                            <td class="py-2">
                                @php
                                    if (!empty($tx->paid_at)) {
                                        $class = 'bg-success text-white';
                                        $label = 'Paid';
                                    } else {
                                        if ($tx->status === 'rejected' || $tx->status === 'cancelled') {
                                            $class = 'bg-danger text-white';
                                            $label = 'Cancelled';
                                        } else {
                                            $class = 'bg-warning text-dark border-warning-subtle';
                                            $label = 'Pending';
                                        }
                                    }
                                @endphp
                                <span class="badge {{ $class }} border rounded-1 px-2 py-1 d-inline-flex align-items-center gap-1" style="font-size: 0.7rem; font-weight: 600;">
                                    <span class="d-inline-block rounded-circle" style="width: 4px; height: 4px; background-color: currentColor;"></span>
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="pe-4 py-2 text-end">
                                <div class="d-flex align-items-center justify-content-end gap-1">
                                    
                                    <button class="btn btn-sm btn-light border text-secondary px-2.5 py-1" data-bs-toggle="modal" data-bs-target="#txModal{{ $tx->id }}" style="font-size: 0.72rem; border-radius: 4px; font-weight: 500;">
                                        View details
                                    </button>
                            
                                    @if(empty($tx->paid_at) && $tx->status !== 'cancelled' && $tx->status !== 'rejected')
                                        <div class="dropdown d-inline-block position-static">
                                            <button class="btn btn-sm btn-dark px-2 py-1 dropdown-toggle align-items-center" type="button" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false" style="font-size: 0.72rem; border-radius: 4px; font-weight: 500;">
                                                Manage
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-light-subtle py-1" style="font-size: 0.78rem;">
                                                <li>
                                                    <form action="{{ route('host.billing.complete-cash', $tx->id) }}" method="POST" class="confirm-action-form" data-type="cash">
                                                        @csrf
                                                        <button type="button" class="dropdown-item text-success d-flex align-items-center gap-2 py-1.5 trigger-submit-btn">
                                                            <i class="bi bi-cash-coin"></i> Paid in Cash
                                                        </button>
                                                    </form>
                                                </li>
                            
                                                <li>
                                                    <form action="{{ route('host.billing.cancel', $tx->id) }}" method="POST" class="confirm-action-form" data-type="cancel">
                                                        @csrf
                                                        <button type="button" class="dropdown-item text-danger d-flex align-items-center gap-2 py-1.5 trigger-submit-btn">
                                                            <i class="bi bi-x-circle-fill"></i> Guest Cancelled / No Stay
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
                        @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

    @if($transactions->hasPages())
        <div class="card-footer bg-white border border-top-0 border-light-subtle px-4 py-2 d-flex justify-content-end">
            {!! $transactions->withQueryString()->links('pagination::bootstrap-5') !!}
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const actionForms = document.querySelectorAll('.confirm-action-form');
    
    actionForms.forEach(form => {
        const triggerBtn = form.querySelector('.trigger-submit-btn');
        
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
                    popup: 'rounded-2 border border-light-subtle shadow-sm p-4',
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
    });
});
</script>

<style>
    .modal-text-muted {
        font-size: 13px !important;
        line-height: 1.5 !important;
    }
</style>
@endsection