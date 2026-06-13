<div class="modal fade" id="txModal{{ $tx->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden bg-white">
            
            <div class="modal-header border-bottom border-light px-4 py-3 bg-white">
                <div>
                    <h6 class="modal-title fw-bold text-dark mb-0">Transaction Specifications</h6>
                    <small class="text-muted">Ledger audit details for this billing breakdown</small>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
                <div class="row g-0">
                    
                    <div class="col-md-5 bg-light-subtle border-end border-light p-4 d-flex flex-column justify-content-between">
                        <div>
                            <span class="text-muted text-uppercase tracking-wider fw-semibold small d-block mb-1">Host Net Payout</span>
                            <h2 class="fw-bold text-success mb-3">₱{{ number_format($tx->host_earnings, 2) }}</h2>
                            
                            <div class="mb-4">
                                <span class="text-secondary small d-block mb-1">Settlement Flag</span>
                                @if(!empty($tx->paid_at))
                                    <span class="badge-status badge-status-success d-inline-flex align-items-center">
                                        <i class="bi bi-check-circle-fill me-1"></i> Paid & Secured
                                    </span>
                                @elseif($tx->status === 'rejected' || $tx->status === 'cancelled')
                                    <span class="badge-status badge-status-danger d-inline-flex align-items-center">
                                        <i class="bi bi-dash-circle-fill me-1"></i> Cancelled
                                    </span>
                                @else
                                    <span class="badge-status badge-status-warning d-inline-flex align-items-center">
                                        <i class="bi bi-hourglass-split me-1"></i> Awaiting Cash
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="pt-3 border-top border-light-subtle">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-secondary small">Gross Charged</span>
                                <span class="text-dark fw-bold small">₱{{ number_format($tx->total_price, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7 p-4">
                        <div class="row g-3">
                            
                            <div class="col-12 pb-2 border-bottom border-light">
                                <span class="text-secondary small d-block mb-1">Reference ID</span>
                                @if($tx->transaction_reference)
                                    <span class="font-monospace text-dark fw-bold bg-light px-2 py-1 rounded border text-uppercase small d-inline-block">
                                        {{ $tx->transaction_reference }}
                                    </span>
                                @else
                                    <span class="text-muted fst-italic small">-- Missing Code --</span>
                                @endif
                            </div>

                            <div class="col-sm-6 pb-2 border-bottom border-light">
                                <span class="text-secondary small d-block mb-1">Guest Profile</span>
                                <span class="fw-semibold text-dark d-block small text-truncate">{{ $tx->user->name ?? 'Deleted Profile' }}</span>
                                <span class="text-muted small d-block text-truncate">{{ $tx->user->email ?? '' }}</span>
                            </div>

                            <div class="col-sm-6 pb-2 border-bottom border-light">
                                <span class="text-secondary small d-block mb-1">Gateway Channel</span>
                                <div class="pt-1">
                                    @if($tx->payment_method === 'GCash')
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-0 fw-semibold small">GCash</span>
                                    @elseif($tx->payment_method === 'Maya')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0 fw-semibold small">Maya</span>
                                    @else
                                        <span class="badge bg-light text-muted border rounded-pill px-2 py-0 fw-semibold small">Unselected</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-12 pb-2 border-bottom border-light">
                                <span class="text-secondary small d-block mb-1">Property Listing</span>
                                <span class="fw-medium text-dark small d-block text-truncate" title="{{ $tx->property->title }}">
                                    {{ $tx->property->title }}
                                </span>
                            </div>

                            <div class="col-12">
                                <span class="text-secondary small d-block mb-1">Duration Run</span>
                                <span class="text-dark small fw-medium d-flex align-items-center">
                                    <i class="bi bi-calendar3 me-2 text-muted"></i>
                                    {{ \Carbon\Carbon::parse($tx->check_in)->format('M d, Y') }} — {{ \Carbon\Carbon::parse($tx->check_out)->format('M d, Y') }}
                                </span>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer bg-light border-top border-light px-4 py-2 justify-content-end">
                <button type="button" class="btn btn-sm btn-outline-secondary px-3 py-1 rounded-2 fw-medium" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>