@php
    $checkInDate = !empty($res->check_in) ? \Carbon\Carbon::parse($res->check_in) : null;
    $checkOutDate = !empty($res->check_out) ? \Carbon\Carbon::parse($res->check_out) : null;
    $nightsCount = max(1, (int) ($res->property->fixed_days ?? 1));
    $propertyTitle = trim((string) ($res->property->title ?? 'Listing Unavailable'));
    $propertyType = ucfirst(trim((string) ($res->property->type ?? 'Property')));
    $guestName = trim((string) ($res->user->name ?? 'Guest User'));
    $guestEmail = trim((string) ($res->user->email ?? ''));
    $guestMessage = trim((string) ($res->message ?? ''));
    $totalPayout = (float) ($res->total_price ?? 0);
@endphp

<div class="modal fade"
     id="resModal-{{ $res->id }}"
     tabindex="-1"
     aria-labelledby="resModalLabel-{{ $res->id }}"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered host-res-modal-dialog">
        <div class="modal-content host-res-modal rounded-3 border border-light shadow overflow-hidden bg-white">
            <!-- Modal Header -->
            <div class="host-res-modal-header px-4 py-3 border-bottom border-light d-flex align-items-center justify-content-between">
                <h6 class="modal-title fw-bold mb-0" id="resModalLabel-{{ $res->id }}">
                    Summary Breakdown
                </h6>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
                <!-- Listing Unit Details -->
                <div class="pb-3 mb-3 border-bottom border-light">
                    <span class="host-res-meta-label text-uppercase fw-bold d-block mb-1">
                        Listing Unit Details
                    </span>
                    <div class="host-res-modal-prop fw-bold mb-2">
                        {{ $propertyTitle }}
                    </div>
                    <span class="host-res-modal-badge rounded-2 border border-light text-uppercase fw-semibold d-inline-block">
                        {{ $propertyType }} &middot; Standard Host Plan
                    </span>
                </div>

                <!-- Stay Dates & Duration -->
                <div class="mb-3">
                    <span class="host-res-meta-label text-uppercase fw-bold d-block mb-2">
                        Stay Dates &amp; Duration
                    </span>

                    <div class="host-res-date-panel rounded-3 border border-light p-3 d-flex align-items-center gap-3">
                        <div class="host-res-date-tile text-center bg-white border border-light rounded-3 px-3 py-2 shadow-sm">
                            <span class="host-res-date-month text-uppercase fw-bold d-block">
                                {{ $checkInDate ? $checkInDate->format('M') : 'CHECK' }}
                            </span>
                            <span class="host-res-date-day fw-bold  d-block mt-1">
                                {{ $checkInDate ? $checkInDate->format('d') : 'IN' }}
                            </span>
                        </div>

                        <i class="bi bi-arrow-right host-res-date-arrow"></i>

                        <div class="host-res-date-tile text-center bg-white border border-light rounded-3 px-3 py-2 shadow-sm">
                            <span class="host-res-date-month text-uppercase fw-bold d-block">
                                {{ $checkOutDate ? $checkOutDate->format('M') : 'CHECK' }}
                            </span>
                            <span class="host-res-date-day fw-bold  d-block mt-1">
                                {{ $checkOutDate ? $checkOutDate->format('d') : 'OUT' }}
                            </span>
                        </div>

                        <div class="ms-auto text-end">
                            <span class="host-res-duration-val fw-bold d-block">
                                {{ $nightsCount }} {{ \Illuminate\Support\Str::plural('Night', $nightsCount) }}
                            </span>
                            <span class="host-res-duration-year  d-block">
                                {{ $checkInDate ? $checkInDate->format('Y') : date('Y') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Guest & Payout -->
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <div class="host-res-info-box rounded-3 border border-light p-3 h-100">
                            <span class="host-res-meta-label text-uppercase fw-bold d-block mb-1">
                                Guest Profile
                            </span>
                            <span class="host-res-info-val fw-semibold text-truncate d-block" title="{{ $guestName }}">
                                {{ $guestName }}
                            </span>
                            @if($guestEmail !== '')
                                <span class="host-res-info-sub text-truncate d-block" title="{{ $guestEmail }}">
                                    {{ $guestEmail }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="host-res-info-box rounded-3 border border-light p-3 h-100">
                            <span class="host-res-meta-label text-uppercase fw-bold d-block mb-1">
                                Total Payout
                            </span>
                            <span class="host-res-payout-val fw-bold  d-block">
                                &#8369;{{ number_format($totalPayout, 2) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Message From Guest -->
                <div>
                    <span class="host-res-meta-label text-uppercase fw-bold d-block mb-2">
                        Message From Guest
                    </span>
                    <div class="host-res-note-box rounded-3 border border-light p-3">
                        @if($guestMessage !== '')
                            <p class="host-res-note-text mb-0">{{ $guestMessage }}</p>
                        @else
                            <p class="host-res-note-empty fst-italic mb-0">
                                No special notes or requests left by the guest.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer host-res-modal-footer px-4 py-3 border-top border-light">
                <button type="button"
                        class="btn btn-sm host-res-close-btn rounded-3 px-4 py-2 fw-semibold"
                        data-bs-dismiss="modal">
                    Close Summary
                </button>
            </div>
        </div>
    </div>
</div>