@extends('layouts.guest')
@section('title', $property->title)
@section('content')
@include('components.sweetAlert')

<div class="container px-3 px-md-4 py-4">

    <div class="mb-4">
        <h3 class="fw-bold text-dark letter-spacing-tight mb-2" style="font-size: 1rem;">{{ $property->title }}</h3>
        <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3 text-muted small">
            <div class="d-flex align-items-center gap-1">
                <i class="bi bi-geo-alt fs-7"></i>
                <span class="text-decoration-underline fw-medium fs-7">{{ $property->full_address }}</span>
            </div>
            <span class="text-neutral-300 d-none d-sm-inline">•</span>
            <span class="badge bg-light text-secondary border px-2 py-1 fs-8 fw-semibold text-uppercase">{{ $property->type }}</span>
        </div>
    </div>

    @if($property->images->isNotEmpty())
        <div class="position-relative mb-4">
            <div class="row g-2 overflow-hidden rounded-3 shadow-sm property-gallery-wrapper">
                <div class="col-12 col-md-6 h-100">
                    <img src="{{ asset($property->images[0]->image_path) }}" 
                        class="w-100 h-100 object-fit-cover hover-subtle cursor-pointer" 
                        data-bs-toggle="modal" data-bs-target="#allPhotosModal" alt="Main View">
                </div>
                
                <div class="col-md-6 h-100 d-none d-md-block">
                    <div class="row g-2 h-100">
                        @foreach($property->images->slice(1, 4) as $image)
                            <div class="col-6" style="height: 186px;">
                                <img src="{{ asset($image->image_path) }}" 
                                    class="w-100 h-100 object-fit-cover hover-subtle cursor-pointer" 
                                    data-bs-toggle="modal" data-bs-target="#allPhotosModal" alt="Gallery View">
                            </div>
                        @endforeach
                        
                        @for ($i = $property->images->count(); $i < 5; $i++)
                            <div class="col-6 bg-light d-flex align-items-center justify-content-center text-muted border border-light" style="height: 186px;">
                                <i class="bi bi-image fs-5 text-black-50"></i>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <button class="btn btn-white btn-sm position-absolute bottom-0 end-0 m-3 rounded-2 border border-light-subtle shadow-sm fw-semibold px-2 py-1 bg-white text-dark hover-subtle fs-7" 
                    data-bs-toggle="modal" data-bs-target="#allPhotosModal" 
                    style="z-index: 5;">
                <i class="bi bi-grid-1x2 me-1"></i> Show All Photos
            </button>
        </div>
    @endif

    <div class="modal fade" id="allPhotosModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-3 shadow-lg">
                <div class="modal-header border-bottom border-light-subtle p-3 bg-white">
                    <h6 class="modal-title fw-bold text-dark fs-6 text-truncate pe-2">Photo Gallery — {{ $property->title }}</h6>
                    <button type="button" class="btn-close fs-7" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 bg-light">
                    <div class="row g-2">
                        @foreach($property->images as $image)
                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="rounded-2 overflow-hidden border border-light-subtle bg-white h-100 p-1">
                                    <img src="{{ asset($image->image_path) }}" 
                                        class="w-100 object-fit-cover rounded-1" 
                                        style="height: 200px; cursor: zoom-in;" 
                                        alt="Property Photo"
                                        onclick="window.open(this.src, '_blank')">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-8 order-2 order-lg-1">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-light-subtle">
                <div>
                    <h6 class="fw-bold text-dark mb-1 fs-6">Hosted by {{ $property->user->name ?? 'Host' }}</h6>
                    <p class="text-muted mb-0 fs-7 d-flex flex-wrap align-items-center gap-1">
                        <span>Up to {{ $property->max_guests }} guests</span> · 
                        <span>{{ $property->bedrooms }} bedroom(s)</span> · 
                        <span>{{ $property->beds }} bed(s)</span> · 
                        <span>{{ $property->bathrooms }} bathroom(s)</span>
                    </p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode($property->user->name ?? 'H') }}&background=df512e&color=fff&size=42" 
                     class="rounded-circle border flex-shrink-0 ms-2" width="42" height="42" alt="Host Profile">
            </div>
            <div class="table-responsive mb-4 pb-1" style="scrollbar-width: none;">
                <ul class="nav nav-pills flex-nowrap gap-2" id="propertyTab" role="tablist">
                    <li class="nav-item flex-shrink-0" role="presentation">
                        <button class="nav-link active fw-semibold fs-7 px-3 py-2 rounded-2 text-dark bg-light border border-light-subtle" 
                                id="desc-tab" data-bs-toggle="pill" data-bs-target="#desc-content" type="button" role="tab" aria-controls="desc-content" aria-selected="true"
                                style="background-color: #df512e !important; color: #fff !important; border-color: #df512e !important;">
                            <i class="bi bi-info-circle me-1"></i> Description
                        </button>
                    </li>
                    <li class="nav-item flex-shrink-0" role="presentation">
                        <button class="nav-link fw-semibold fs-7 px-3 py-2 rounded-2 text-secondary bg-light border border-light-subtle" 
                                id="amenities-tab" data-bs-toggle="pill" data-bs-target="#amenities-content" type="button" role="tab" aria-controls="amenities-content" aria-selected="false">
                            <i class="bi bi-check2-circle me-1"></i> Amenities
                        </button>
                    </li>
                    <li class="nav-item flex-shrink-0" role="presentation">
                        <button class="nav-link fw-semibold fs-7 px-3 py-2 rounded-2 text-secondary bg-light border border-light-subtle" 
                                id="reviews-tab" data-bs-toggle="pill" data-bs-target="#reviews-content" type="button" role="tab" aria-controls="reviews-content" aria-selected="false">
                            <i class="bi bi-star me-1"></i> Reviews
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="propertyTabContent">
                
                <div class="tab-pane fade show active" id="desc-content" role="tabpanel" aria-labelledby="desc-tab">
                    <div class="mb-4 py-2">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="p-2 bg-light border rounded text-secondary flex-shrink-0"><i class="bi bi-clock-history fs-7 text-orange"></i></div>
                            <div>
                                <span class="d-block fw-bold text-dark fs-7 mb-0">Check-in & Check-out Times</span>
                                <p class="text-muted fs-7 mb-0">
                                    Check-in after: <span class="text-dark fw-medium">{{ \Carbon\Carbon::parse($property->check_in_time)->format('h:i A') }}</span> · 
                                    Check-out before: <span class="text-dark fw-medium">{{ \Carbon\Carbon::parse($property->check_out_time)->format('h:i A') }}</span>
                                </p>
                            </div>
                        </div>

                        @if($property->fixed_days)
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="p-2 bg-light border rounded text-secondary flex-shrink-0"><i class="bi bi-calendar-check fs-7 text-orange"></i></div>
                            <div>
                                <span class="d-block fw-bold text-dark fs-7 mb-0">Minimum Stay Requirement</span>
                                <p class="text-muted fs-7 mb-0">This place requires a minimum stay of <span class="text-dark fw-bold">{{ $property->fixed_days }} night(s)</span>.</p>
                            </div>
                        </div>
                        @endif

                        <div class="d-flex align-items-start gap-3">
                            <div class="p-2 bg-light border rounded text-secondary flex-shrink-0"><i class="bi bi-key-fill fs-7 text-orange"></i></div>
                            <div>
                                <span class="d-block fw-bold text-dark fs-7 mb-0">Self Check-In</span>
                                <p class="text-muted fs-7 mb-0">You can easily check yourself in using a digital keypad or lockbox setup.</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 border-light-subtle" style="opacity: 0.6;">

                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-2 text-uppercase letter-spacing-wide fs-8 text-secondary">About this place</h6>
                        <p class="text-secondary leading-normal fs-7" style="white-space: pre-line; text-align: justify; color: #4b4b4f !important;">
                            {{ $property->description }}
                        </p>
                    </div>
                </div>

                <div class="tab-pane fade" id="amenities-content" role="tabpanel" aria-labelledby="amenities-tab">
                    @if($property->amenities)
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-3 text-uppercase letter-spacing-wide fs-8 text-secondary">What this place offers</h6>
                            <div class="row g-2">
                                @php
                                    $amenityList = is_string($property->amenities) ? explode(',', $property->amenities) : $property->amenities;
                                @endphp
                                @foreach($amenityList as $amenity)
                                    <div class="col-12 col-sm-6">
                                        <div class="d-flex align-items-center gap-2 p-2 bg-light rounded-2 border border-light">
                                            <i class="bi bi-check-circle-fill text-orange fs-7 flex-shrink-0"></i>
                                            <span class="text-dark fs-7 fw-medium text-truncate">{{ trim($amenity) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="p-4 bg-light rounded-3 border border-light-subtle text-center">
                            <p class="text-muted fs-7 mb-0">No amenities listed for this property.</p>
                        </div>
                    @endif
                </div>

                <div class="tab-pane fade" id="reviews-content" role="tabpanel" aria-labelledby="reviews-tab">
                    <div class="mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="fw-bold text-dark mb-0 text-uppercase letter-spacing-wide fs-8 text-secondary">
                                <i class="bi bi-star-fill text-warning me-1"></i> 
                                Reviews & Ratings 
                                @if($property->reviews->count() > 0)
                                    <span class="text-dark">({{ number_format($property->reviews->avg('rating'), 1) }} · {{ $property->reviews->count() }} {{ Str::plural('review', $property->reviews->count()) }})</span>
                                @endif
                            </h6>
                        </div>

                        @if($property->reviews->isEmpty())
                            <div class="p-4 bg-light rounded-3 border border-light-subtle text-center">
                                <p class="text-muted fs-7 mb-0">No reviews have been written for this property yet.</p>
                            </div>
                        @else
                            <div class="row g-3">
                                @foreach($property->reviews as $review)
                                    <div class="col-12">
                                        <div class="p-3 bg-white rounded-3 border border-light-subtle shadow-sm">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="rounded-circle d-flex justify-content-center align-items-center fw-bold text-uppercase border bg-light text-primary flex-shrink-0"
                                                         style="width: 32px; height: 32px; font-size: 0.75rem;">
                                                        {{ substr($review->user->name ?? 'G', 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <span class="d-block fw-semibold text-dark fs-7 lh-sm">{{ $review->user->name ?? 'Guest User' }}</span>
                                                        <span class="text-muted fs-8">{{ $review->created_at->format('F Y') }}</span>
                                                    </div>
                                                </div>
                                                <div class="text-warning fs-8 flex-shrink-0">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= $review->rating)
                                                            <i class="bi bi-star-fill"></i>
                                                        @else
                                                            <i class="bi bi-star text-secondary opacity-50"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                            </div>
                                            <p class="text-secondary fs-7 mb-0" style="white-space: pre-line;">
                                                {{ $review->comment ?: 'No written text was provided for this review.' }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

            </div>
            
            <hr class="my-4 border-light-subtle" style="opacity: 0.6;">

            <div class="mb-4">
                <h6 class="fw-bold text-dark mb-3 text-uppercase letter-spacing-wide fs-8 text-secondary">Host Contact & Information</h6>
                <div class="card border-0 rounded-3 bg-white p-3 shadow-sm">
                    <div class="row align-items-center g-3">
                        <div class="col-12">
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2 text-secondary fs-7 text-break">
                                    <i class="bi bi-envelope text-orange style-width-15 text-center flex-shrink-0"></i>
                                    <span>{{ $property->user->email }}</span>
                                </div>
                                @if(!empty($property->user->hostProfile->phone))
                                    <div class="d-flex align-items-center gap-2 text-secondary fs-7">
                                        <i class="bi bi-telephone text-orange style-width-15 text-center flex-shrink-0"></i>
                                        <span>{{ $property->user->hostProfile->phone }}</span>
                                    </div>
                                @endif
                                @if(!empty($property->user->hostProfile->nationality))
                                    <div class="d-flex align-items-center gap-2 text-secondary fs-7">
                                        <i class="bi bi-globe text-orange style-width-15 text-center flex-shrink-0"></i>
                                        <span>{{ $property->user->hostProfile->nationality }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 order-1 order-lg-2">
            <div class="card border border-light-subtle rounded-3 shadow-sm p-3 mb-3">
                <div class="d-flex justify-content-between align-items-baseline mb-3">
                    <div>
                        <span class="fs-5 fw-bold text-dark letter-spacing-tight">₱{{ number_format($property->price_per_night) }}</span>
                        <span class="text-muted fs-7"> / night</span>
                    </div>
                </div>

                <div class="border border-light-subtle rounded-2 bg-light mb-3 overflow-hidden">
                    <div class="p-2 border-bottom border-light-subtle bg-white">
                        <label class="d-block text-muted text-uppercase fw-bold letter-spacing-wide fs-8 mb-0">Guest Limit</label>
                        <span class="fs-7 fw-medium text-dark">Up to {{ $property->max_guests }} people maximum</span>
                    </div>
                    
                    <div class="p-2 border-bottom border-light-subtle bg-white">
                        <label class="d-block text-muted text-uppercase fw-bold letter-spacing-wide fs-8 mb-0">Space Layout</label>
                        <div class="d-flex gap-1 text-dark fs-7 fw-medium">
                            <span>{{ $property->bedrooms }} BedR</span> •
                            <span>{{ $property->beds }} Bed</span> •
                            <span>{{ $property->bathrooms }} Bath</span>
                        </div>
                    </div>
                    
                    <div class="p-2 bg-white">
                        <label class="d-block text-muted text-uppercase fw-bold letter-spacing-wide fs-8 mb-0">Minimum Stay</label>
                        <span class="fs-7 fw-medium text-dark">{{ $property->fixed_days ?? 1 }} night(s) required</span>
                    </div>
                </div>

                @if($existingReservation)
                    <button class="btn btn-light w-100 py-2 rounded-2 fw-semibold mb-2 border border-light-subtle text-muted fs-7" disabled>
                        <i class="bi bi-shield-shaded me-1"></i>Booking Pending
                    </button>
                    <p class="text-center text-muted fs-8 mb-3">Your request has been sent and is waiting for the host's approval.</p>
                @else
                    <button class="btn btn-orange w-100 py-2 rounded-2 fw-semibold fs-7 mb-2 shadow-sm border-0"
                            data-bs-toggle="modal"
                            data-bs-target="#reserveModal"
                            style="background-color: #18181b; color: #fff;">
                        Request to Book
                    </button>
                    <p class="text-center text-muted fs-8 mb-3">You won't be charged right away.</p>
                @endif

                <div class="pricing-details bg-light p-2 rounded-2 border border-light-subtle">
                    <div class="d-flex justify-content-between mb-1 fs-7">
                        <span class="text-muted">Stay price (₱{{ number_format($property->price_per_night) }} × <span class="selected-nights-count fw-bold">1</span>)</span>
                        <span id="sidebar-subtotal" class="fw-medium text-dark">₱{{ number_format($property->price_per_night) }}</span>
                    </div>
                    @if($property->cleaning_fee > 0)
                        <div class="d-flex justify-content-between mb-1 fs-7">
                            <span class="text-muted">Cleaning fee</span>
                            <span class="fw-medium text-dark">₱{{ number_format($property->cleaning_fee) }}</span>
                        </div>
                    @endif
                    @if($property->service_fee > 0)
                        <div class="d-flex justify-content-between mb-1 fs-7">
                            <span class="text-muted">Service fee</span>
                            <span class="fw-medium text-dark">₱{{ number_format($property->service_fee) }}</span>
                        </div>
                    @endif
                    <hr class="my-2 border-light-subtle">
                    <div class="d-flex justify-content-between fw-bold text-dark fs-6">
                        <span>Total</span>
                        <span id="sidebar-total">₱{{ number_format($property->price_per_night + ($property->cleaning_fee ?? 0) + ($property->service_fee ?? 0)) }}</span>
                    </div>
                </div>
            </div>

            <div class="card border border-light-subtle rounded-3 shadow-sm p-3 bg-white">
                <label class="d-block text-muted text-uppercase fw-bold letter-spacing-wide fs-8 mb-2">Property Availability Calendar</label>
                <div id="inline-availability-calendar" class="d-flex justify-content-center"></div>
                <div class="d-flex align-items-center gap-2 mt-2 px-1 text-center">
                    <span class="text-muted fs-8">Highlighted date represents already booked dates</span>
                </div>
            </div>
            
        </div>
    </div>
</div>

@include('guest.pages.landing.reserve')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const confirmedBookings = @json($bookedDates ?? []);

        const disableRanges = confirmedBookings.map(booking => {
            return {
                from: booking.start,
                to: booking.end
            };
        });

        flatpickr("#inline-availability-calendar", {
            inline: true,
            minDate: "today",
            dateFormat: "Y-m-d",
            disable: disableRanges,
            locale: {
                firstDayOfWeek: 1
            }
        });

        const tabButtons = document.querySelectorAll('#propertyTab .nav-link');
        tabButtons.forEach(button => {
            button.addEventListener('shown.bs.tab', function (event) {
                tabButtons.forEach(btn => {
                    btn.style.backgroundColor = '';
                    btn.style.color = '';
                    btn.style.borderColor = '';
                });
                event.target.style.backgroundColor = '#df512e';
                event.target.style.color = '#fff';
                event.target.style.borderColor = '#df512e';
            });
        });
    });
</script>
@endsection