@extends('layouts.guest')
@section('title', 'My Reservations')

@section('content')
<div class="container py-3 min-vh-100">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-2 py-2 px-3 mb-3 fs-8 text-success bg-success-subtle d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-2 py-2 px-3 mb-3 fs-8 text-danger bg-danger-subtle d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-3 border-bottom pb-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark fs-6" style="letter-spacing: -0.3px;">My Trips</h6>
            <p class="text-muted mb-0 small">Keep track of your upcoming stays, pending requests, and past travel memories.</p>
        </div>
        <div>
            <span class="badge bg-light text-dark border px-2 py-1 fw-semibold rounded-2 fs-8">
                <i class="bi bi-calendar-event me-1 text-secondary"></i> {{ count($reservations) }} {{ Str::plural('Booking', count($reservations)) }}
            </span>
        </div>
    </div>

    <div class="row g-2">
        @forelse($reservations as $res)
            @continue(!$res->property)
            <div class="col-md-6 col-lg-4">
                <div class="card border rounded-2 overflow-hidden h-100 bg-white" style="border-color: #f0f0f2 !important;">
                    <div class="position-relative overflow-hidden" style="height: 170px;">
                        <img src="{{ asset($res->property->images[0]->image_path ?? 'images/no-image.png') }}"
                             class="w-100 h-100 object-fit-cover"
                             alt="{{ $res->property->title }}">
                        
                        <div class="position-absolute top-0 end-0 m-2">
                            @php
                                if (!empty($res->paid_at)) {
                                    $currentStyle = 'bg-success text-white';
                                    $currentText = 'Confirmed Stay';
                                } elseif ($res->status === 'rejected' || $res->status === 'cancelled') {
                                    $currentStyle = 'bg-danger text-white';
                                    $currentText = 'Cancelled';
                                } elseif ($res->status === 'confirmed') {
                                    $currentStyle = 'bg-warning text-dark border-warning-subtle';
                                    $currentText = 'Payment Required';
                                } else {
                                    $currentStyle = 'bg-dark text-white';
                                    $currentText = 'Waiting for Host';
                                }
                            @endphp
                            <span class="badge {{ $currentStyle }} px-2 py-1 rounded-2 fw-bold border shadow-sm fs-8" style="letter-spacing: 0.1px; font-size: 0.68rem !important;">
                                {{ $currentText }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-3 d-flex flex-column">
                        <div class="mb-2">
                            <h6 class="fw-bold text-dark text-truncate mb-0 fs-7" title="{{ $res->property->title }}">
                                {{ $res->property->title }}
                            </h6>
                            <p class="text-muted d-flex align-items-center gap-1 mb-0 text-truncate fs-8">
                                <i class="bi bi-geo-alt text-secondary"></i> {{ $res->property->full_address }}
                            </p>
                        </div>

                        <div class="rounded-2 bg-light border p-2 mb-3 mt-auto" style="border-color: #f0f0f2 !important; font-size: 14px;">
                            <div class="d-flex justify-content-between align-items-center mb-1 fs-8">
                                <span class="text-muted"><i class="bi bi-calendar2-range me-1"></i> Check-In</span>
                                <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($res->check_in)->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1 fs-8">
                                <span class="text-muted"><i class="bi bi-calendar2-range-fill me-1"></i> Check-Out</span>
                                <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($res->check_out)->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1 fs-8">
                                <span class="text-muted"><i class="bi bi-people me-1"></i> Guests</span>
                                <span class="fw-semibold text-dark">{{ $res->guests }} {{ Str::plural('Guest', $res->guests) }}</span>
                            </div>
                            
                            @if(!empty($res->paid_at))
                                <div class="d-flex justify-content-between align-items-center mb-1 fs-8 pt-1 border-top border-light">
                                    <span class="text-muted"><i class="bi bi-shield-check me-1"></i> Ref Code</span>
                                    <span class="fw-mono text-dark small text-uppercase">{{ $res->transaction_reference }}</span>
                                </div>
                            @endif

                            @if(isset($res->check_in) && isset($res->check_out))
                                <div class="d-flex justify-content-between align-items-center mb-1 pt-1 border-top fs-8" style="border-color: #e2e2e6 !important;">
                                    <span class="text-muted"><i class="bi bi-clock-history me-1"></i> Trip Timeline</span>
                                    <span class="fw-medium text-secondary">
                                        @if(now()->between($res->check_in, $res->check_out))
                                            <span class="text-success fw-bold">Happening now</span>
                                        @elseif(now()->lt($res->check_in))
                                            <span>Starts in {{ now()->startOfDay()->diffInDays($res->check_in) }} days</span>
                                        @else
                                            <span class="text-muted text-decoration-line-through">Completed</span>
                                        @endif
                                    </span>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between align-items-center border-top pt-1" style="border-color: #e2e2e6 !important;">
                                <span class="fw-bold text-dark fs-8">{{ !empty($res->paid_at) ? 'Paid Amount' : 'Total Cost' }}</span>
                                <span class="fw-bold text-dark fs-7">₱{{ number_format($res->total_price, 2) }}</span>
                            </div>
                        </div>

                        <div>
                            @if(!empty($res->paid_at))
                                @if(now()->gt(\Carbon\Carbon::parse($res->check_out)))
                                    <button type="button" class="btn btn-outline-dark w-100 rounded-2 fw-semibold py-1 fs-8 shadow-sm d-flex align-items-center justify-content-center gap-1"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#reviewModal{{ $res->id }}">
                                        <i class="bi bi-star-fill text-warning"></i> Leave a Review
                                    </button>
                                @else
                                    <button class="btn btn-white text-success w-100 rounded-2 py-1 border d-flex align-items-center justify-content-center gap-1 bg-light fs-8" disabled style="border-color: #bbf7d0 !important;">
                                        <i class="bi bi-patch-check-fill"></i>
                                        <span class="fw-semibold">Booking Fully Secured</span>
                                    </button>
                                @endif
                            @elseif($res->status === 'rejected' || $res->status === 'cancelled')
                                <button class="btn btn-white text-danger w-100 rounded-2 py-1 border d-flex align-items-center justify-content-center gap-1 bg-light fs-8" disabled style="border-color: #fecaca !important;">
                                    <i class="bi bi-x-circle"></i>
                                    <span class="fw-semibold">This booking was cancelled</span>
                                </button>
                            @elseif($res->status === 'confirmed')
                                <button type="button" class="btn btn-dark w-100 rounded-2 fw-semibold py-1 fs-8 border-0 shadow-sm" 
                                        style="background-color: #18181b;" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#paymentModal{{ $res->id }}">
                                    <i class="bi bi-credit-card me-1"></i> Pay Now
                                </button>
                            @else
                                <button class="btn btn-white text-muted w-100 rounded-2 py-1 d-flex align-items-center justify-content-center gap-1 border bg-light fs-8" disabled style="border-color: #e4e4e7 !important;">
                                    <span class="spinner-grow spinner-grow-sm text-secondary" style="width: 0.7rem; height: 0.7rem;" role="status"></span>
                                    <span class="fw-medium text-secondary">Host is reviewing your request</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if(empty($res->paid_at) && $res->status === 'confirmed')
                @include('guest.pages.reservations.payment')
            @endif

            @if(!empty($res->paid_at) && now()->gt(\Carbon\Carbon::parse($res->check_out)))
                <div class="modal fade" id="reviewModal{{ $res->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg rounded-3">
                            <form action="{{ route('guest.reservations.review', $res->id) }}" method="POST">
                                @csrf
                                <div class="modal-header border-bottom py-3">
                                    <h6 class="modal-title fw-bold text-dark">Rate Your Stay</h6>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <p class="text-muted small mb-3">How was your experience at <strong>{{ $res->property->title }}</strong>?</p>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small text-dark">Rating (1 to 5 Stars)</label>
                                        <select name="rating" class="form-select form-select-sm shadow-none" required>
                                            <option value="5">⭐⭐⭐⭐⭐ (5 - Exceptional)</option>
                                            <option value="4">⭐⭐⭐⭐ (4 - Great)</option>
                                            <option value="3">⭐⭐⭐ (3 - Average)</option>
                                            <option value="2">⭐⭐ (2 - Below Expectations)</option>
                                            <option value="1">⭐ (1 - Poor)</option>
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label fw-semibold small text-dark">Your Review Comments</label>
                                        <textarea name="comment" rows="4" class="form-control form-control-sm shadow-none" placeholder="Share details of your stay..." required maxlength="500"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-top py-2 bg-light">
                                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-sm btn-dark px-3 fw-semibold">Submit Review</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

        @empty
            <div class="col-12 mb-5">
                <div class="text-center py-4 bg-white rounded-2 border border-dashed mx-auto mt-3 p-3">
                    <div class="mb-2 d-inline-flex align-items-center justify-content-center rounded-circle border bg-light" 
                         style="width: 52px; height: 52px; color: #71717a;">
                        <i class="bi bi-luggage-fill fs-4"></i>
                    </div>
                    <h6 class="text-dark mb-3" style="letter-spacing: -0.2px;">No trips booked yet</h6>
                    <div>
                        <a href="{{ url('/') }}" class="btn btn-dark fw-semibold px-3 py-1 rounded-2 fs-8 border-0 shadow-sm" style="background: #18181b;">
                            Find a Place to Stay
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .style-option:hover { background-color: #fafafa !important; border-color: #cbd5e1 !important; }
    .fw-mono { font-family: monospace, SFMono-Regular, Menlo, Monaco, Consolas; }
</style>
@endsection