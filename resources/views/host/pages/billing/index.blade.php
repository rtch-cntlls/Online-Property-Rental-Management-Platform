@extends('layouts.host')

@section('title', 'Billing Transactions')
@section('page_heading', 'Billing Transactions')
@section('content')
@include('components.sweetAlert')

<div class="host-billing-page">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="host-billing-title fw-bold mb-1">
                Incoming Revenue Track
            </h2>
            <p class="host-billing-subtitle mb-0">
                Monitor real-time guest payouts, e-wallet transaction flows, and settlement clearances.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 align-self-start align-self-md-center">
            <a href="{{ route('host.billing.index', array_merge(request()->query(), ['export' => 'csv'])) }}"
               class="btn btn-sm host-export-btn rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 bg-white border border-light shadow-sm">
                <i class="bi bi-download"></i>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    @include('host.pages.billing.card')

    <!-- Filter Toolbar -->
    @include('host.pages.billing.filter')

    <!-- Transactions Table Card -->
    <div class="host-billing-table-card rounded-3 bg-white border border-light shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table host-billing-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 host-col-guest">Guest Details</th>
                        <th class="host-col-property">Property Unit</th>
                        <th class="host-col-share">Net Share</th>
                        <th class="host-col-status">Settlement</th>
                        <th class="pe-4 text-end host-col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                        @php
                            $guestName = trim((string) ($tx->user->name ?? 'Deleted Profile'));
                            $guestEmail = trim((string) ($tx->user->email ?? 'No email available'));
                            $guestInitial = strtoupper(substr($guestName !== '' ? $guestName : 'G', 0, 1));
                            $propertyTitle = trim((string) ($tx->property->title ?? 'Listing Unavailable'));
                            $propertyType = trim((string) ($tx->property->type ?? 'Property'));
                            $netShare = (float) ($tx->host_earnings ?? 0);

                            if (!empty($tx->paid_at)) {
                                $badgeClass = 'host-badge-paid';
                                $badgeLabel = 'Paid';
                            } elseif (in_array((string) $tx->status, ['rejected', 'cancelled'], true)) {
                                $badgeClass = 'host-badge-cancelled';
                                $badgeLabel = 'Cancelled';
                            } else {
                                $badgeClass = 'host-badge-pending';
                                $badgeLabel = 'Pending';
                            }

                            $canManage = empty($tx->paid_at) && !in_array((string) $tx->status, ['cancelled', 'rejected'], true);
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="host-billing-avatar rounded-3 fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0">
                                        {{ $guestInitial }}
                                    </span>
                                    <div class="overflow-hidden lh-sm">
                                        <div class="host-billing-guest-name fw-semibold text-truncate">
                                            {{ $guestName }}
                                        </div>
                                        <div class="host-billing-guest-email text-truncate">
                                            {{ $guestEmail }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="host-billing-prop-title fw-semibold text-truncate" title="{{ $propertyTitle }}">
                                    {{ $propertyTitle }}
                                </div>
                                <span class="host-billing-type-badge rounded-2 border border-light text-uppercase fw-semibold d-inline-block mt-1">
                                    {{ $propertyType }}
                                </span>
                            </td>

                            <td>
                                <span class="host-billing-amount fw-bold">
                                    &#8369;{{ number_format($netShare, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="host-status-badge rounded-pill fw-semibold d-inline-flex align-items-center gap-2 {{ $badgeClass }}">
                                    <span class="host-status-dot rounded-circle"></span>
                                    <span>{{ $badgeLabel }}</span>
                                </span>
                            </td>

                            <td class="pe-4 text-end">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <button type="button"
                                            class="btn btn-sm host-detail-btn rounded-3 px-3 py-1 fw-semibold"
                                            data-bs-toggle="modal"
                                            data-bs-target="#txModal{{ $tx->id }}">
                                        Details
                                    </button>

                                    @if($canManage)
                                        <div class="dropdown d-inline-block position-static">
                                            <button type="button"
                                                    class="btn btn-sm host-manage-btn rounded-3 px-3 py-1 fw-semibold dropdown-toggle"
                                                    data-bs-toggle="dropdown"
                                                    data-bs-boundary="viewport"
                                                    aria-expanded="false">
                                                Manage
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end host-billing-menu rounded-3 border border-light shadow-sm p-1">
                                                <li>
                                                    <form action="{{ route('host.billing.complete-cash', $tx->id) }}"
                                                          method="POST"
                                                          class="confirm-action-form"
                                                          data-type="cash">
                                                        @csrf
                                                        <button type="button"
                                                                class="dropdown-item host-menu-item host-menu-cash rounded-2 fw-semibold d-flex align-items-center gap-2 py-2">
                                                            <i class="bi bi-cash-coin"></i>
                                                            <span>Paid in Cash</span>
                                                        </button>
                                                    </form>
                                                </li>
                                                <li><hr class="dropdown-divider my-1 border-light"></li>
                                                <li>
                                                    <form action="{{ route('host.billing.cancel', $tx->id) }}"
                                                          method="POST"
                                                          class="confirm-action-form"
                                                          data-type="cancel">
                                                        @csrf
                                                        <button type="button"
                                                                class="dropdown-item host-menu-item host-menu-cancel rounded-2 fw-semibold d-flex align-items-center gap-2 py-2">
                                                            <i class="bi bi-x-circle"></i>
                                                            <span>Guest Cancelled / No Stay</span>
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
                            <td colspan="5" class="text-center py-5">
                                <div class="host-billing-empty py-4">
                                    <i class="bi bi-receipt d-block mb-2"></i>
                                    <h3 class="host-billing-empty-title fw-bold mb-1">No transaction records found</h3>
                                    <p class="mb-0">Try altering your search or filter parameters to inspect historical reports.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($transactions, 'hasPages') && $transactions->hasPages())
            <div class="host-billing-footer px-4 py-3 border-top border-light bg-white">
                <div class="host-billing-footer-note mb-2">
                    Showing revenue transactions for active property listings
                </div>
                <div>
                    {!! $transactions->withQueryString()->links('pagination::bootstrap-5') !!}
                </div>
            </div>
        @endif
    </div>
</div>
<script src="{{ asset('script/host/billing/transactions.js') }}"></script>
@endsection