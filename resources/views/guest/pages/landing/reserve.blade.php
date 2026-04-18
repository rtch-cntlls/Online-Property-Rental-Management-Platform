<div class="modal fade" id="reserveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Request to Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('reserve.store', $property->id) }}" method="POST">
                @csrf
                
                <input type="hidden" name="guests" value="{{ $property->max_guests }}">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="small fw-bold text-uppercase text-secondary" style="font-size: 10px;">Select Dates</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-calendar3"></i></span>
                            <input type="text" name="booking_range" id="booking_range" 
                                   class="form-control border-0 bg-light rounded-end-3" 
                                   placeholder="Check-in → Check-out" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold text-uppercase text-secondary" style="font-size: 10px;">Guests</label>
                        <div class="d-flex align-items-center gap-2">
                             <h6 class="fw-bold mb-0">{{ $property->max_guests }} guests</h6>
                             <span class="badge bg-light text-dark border">Fixed</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p class="mb-1 text-muted small">Stay Duration</p>
                        <h6 class="fw-bold">
                            <span id="display-nights">0</span> night(s)
                        </h6>
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold text-uppercase text-secondary" style="font-size: 10px;">Message to Host (Optional)</label>
                        <textarea name="message" class="form-control border-0 bg-light rounded-3" rows="3" placeholder="Hi! We're visiting..."></textarea>
                    </div>

                    <div class="border rounded-3 p-3 bg-light">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Stay Price (<span id="calc-nights">0</span> nights)</span>
                            <span id="subtotal-display">₱0.00</span>
                        </div>
                        @if($property->cleaning_fee > 0)
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Cleaning fee</span>
                                <span>₱{{ number_format($property->cleaning_fee) }}</span>
                            </div>
                        @endif
                        @if($property->service_fee > 0)
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Service fee</span>
                                <span>₱{{ number_format($property->service_fee) }}</span>
                            </div>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total</span>
                            <span class="text-primary" id="total-display">
                                ₱{{ number_format(($property->cleaning_fee ?? 0) + ($property->service_fee ?? 0)) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3"
                        style="background: linear-gradient(to right, #ff385c, #e61e4d); border: none;">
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