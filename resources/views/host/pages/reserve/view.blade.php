<div class="modal fade" id="resModal-{{ $res->id }}" tabindex="-1" aria-labelledby="resModalLabel-{{ $res->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-white">
            <div class="bg-light px-4 py-3 d-flex align-items-center justify-content-between border-bottom border-light-subtle">
                <div>
                    <h6 class="modal-title fw-bold text-dark mb-0" id="resModalLabel-{{ $res->id }}" style="font-size: 0.95rem;">Summary Breakdown</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
            
                <div class="mb-3">
                    <span class="text-uppercase fw-bold text-muted d-block mb-1" style="font-size: 9px; letter-spacing: 0.08em;">Listing Unit Details</span>
                    <h5 class="text-dark fw-bold mb-1" style="font-size: 1.05rem; letter-spacing: -0.01em;">{{ $res->property->title ?? 'N/A' }}</h5>
                    <span class="badge bg-light text-secondary border border-light-subtle rounded-1 text-uppercase px-2 py-1" style="font-size: 9px; font-weight: 600;">
                        {{ ucfirst($res->property->type ?? 'Property') }} · Standard Host Plan
                    </span>
                </div>

                <hr class="my-3 text-secondary opacity-10">

                <div class="mb-3">
                    <span class="text-uppercase fw-bold text-muted d-block mb-2" style="font-size: 9px; letter-spacing: 0.08em;">Stay Dates & Duration</span>
                    <div class="bg-light border border-light-subtle rounded-3 p-3 d-flex align-items-center gap-3">
                        
                        <div class="text-center bg-white border border-light-subtle rounded-2 px-3 py-2 shadow-sm" style="min-width: 60px;">
                            <span class="text-uppercase text-danger fw-bold d-block" style="font-size: 9px; letter-spacing: 0.5px;">
                                {{ $res->check_in ? \Carbon\Carbon::parse($res->check_in)->format('M') : 'CHECK' }}
                            </span>
                            <span class="fw-bold text-dark d-block lh-1 mt-1" style="font-size: 1.15rem;">
                                {{ $res->check_in ? \Carbon\Carbon::parse($res->check_in)->format('d') : 'IN' }}
                            </span>
                        </div>

                        <div class="text-muted" style="font-size: 1rem;"><i class="bi bi-arrow-right"></i></div>

                        <div class="text-center bg-white border border-light-subtle rounded-2 px-3 py-2 shadow-sm" style="min-width: 60px;">
                            <span class="text-uppercase text-danger fw-bold d-block" style="font-size: 9px; letter-spacing: 0.5px;">
                                {{ $res->check_out ? \Carbon\Carbon::parse($res->check_out)->format('M') : 'CHECK' }}
                            </span>
                            <span class="fw-bold text-dark d-block lh-1 mt-1" style="font-size: 1.15rem;">
                                {{ $res->check_out ? \Carbon\Carbon::parse($res->check_out)->format('d') : 'OUT' }}
                            </span>
                        </div>

                        <div class="ms-auto text-end">
                            <span class="text-dark fw-bold d-block" style="font-size: 0.88rem;">{{ $res->property->fixed_days ?? 1 }} {{ Str::plural('Night', $res->property->fixed_days ?? 1) }}</span>
                            <span class="text-muted d-block font-monospace" style="font-size: 10px;">
                                {{ $res->check_in ? \Carbon\Carbon::parse($res->check_in)->format('Y') : '2026' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="bg-light border border-light-subtle rounded-3 p-3 h-100">
                            <span class="text-muted d-block text-uppercase fw-semibold mb-1" style="font-size: 9px; letter-spacing: 0.05em;">Guest Profile</span>
                            <span class="text-dark fw-semibold text-truncate d-block" style="font-size: 0.85rem;" title="{{ $res->user->name ?? 'Not specified' }}">
                                {{ $res->user->name ?? 'Not specified' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light border border-light-subtle rounded-3 p-3 h-100">
                            <span class="text-muted d-block text-uppercase fw-semibold mb-1" style="font-size: 9px; letter-spacing: 0.05em;">Total Payout</span>
                            <span class="text-dark fw-bold font-monospace" style="font-size: 0.95rem;">₱{{ number_format($res->total_price, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <span class="text-uppercase fw-bold text-muted d-block mb-1" style="font-size: 9px; letter-spacing: 0.08em;">Message From Guest</span>
                    <div class="border border-light-subtle rounded-3 p-3 bg-light bg-opacity-50">
                        <p class="text-dark mb-0 lh-base {{ empty($res->message) ? 'text-muted fst-italic' : '' }}" style="font-size: 0.82rem; word-break: break-word;">
                            {{ $res->message ?? 'No special notes or requests left by the guest.' }}
                        </p>
                    </div>
                </div>

            </div>

            <div class="modal-footer bg-light border-top border-light-subtle px-4 py-3">
                <button type="button" class="btn btn-dark btn-sm px-4 rounded-pill fw-semibold shadow-none" data-bs-dismiss="modal" style="font-size: 12px;">Close Summary</button>
            </div>

        </div>
    </div>
</div>