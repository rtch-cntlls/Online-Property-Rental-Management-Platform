<div class="modal fade" id="reserveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content rounded-3 border-0 shadow-lg">
            <div class="modal-header border-bottom p-3 bg-white">
                <div>
                    <h6 class="modal-title fw-bold text-dark fs-6">Request to Book</h6>
                    <p class="text-muted small mb-0 fs-8">Review your dates and total cost before sending.</p>
                </div>
                <button type="button" class="btn-close fs-7" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('reserve.store', $property->id) }}" method="POST">
                @csrf
                <input type="hidden" name="guests" value="{{ $property->max_guests }}">

                <div class="modal-body p-3">

                    <div class="mb-3">
                        <label class="d-block text-muted text-uppercase fw-bold letter-spacing-wide fs-8 mb-1.5">Choose Dates</label>
                        <div class="input-group border rounded-2 overflow-hidden bg-light" style="border-color: #e4e4e7 !important;">
                            <span class="input-group-text bg-white border-0 text-muted fs-7 pr-1"><i class="bi bi-calendar3"></i></span>
                            <input type="text" name="booking_range" id="booking_range" 
                                   class="form-control border-0 bg-white fs-7 text-dark fw-medium" 
                                   placeholder="Select Check-in → Check-out" required style="box-shadow: none;">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="p-2 border rounded-2 bg-light text-start" style="border-color: #f0f0f2 !important;">
                                <label class="d-block text-muted text-uppercase fw-bold letter-spacing-wide fs-8 mb-0.5">Guests</label>
                                <div class="d-flex align-items-center gap-1.5">
                                    <span class="fw-semibold text-dark fs-7">{{ $property->max_guests }} Guests</span>
                                    <span class="badge bg-white text-secondary border px-1.5 py-0.5 fs-8 fw-medium">Limit</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 border rounded-2 bg-light text-start" style="border-color: #f0f0f2 !important;">
                                <label class="d-block text-muted text-uppercase fw-bold letter-spacing-wide fs-8 mb-0.5">Total Length</label>
                                <span class="fw-bold text-dark fs-7"><span id="display-nights">0</span> night(s)</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="d-block text-muted text-uppercase fw-bold letter-spacing-wide fs-8 mb-1.5">Note to Host (Optional)</label>
                        <textarea name="message" class="form-control border fs-7 text-dark rounded-2" rows="3" 
                                  placeholder="Say hello or share any quick details about your trip..." style="border-color: #dcdce0 !important; box-shadow: none;"></textarea>
                    </div>

                    <div class="border rounded-2 p-2.5 bg-light" style="border-color: #f0f0f2 !important;">
                        <div class="d-flex justify-content-between mb-1.5 fs-7">
                            <span class="text-muted">Stay price (<span id="calc-nights" class="fw-medium">0</span> nights)</span>
                            <span id="subtotal-display" class="fw-medium text-dark">₱0.00</span>
                        </div>
                        
                        @if($property->cleaning_fee > 0)
                            <div class="d-flex justify-content-between mb-1.5 fs-7">
                                <span class="text-muted">Cleaning fee</span>
                                <span class="fw-medium text-dark">₱{{ number_format($property->cleaning_fee) }}</span>
                            </div>
                        @endif
                        
                        @if($property->service_fee > 0)
                            <div class="d-flex justify-content-between mb-1.5 fs-7">
                                <span class="text-muted">Service fee</span>
                                <span class="fw-medium text-dark">₱{{ number_format($property->service_fee) }}</span>
                            </div>
                        @endif
                        
                        <hr class="my-2" style="border-color: #e2e2e6 !important;">
                        
                        <div class="d-flex justify-content-between fw-bold text-dark fs-6">
                            <span>Total</span>
                            <span id="total-display">
                                ₱{{ number_format(($property->cleaning_fee ?? 0) + ($property->service_fee ?? 0)) }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-top-0 p-3 pt-0">
                    <button type="submit" class="btn btn-dark w-100 py-2.5 rounded-2 fw-semibold fs-7 border-0 shadow-sm"
                            style="background-color: #18181b;">
                        Send Booking Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pricePerNight = {{ $property->price_per_night }};
        const fixedFees = {{ ($property->cleaning_fee ?? 0) + ($property->service_fee ?? 0) }};
        const requiredNights = {{ $property->fixed_days ?? 1 }}; 
        
        const fp = flatpickr("#booking_range", {
            mode: "range",
            minDate: "today",
            dateFormat: "Y-m-d",
            disable: @json($bookedDates ?? []), 
            onChange: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 1) {
                    const checkIn = selectedDates[0];
                    const checkOut = new Date(checkIn);
  
                    checkOut.setDate(checkIn.getDate() + requiredNights);
                    instance.setDate([checkIn, checkOut]);

                    const subtotal = pricePerNight * requiredNights;
                    const total = subtotal + fixedFees;

                    document.getElementById('display-nights').textContent = requiredNights;
                    document.getElementById('calc-nights').textContent = requiredNights;
                    document.getElementById('subtotal-display').textContent = '₱' + subtotal.toLocaleString();
                    document.getElementById('total-display').textContent = '₱' + total.toLocaleString();
                }
            }
        });
    });
</script>