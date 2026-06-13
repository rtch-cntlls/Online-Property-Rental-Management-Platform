<div class="modal fade" id="paymentModal{{ $res->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 720px;">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            
            @php

                $hostProfile = $res->property->user->hostProfile ?? null;
                $allowedMethod = $hostProfile ? $hostProfile->payout_method : 'gcash';
            @endphp

            <div class="modal-header bg-white border-bottom-0 pt-4 px-4 pb-2">
                <div class="d-flex flex-column">
                    <h5 class="modal-title fw-bold text-dark lh-sm" style="letter-spacing: -0.5px;">Secure Checkout</h5>
                    <p class="text-muted small mb-0">Complete your transaction using the host's verified e-Wallet gateway channel.</p>
                </div>
                <button type="button" class="btn-close align-self-start border-0 bg-transparent p-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('reservations.pay', $res->id) }}" method="POST">
                @csrf
                <div class="modal-body px-4 pt-1 pb-2">
                    <div class="row g-4">
                        
                        <div class="col-12 col-md-6 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded-3 border mb-3" style="border-color: #e4e4e7 !important;">
                                    <span class="text-secondary fw-medium small">Total Amount Due</span>
                                    <span class="fw-bold text-orange fs-5" style="letter-spacing: -0.3px;">₱{{ number_format($res->total_price, 2) }}</span>
                                </div>
                                
                                <div class="d-flex flex-column gap-2 custom-payment-group mb-3">
                                    <label class="form-label text-dark fw-bold small mb-1">1. Payment Channel</label>
                                    
                                    @if($allowedMethod === 'gcash')
                                        <label class="payment-card border rounded-3 p-2 d-flex align-items-center justify-content-between cursor-pointer bg-white position-relative transition-all m-0">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="brand-badge d-flex align-items-center justify-content-center rounded-2" style="width: 36px; height: 36px; background: #e0f2fe;">
                                                    <i class="bi bi-phone-fill text-primary fs-6"></i>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-bold text-dark small">GCash e-Wallet</span>
                                                    @if(!empty($hostProfile->gcash_number))
                                                        <span class="text-muted fs-8">{{ $hostProfile->gcash_number }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <input type="radio" name="payment_method" value="GCash" checked class="form-check-input border-secondary custom-radio">
                                        </label>
                                    @endif

                                    @if($allowedMethod === 'maya')
                                        <label class="payment-card border rounded-3 p-2 d-flex align-items-center justify-content-between cursor-pointer bg-white position-relative transition-all m-0">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="brand-badge d-flex align-items-center justify-content-center rounded-2" style="width: 36px; height: 36px; background: #f0fdf4;">
                                                    <i class="bi bi-lightning-charge-fill text-success fs-6"></i>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-bold text-dark small">Maya Pay</span>
                                                    @if(!empty($hostProfile->maya_number))
                                                        <span class="text-muted fs-8">{{ $hostProfile->maya_number }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <input type="radio" name="payment_method" value="Maya" checked class="form-check-input border-secondary custom-radio">
                                        </label>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-dark fw-bold small mb-1">2. Paste Reference Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0 text-muted" style="border-color: #cbd5e1;"><i class="bi bi-receipt"></i></span>
                                        <input type="text" name="transaction_reference" required placeholder="Enter the 13-digit tracking code" 
                                               class="form-control border-start-0 fs-8 py-2" style="border-color: #cbd5e1; font-weight: 500;"
                                               pattern="[A-Za-z0-9\s\-]{8,20}">
                                    </div>
                                    <div class="form-text text-muted" style="font-size: 0.7rem;">Input the official transaction ID from your SMS receipt notification.</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-center p-4 rounded-3 border bg-light d-flex flex-column align-items-center justify-content-center h-100" style="border-color: #e4e4e7 !important; min-height: 260px;">
                                
                                @if($allowedMethod === 'gcash')
                                    <div id="qr-display-gcash-{{ $res->id }}" class="w-100">
                                        <div class="mb-2 text-primary small fw-bold d-flex align-items-center justify-content-center gap-1">
                                            <i class="bi bi-qr-code-scan"></i> Scan Host GCash QR
                                        </div>
                                        
                                        @if($hostProfile && $hostProfile->payout_qr_image)
                                            <img src="{{ asset($hostProfile->payout_qr_image) }}" 
                                                 alt="Host GCash QR" class="img-fluid border p-2 rounded-3 bg-white shadow-sm mb-2" style="width: 160px; height: 160px; object-fit: contain;">
                                        @else
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=GCash-Payment-Ref-{{ $res->id }}&color=0063e6" 
                                                 alt="Fallback GCash QR" class="img-fluid border p-2 rounded-3 bg-white shadow-sm mb-2" style="width: 160px; height: 160px;">
                                        @endif
                                    </div>
                                @endif

                                @if($allowedMethod === 'maya')
                                    <div id="qr-display-maya-{{ $res->id }}" class="w-100">
                                        <div class="mb-2 text-success small fw-bold d-flex align-items-center justify-content-center gap-1">
                                            <i class="bi bi-qr-code-scan"></i> Scan Host Maya QR
                                        </div>

                                        @if($hostProfile && $hostProfile->payout_qr_image)
                                            <img src="{{ asset($hostProfile->payout_qr_image) }}" 
                                                 alt="Host Maya QR" class="img-fluid border p-2 rounded-3 bg-white shadow-sm mb-2" style="width: 160px; height: 160px; object-fit: contain;">
                                        @else
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=Maya-Payment-Ref-{{ $res->id }}&color=00b159" 
                                                 alt="Fallback Maya QR" class="img-fluid border p-2 rounded-3 bg-white shadow-sm mb-2" style="width: 160px; height: 160px;">
                                        @endif
                                    </div>
                                @endif
                                
                                <span class="text-muted lh-sm d-block px-2" style="font-size: 0.72rem;">
                                    Open your mobile e-wallet application scan feature, capture this unique merchant code matrix, and verify the transaction total balance amount matches perfectly.
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer px-4 pb-4 pt-3 bg-white border-top-0 d-flex gap-2">
                    <button type="button" class="btn btn-light py-2 rounded-2 border fw-semibold small text-secondary bg-white text-center" data-bs-dismiss="modal" style="font-size: 0.82rem; width: 120px; border-color: #e4e4e7 !important;">Cancel</button>
                    <button type="submit" class="btn btn-dark py-2 rounded-2 border-0 fw-semibold small text-white text-center flex-grow-1" style="font-size: 0.82rem; background: #18181b;">
                        <i class="bi bi-shield-check-fill me-1 small"></i> I Have Sent the Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .fs-8 { font-size: 0.76rem !important; }
    
    .payment-card {
        border-color: #e4e4e7 !important;
        transition: all 0.15s ease-in-out;
    }

    .payment-card:has(.custom-radio:checked) {
        border-color: #18181b !important;
        background-color: #f8fafc !important;
        box-shadow: 0 0 0 1px #18181b;
    }

    .custom-radio:checked {
        background-color: #18181b !important;
        border-color: #18181b !important;
        box-shadow: none !important;
    }
</style>