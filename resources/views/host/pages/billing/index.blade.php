@extends('layouts.host')
@section('title', 'Billing Transactions')

@section('content')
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

    <div class="card border-0 rounded-0 overflow-hidden bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-borderless align-middle mb-0" style="white-space: nowrap; font-size: 0.82rem; --bs-table-striped-bg: #f8fafc; --bs-table-hover-bg: #f1f5f9;">
                    <thead class="table-light-subtle text-secondary fw-bold border-bottom border-light" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="ps-4 py-2 text-uppercase text-muted" style="width: 25%;">Guest Details</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 35%;">Property Unit</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 15%;">Net Share</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 13%;">Settlement</th>
                            <th class="pe-4 py-2 text-end text-uppercase text-muted" style="width: 12%;">Actions</th>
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
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-sm btn-dark px-2 py-1 dropdown-toggle align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.72rem; border-radius: 4px; font-weight: 500;">
                                                    Manage
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-light-subtle py-1" style="font-size: 0.78rem;">
                                                    
                                                    <li>
                                                        <form action="{{ route('host.billing.complete-cash', $tx->id) }}" method="POST" onsubmit="return confirm('Confirm cash payment collected manually from guest?')">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item text-success d-flex align-items-center gap-2 py-1.5">
                                                                <i class="bi bi-cash-coin"></i> Paid in Cash
                                                            </button>
                                                        </form>
                                                    </li>
                                
                                                    <li>
                                                        <form action="{{ route('host.billing.cancel', $tx->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking reference?')">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-1.5">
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
                            <tr>
                                <td colspan="5" class="text-center py-5 bg-white">
                                    <div class="py-4">
                                        <div class="mb-2 text-muted opacity-25">
                                            <i class="bi bi-funnel display-6"></i>
                                        </div>
                                        <h6 class="text-secondary fw-bold mb-1" style="font-size: 0.85rem;">No records</h6>
                                    </div>
                                </td>
                            </tr>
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
@endsection