@php
    $nightlyRate = (float) ($property->price_per_night ?? 0);
    $cleaningFee = (float) ($property->cleaning_fee ?? 0);
    $serviceFee = (float) ($property->service_fee ?? 0);
    $fixedFees = $cleaningFee + $serviceFee;
    $minNights = max(1, (int) ($property->fixed_days ?? 1));
    $maxGuests = max(1, (int) ($property->max_guests ?? 1));
@endphp

<div class="modal fade"
     id="reserveModal"
     tabindex="-1"
     aria-labelledby="reserveModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered guest-reserve-dialog">
        <div class="modal-content guest-reserve-content rounded-3 border border-light shadow overflow-hidden bg-white">
            <div class="modal-header guest-reserve-header border-bottom border-light px-4 py-3">
                <div>
                    <h6 class="modal-title fw-bold mb-1" id="reserveModalLabel">
                        Request to Book
                    </h6>
                    <p class="guest-reserve-sub mb-0">
                        Select your stay dates and review the estimated total before sending.
                    </p>
                </div>
                <button type="button"
                        class="btn-close shadow-none"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form action="{{ route('reserve.store', $property->id) }}"
                  method="POST"
                  id="reserveBookingForm"
                  data-nightly-rate="{{ $nightlyRate }}"
                  data-fixed-fees="{{ $fixedFees }}"
                  data-min-nights="{{ $minNights }}"
                  data-booked-dates='@json($bookedDates ?? [])'>
                @csrf
                <input type="hidden" name="guests" value="{{ $maxGuests }}">

                <div class="modal-body p-4 guest-reserve-body">
                    <!-- Date Range Picker -->
                    <div class="mb-3">
                        <label for="booking_range" class="form-label guest-reserve-eyebrow text-uppercase fw-bold d-block mb-2">
                            Stay Dates
                        </label>
                        <div class="input-group">
                            <span class="input-group-text guest-reserve-addon rounded-start-3">
                                <i class="bi bi-calendar3"></i>
                            </span>
                            <input type="text"
                                   name="booking_range"
                                   id="booking_range"
                                   class="form-control guest-reserve-input rounded-end-3"
                                   placeholder="Select check-in to check-out"
                                   autocomplete="off"
                                   required>
                        </div>
                        <span class="guest-reserve-hint d-block mt-1">
                            Minimum stay: {{ $minNights }} {{ \Illuminate\Support\Str::plural('night', $minNights) }}.
                        </span>
                    </div>

                    <!-- Capacity & Duration Strip -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="guest-reserve-meta-box rounded-3 border border-light p-3 h-100">
                                <span class="guest-reserve-meta-label text-uppercase fw-bold d-block mb-1">
                                    Guests
                                </span>
                                <div class="d-flex align-items-center justify-content-between gap-1">
                                    <span class="guest-reserve-meta-val fw-bold">
                                        {{ $maxGuests }} {{ \Illuminate\Support\Str::plural('guest', $maxGuests) }}
                                    </span>
                                    <span class="guest-reserve-limit-tag rounded-2 fw-semibold">Max</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="guest-reserve-meta-box rounded-3 border border-light p-3 h-100">
                                <span class="guest-reserve-meta-label text-uppercase fw-bold d-block mb-1">
                                    Duration
                                </span>
                                <span class="guest-reserve-meta-val fw-bold ">
                                    <span id="display-nights">0</span> nights
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Optional Host Note -->
                    <div class="mb-3">
                        <label for="reserveHostNote" class="form-label guest-reserve-eyebrow text-uppercase fw-bold d-block mb-2">
                            Note to Host <span class="guest-reserve-optional text-lowercase fw-normal">(optional)</span>
                        </label>
                        <textarea name="message"
                                  id="reserveHostNote"
                                  rows="3"
                                  class="form-control guest-reserve-input guest-reserve-textarea rounded-3"
                                  placeholder="Share arrival details or questions for your host...">{{ old('message') }}</textarea>
                    </div>

                    <!-- Cost Summary -->
                    <div class="guest-reserve-summary rounded-3 border border-light p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2 guest-reserve-line">
                            <span>
                                Stay rate (<span id="calc-nights" class="fw-semibold ">0</span> nights &times; &#8369;{{ number_format($nightlyRate, 0) }})
                            </span>
                            <span id="subtotal-display" class="fw-semibold ">&#8369;0.00</span>
                        </div>

                        @if($cleaningFee > 0)
                            <div class="d-flex justify-content-between align-items-center mb-2 guest-reserve-line">
                                <span>Cleaning fee</span>
                                <span class="fw-semibold ">&#8369;{{ number_format($cleaningFee, 2) }}</span>
                            </div>
                        @endif

                        @if($serviceFee > 0)
                            <div class="d-flex justify-content-between align-items-center mb-2 guest-reserve-line">
                                <span>Service fee</span>
                                <span class="fw-semibold ">&#8369;{{ number_format($serviceFee, 2) }}</span>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light guest-reserve-total">
                            <span class="fw-bold">Estimated Total</span>
                            <span id="total-display" class="fw-bold ">
                                &#8369;{{ number_format($fixedFees, 2) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer guest-reserve-footer border-top border-light px-4 py-3">
                    <button type="submit"
                            class="btn btn-sm guest-reserve-submit-btn w-100 rounded-3 py-2 fw-semibold shadow-sm">
                        Send Booking Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>