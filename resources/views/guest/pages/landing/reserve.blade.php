<div class="modal fade" id="reserveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Reserve {{ $property->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('reserve.store', $property->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <p class="mb-1 text-muted small">Stay Duration</p>
                        <h6 class="fw-bold">
                            {{ $property->fixed_days ?? 1 }} night(s)
                        </h6>
                    </div>
                    <div class="border rounded-3 p-3 bg-light">
                        <div class="d-flex justify-content-between">
                            <span>Stay Price</span>
                            <span>₱{{ number_format($property->price_per_night) }}</span>
                        </div>
                        @if($property->cleaning_fee > 0)
                            <div class="d-flex justify-content-between">
                                <span>Cleaning fee</span>
                                <span>₱{{ number_format($property->cleaning_fee) }}</span>
                            </div>
                        @endif
                        @if($property->service_fee > 0)
                            <div class="d-flex justify-content-between">
                                <span>Service fee</span>
                                <span>₱{{ number_format($property->service_fee) }}</span>
                            </div>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total</span>
                            <span>
                                ₱{{ number_format(
                                    $property->price_per_night 
                                    + ($property->cleaning_fee ?? 0) 
                                    + ($property->service_fee ?? 0)
                                ) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"
                        style="background: linear-gradient(to right, #ff385c, #e61e4d); border: none;">
                        Confirm Reservation
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
