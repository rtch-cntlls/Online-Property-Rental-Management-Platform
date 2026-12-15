@php
    $hostEarnings = (float) ($tx->host_earnings ?? 0);
    $grossTotal = (float) ($tx->total_price ?? 0);
    $reference = trim((string) ($tx->transaction_reference ?? ''));
    $guestName = trim((string) ($tx->user->name ?? 'Deleted Profile'));
    $guestEmail = trim((string) ($tx->user->email ?? ''));
    $method = trim((string) ($tx->payment_method ?? ''));
    $propertyTitle = trim((string) ($tx->property->title ?? 'Untitled Property'));

    $checkInText = !empty($tx->check_in)
        ? \Carbon\Carbon::parse($tx->check_in)->format('M d, Y')
        : 'N/A';
    $checkOutText = !empty($tx->check_out)
        ? \Carbon\Carbon::parse($tx->check_out)->format('M d, Y')
        : 'N/A';

    $isPaid = !empty($tx->paid_at);
    $isCancelled = in_array($tx->status ?? null, ['rejected', 'cancelled'], true);
@endphp

<div class="modal fade"
     id="txModal{{ $tx->id }}"
     tabindex="-1"
     aria-labelledby="txModalLabel{{ $tx->id }}"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content host-tx-modal rounded-3 border border-light shadow-sm overflow-hidden bg-white">

            <!-- Modal Header -->
            <div class="modal-header host-tx-header border-bottom border-light px-4 py-3 bg-white">
                <div>
                    <h6 class="modal-title fw-bold mb-1" id="txModalLabel{{ $tx->id }}">
                        Transaction Specifications
                    </h6>
                    <p class="host-tx-subtitle mb-0">
                        Ledger breakdown and settlement details for booking #{{ $tx->id }}.
                    </p>
                </div>
                <button type="button"
                        class="btn-close shadow-none"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-0">
                <div class="row g-0">

                    <!-- Left Column: Payout & Settlement -->
                    <div class="col-12 col-md-5 host-tx-summary-col border-end border-light p-4 d-flex flex-column justify-content-between">
                        <div>
                            <span class="host-tx-eyebrow text-uppercase fw-bold d-block mb-1">
                                Host Net Payout
                            </span>
                            <div class="host-tx-payout fw-bold  mb-3">
                                &#8369;{{ number_format($hostEarnings, 2) }}
                            </div>

                            <span class="host-tx-label d-block mb-2">Settlement Status</span>
                            @if($isPaid)
                                <span class="host-tx-badge host-tx-badge-paid rounded-pill d-inline-flex align-items-center gap-1 fw-semibold">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Paid &amp; Settled</span>
                                </span>
                            @elseif($isCancelled)
                                <span class="host-tx-badge host-tx-badge-cancelled rounded-pill d-inline-flex align-items-center gap-1 fw-semibold">
                                    <i class="bi bi-x-circle-fill"></i>
                                    <span>Cancelled</span>
                                </span>
                            @else
                                <span class="host-tx-badge host-tx-badge-pending rounded-pill d-inline-flex align-items-center gap-1 fw-semibold">
                                    <i class="bi bi-clock-history"></i>
                                    <span>Pending Settlement</span>
                                </span>
                            @endif
                        </div>

                        <div class="pt-3 mt-4 border-top border-light d-flex align-items-center justify-content-between">
                            <span class="host-tx-label">Gross Charged</span>
                            <span class="host-tx-gross fw-bold ">
                                &#8369;{{ number_format($grossTotal, 2) }}
                            </span>
                        </div>
                    </div>

                    <!-- Right Column: Audit Fields -->
                    <div class="col-12 col-md-7 p-4 bg-white">
                        <div class="row g-3">

                            <div class="col-12 pb-3 border-bottom border-light">
                                <span class="host-tx-label d-block mb-1">Reference ID</span>
                                @if($reference !== '')
                                    <span class="host-tx-ref  fw-bold rounded-2 px-2 py-1 d-inline-block">
                                        {{ $reference }}
                                    </span>
                                @else
                                    <span class="host-tx-empty fst-italic">No reference code recorded</span>
                                @endif
                            </div>

                            <div class="col-12 col-sm-6 pb-3 border-bottom border-light">
                                <span class="host-tx-label d-block mb-1">Guest</span>
                                <span class="host-tx-value fw-semibold d-block text-truncate" title="{{ $guestName }}">
                                    {{ $guestName }}
                                </span>
                                @if($guestEmail !== '')
                                    <span class="host-tx-subvalue d-block text-truncate" title="{{ $guestEmail }}">
                                        {{ $guestEmail }}
                                    </span>
                                @endif
                            </div>

                            <div class="col-12 col-sm-6 pb-3 border-bottom border-light">
                                <span class="host-tx-label d-block mb-1">Payment Channel</span>
                                @if($method === 'GCash')
                                    <span class="host-tx-channel host-tx-channel-gcash rounded-2 fw-semibold d-inline-block mt-1">
                                        GCash
                                    </span>
                                @elseif($method === 'Maya')
                                    <span class="host-tx-channel host-tx-channel-maya rounded-2 fw-semibold d-inline-block mt-1">
                                        Maya
                                    </span>
                                @else
                                    <span class="host-tx-channel host-tx-channel-none rounded-2 fw-medium d-inline-block mt-1">
                                        {{ $method !== '' ? $method : 'Not specified' }}
                                    </span>
                                @endif
                            </div>

                            <div class="col-12 pb-3 border-bottom border-light">
                                <span class="host-tx-label d-block mb-1">Property</span>
                                <span class="host-tx-value fw-semibold d-block text-truncate" title="{{ $propertyTitle }}">
                                    {{ $propertyTitle }}
                                </span>
                            </div>

                            <div class="col-12">
                                <span class="host-tx-label d-block mb-1">Stay Dates</span>
                                <span class="host-tx-value fw-medium d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-calendar3 host-tx-icon"></i>
                                    <span>{{ $checkInText }} &mdash; {{ $checkOutText }}</span>
                                </span>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer host-tx-footer border-top border-light px-4 py-3 justify-content-end">
                <button type="button"
                        class="btn btn-sm host-tx-close-btn rounded-3 px-3 py-2 fw-semibold"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>