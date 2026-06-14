<div class="modal fade" id="resModal-{{ $res->id }}" unset-tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            
            <div class="position-relative bg-light p-3 d-flex align-items-center justify-content-between border-bottom">
                <span class="text-uppercase text-muted fw-bold tracking-wider" style="font-size: 0.65rem; letter-spacing: 0.05em;">Reservation Summary</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
            </div>

            <div class="modal-body p-3.5 bg-white">
                <div class="mb-3">
                    <span class="text-uppercase text-muted fw-bold tracking-wider d-block mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Listing Unit Details</span>
                    <h6 class="text-dark fw-bold mb-0" style="font-size: 0.95rem;">{{ $res->property->title ?? 'N/A' }}</h6>
                    <span class="text-muted" style="font-size: 0.76rem;">{{ ucfirst($res->property->type ?? 'Property') }} · Standard Host Plan</span>
                </div>

                <hr class="my-3 text-black-50 opacity-10">

                <div class="mb-3">
                    <span class="text-uppercase text-muted fw-bold tracking-wider d-block mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Reservation Dates & Timing</span>
                    <div class="bg-light border rounded-2 p-2.5 d-flex align-items-center gap-2.5">
                        <div class="text-center bg-white border rounded px-2 py-1 shadow-xs" style="min-width: 50px;">
                            <span class="text-uppercase text-danger fw-bold d-block" style="font-size: 0.58rem; letter-spacing: 0.5px;">
                                {{ $res->check_in ? \Carbon\Carbon::parse($res->check_in)->format('M') : 'Check' }}
                            </span>
                            <span class="fw-bold text-dark d-block lh-1" style="font-size: 1.05rem;">
                                {{ $res->check_in ? \Carbon\Carbon::parse($res->check_in)->format('d') : 'In' }}
                            </span>
                        </div>
                        <div class="text-muted" style="font-size: 0.85rem;"><i class="bi bi-arrow-right"></i></div>
                        <div class="text-center bg-white border rounded px-2 py-1 shadow-xs" style="min-width: 50px;">
                            <span class="text-uppercase text-danger fw-bold d-block" style="font-size: 0.58rem; letter-spacing: 0.5px;">
                                {{ $res->check_out ? \Carbon\Carbon::parse($res->check_out)->format('M') : 'Check' }}
                            </span>
                            <span class="fw-bold text-dark d-block lh-1" style="font-size: 1.05rem;">
                                {{ $res->check_out ? \Carbon\Carbon::parse($res->check_out)->format('d') : 'Out' }}
                            </span>
                        </div>
                        <div class="ms-auto text-end me-2">
                            <span class="text-dark fw-bold d-block" style="font-size: 0.8rem;">{{ $res->property->fixed_days ?? 1 }} {{ Str::plural('Night', $res->property->fixed_days ?? 1) }}</span>
                            <span class="text-muted d-block" style="font-size: 0.7rem;">
                                Year: {{ $res->check_in ? \Carbon\Carbon::parse($res->check_in)->format('Y') : '2026' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="border rounded-2 p-2 h-100">
                            <span class="text-muted d-block" style="font-size: 0.68rem;">Guest Profile</span>
                            <span class="text-dark fw-semibold" style="font-size: 0.78rem;">{{ $res->user->name ?? 'Not specified' }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded-2 p-2 h-100">
                            <span class="text-muted d-block" style="font-size: 0.68rem;">Total Payout Earnings</span>
                            <span class="text-dark fw-bold" style="font-size: 0.78rem;">₱{{ number_format($res->total_price, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <span class="text-uppercase text-muted fw-bold tracking-wider d-block mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Message From Guest</span>
                    <div class="border rounded-2 p-2 bg-light-subtle">
                        <p class="text-dark mb-0 lh-sm {{ empty($res->message) ? 'text-muted fst-italic' : '' }}" style="font-size: 0.76rem; white-space: normal; word-break: break-word;">
                            {{ $res->message ?? 'No note left by the guest.' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>