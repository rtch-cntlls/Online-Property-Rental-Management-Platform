@extends('layouts.guest')
@section('title', 'My Trips & Bookings')

@section('content')
<div class="min-vh-100 py-4 mt-3">
    <div class="container" style="max-width: 1140px;">
        
        @if(session('success'))
            <div class="alert alert-success border border-success-subtle shadow-sm rounded-3 py-2 px-3 mb-4 fs-7 text-success bg-success-subtle d-flex align-items-center gap-2" role="alert">
                <i class="fas fa-check-circle flex-shrink-0"></i> 
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border border-danger-subtle shadow-sm rounded-3 py-2 px-3 mb-4 fs-7 text-danger bg-danger-subtle d-flex align-items-center gap-2" role="alert">
                <i class="fas fa-exclamation-circle flex-shrink-0"></i> 
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-white p-4 rounded border border-light-subtle shadow-sm mb-4 gap-3">
            <div>
                <h1 class="h4 fw-bold text-dark mb-1">My Trips & Reservations</h1>
                <p class="text-muted small mb-0">Manage upcoming stays, process secure payments, and review past travel experiences.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-secondary border border-light-subtle px-3 py-2 fw-semibold rounded-3 fs-7">
                    <i class="fas fa-suitcase me-2 text-dark"></i> {{ count($reservations) }} Total {{ Str::plural('Booking', count($reservations)) }}
                </span>
            </div>
        </div>

        <div class="row g-4">
            @forelse($reservations as $res)
                @continue(!$res->property)
                <div class="col-md-6 col-lg-4">
                    <div class="card bg-white border border-light-subtle shadow-sm rounded overflow-hidden h-100 d-flex flex-column transition-hover">
                        
                        <div class="position-relative overflow-hidden" style="height: 180px;">
                            <img src="{{ asset($res->property->images[0]->image_path ?? 'images/no-image.png') }}"
                                 class="w-100 h-100 object-fit-cover"
                                 alt="{{ $res->property->title }}">
                            
                            <div class="position-absolute top-0 end-0 m-3">
                                @php
                                    if (!empty($res->paid_at)) {
                                        $badgeClass = 'bg-success text-white border-success';
                                        $badgeText = 'Confirmed Stay';
                                    } elseif ($res->status === 'rejected' || $res->status === 'cancelled') {
                                        $badgeClass = 'bg-danger text-white border-danger';
                                        $badgeText = 'Cancelled';
                                    } elseif ($res->status === 'confirmed') {
                                        $badgeClass = 'bg-warning text-dark border-warning';
                                        $badgeText = 'Payment Required';
                                    } else {
                                        $badgeClass = 'bg-dark text-white border-dark';
                                        $badgeText = 'Awaiting Host Approval';
                                    }
                                @endphp
                                <span class="badge {{ $badgeClass }} px-2.5 py-1 rounded-2 fw-bold shadow-sm fs-8 text-uppercase tracking-wider">
                                    {{ $badgeText }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body p-4 d-flex flex-column flex-grow-1">
                            
                            <div class="mb-3">
                                <h5 class="fw-bold text-dark text-truncate mb-1 fs-6" title="{{ $res->property->title }}">
                                    {{ $res->property->title }}
                                </h5>
                                <p class="text-muted d-flex align-items-center gap-1 mb-0 text-truncate fs-8">
                                    <i class="fas fa-map-marker-alt text-secondary"></i> {{ $res->property->full_address }}
                                </p>
                            </div>

                            <div class="rounded-3 bg-light border border-light-subtle p-3 mb-4 mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2 fs-8">
                                    <span class="text-muted fw-medium"><i class="fas fa-sign-in-alt me-1 text-secondary"></i> Check-In</span>
                                    <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($res->check_in)->format('M d, Y') }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2 fs-8">
                                    <span class="text-muted fw-medium"><i class="fas fa-sign-out-alt me-1 text-secondary"></i> Check-Out</span>
                                    <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($res->check_out)->format('M d, Y') }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2 fs-8">
                                    <span class="text-muted fw-medium"><i class="fas fa-user-friends me-1 text-secondary"></i> Guests</span>
                                    <span class="fw-semibold text-dark">{{ $res->guests }} {{ Str::plural('Guest', $res->guests) }}</span>
                                </div>
                                
                                @if(!empty($res->paid_at))
                                    <div class="d-flex justify-content-between align-items-center mb-2 fs-8 pt-2 border-top border-light-subtle">
                                        <span class="text-muted fw-medium"><i class="fas fa-receipt me-1 text-secondary"></i> Ref Code</span>
                                        <span class="font-monospace text-dark fw-bold text-uppercase fs-8">{{ $res->transaction_reference }}</span>
                                    </div>
                                @endif

                                @if(isset($res->check_in) && isset($res->check_out))
                                    <div class="d-flex justify-content-between align-items-center mb-2 pt-2 border-top border-light-subtle fs-8">
                                        <span class="text-muted fw-medium"><i class="fas fa-stopwatch me-1 text-secondary"></i> Timeline</span>
                                        <span class="fw-semibold">
                                            @if(now()->between($res->check_in, $res->check_out))
                                                <span class="text-success">Happening Now</span>
                                            @elseif(now()->lt($res->check_in))
                                                <span class="text-primary">Starts in {{ now()->startOfDay()->diffInDays($res->check_in) }} days</span>
                                            @else
                                                <span class="text-muted">Completed Stay</span>
                                            @endif
                                        </span>
                                    </div>
                                @endif

                                <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light-subtle mt-2">
                                    <span class="fw-bold text-dark fs-8 text-uppercase">{{ !empty($res->paid_at) ? 'Paid Amount' : 'Total Cost' }}</span>
                                    <span class="fw-bold text-dark fs-6">₱{{ number_format($res->total_price, 2) }}</span>
                                </div>
                            </div>

                            <div>
                                @if(!empty($res->paid_at))
                                    @if(now()->gt(\Carbon\Carbon::parse($res->check_out)))
                                        <button type="button" class="btn btn-outline-dark w-100 rounded-3 fw-semibold py-2 fs-7 shadow-sm d-flex align-items-center justify-content-center gap-2"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#reviewModal{{ $res->id }}">
                                            <i class="fas fa-star text-warning"></i> Leave a Review
                                        </button>
                                    @else
                                        <button class="btn btn-light text-success w-100 rounded-3 py-2 border border-success-subtle d-flex align-items-center justify-content-center gap-2 bg-white fs-7 fw-semibold" disabled>
                                            <i class="fas fa-shield-check"></i>
                                            <span>Booking Secured</span>
                                        </button>
                                    @endif
                                @elseif($res->status === 'rejected' || $res->status === 'cancelled')
                                    <button class="btn btn-light text-danger w-100 rounded-3 py-2 border border-danger-subtle d-flex align-items-center justify-content-center gap-2 bg-white fs-7 fw-semibold" disabled>
                                        <i class="fas fa-ban"></i>
                                        <span>Trip Cancelled</span>
                                    </button>
                                @elseif($res->status === 'confirmed')
                                    <button type="button" class="btn btn-dark w-100 rounded-3 fw-semibold py-2 fs-7 shadow-sm d-flex align-items-center justify-content-center gap-2" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#paymentModal{{ $res->id }}">
                                        <i class="fas fa-credit-card"></i> Complete Payment
                                    </button>
                                @else
                                    <button class="btn btn-light text-secondary w-100 rounded-3 py-2 d-flex align-items-center justify-content-center gap-2 border border-light-subtle fs-7 fw-medium" disabled>
                                        <span class="spinner-border spinner-border-sm text-secondary" style="width: 0.8rem; height: 0.8rem;" role="status"></span>
                                        <span>Waiting for Host Review</span>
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
                        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
                            <div class="modal-content border-0 shadow-lg rounded-4">
                                <form action="{{ route('guest.reservations.review', $res->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="fw-bold mb-1 text-dark">Rate Your Stay</h5>
                                            <p class="text-muted fs-8 mb-0">Share your experience at <strong>{{ $res->property->title }}</strong></p>
                                        </div>
                                        <button type="button" class="btn-close shadow-none m-0 p-2" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-uppercase text-muted fs-8 mb-1">Overall Rating</label>
                                            <select name="rating" class="form-select bg-light border rounded-3 py-2 shadow-none text-dark fw-medium fs-7" required>
                                                <option value="5">⭐⭐⭐⭐⭐ (5 - Exceptional)</option>
                                                <option value="4">⭐⭐⭐⭐ (4 - Great)</option>
                                                <option value="3">⭐⭐⭐ (3 - Average)</option>
                                                <option value="2">⭐⭐ (2 - Below Expectations)</option>
                                                <option value="1">⭐ (1 - Poor)</option>
                                            </select>
                                        </div>

                                        <div class="mb-1">
                                            <label class="form-label fw-bold text-uppercase text-muted fs-8 mb-1">Review Comments</label>
                                            <textarea name="comment" rows="4" class="form-control bg-light border rounded-3 py-2 shadow-none text-dark fs-7" placeholder="Highlight what you loved about this stay..." required maxlength="500"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-4 pt-0 d-flex gap-2">
                                        <button type="button" class="btn btn-light text-secondary fw-semibold py-2 flex-grow-1 border rounded-3 fs-7" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-dark fw-semibold py-2 flex-grow-1 shadow-sm rounded-3 fs-7">Submit Review</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif

            @empty
                <div class="col-12 py-5">
                    <div class="card bg-white border border-light-subtle shadow-sm rounded-4 text-center p-5 mx-auto" style="max-width: 500px;">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-secondary border border-light-subtle mx-auto" 
                             style="width: 64px; height: 64px;">
                            <i class="fas fa-suitcase-rolling fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">No trips booked yet</h5>
                        <p class="text-muted small mb-4">You haven't reserved any stays yet. Explore our curated portfolio of spaces and plan your next getaway.</p>
                        <div>
                            <a href="{{ url('/') }}" class="btn btn-dark fw-semibold px-4 py-2 rounded-3 fs-7 shadow-sm">
                                Find a Place to Stay
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection