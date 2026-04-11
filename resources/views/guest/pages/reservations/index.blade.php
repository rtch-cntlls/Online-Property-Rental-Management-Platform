@extends('layouts.guest')
@section('title', 'My Reservations')

@section('content')
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-1">My Reservations</h3>
            <p class="text-muted">Keep track of your upcoming stays and booking history.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($reservations as $res)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 reservation-card">
                    <div class="position-relative">
                        <img src="{{ asset($res->property->images[0]->image_path ?? 'images/no-image.png') }}"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;">
                        
                        <div class="position-absolute top-0 end-0 m-3">
                            @php
                                $statusStyle = [
                                    'pending' => 'bg-warning text-dark',
                                    'approved' => 'bg-success text-white',
                                    'rejected' => 'bg-danger text-white'
                                ];
                                $currentStyle = $statusStyle[$res->status] ?? 'bg-secondary';
                            @endphp
                            <span class="badge {{ $currentStyle }} shadow-sm px-3 py-2 rounded-pill fw-semibold border-0">
                                {{ ucfirst($res->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="mb-3">
                            <h5 class="fw-bold text-truncate mb-1">{{ $res->property->title }}</h5>
                            <p class="text-muted small d-flex align-items-center gap-1 mb-0">
                                <i class="bi bi-geo-alt"></i> {{ $res->property->full_address }}
                            </p>
                        </div>

                        <div class="reservation-details bg-light rounded-3 p-3 mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small"><i class="bi bi-people me-1"></i> Guests</span>
                                <span class="fw-semibold small">{{ $res->guests }} People</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i> Booked on</span>
                                <span class="fw-semibold small">{{ $res->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                <span class="fw-bold text-dark">Total</span>
                                <span class="fw-bold text-primary">₱{{ number_format($res->total_price, 2) }}</span>
                            </div>
                        </div>
                        <div class="mt-auto">
                            @if($res->status == 'approved')
                                <button class="btn btn-primary w-100 rounded-3 fw-bold py-2 shadow-sm hover-lift-sm">
                                    <i class="bi bi-credit-card me-2"></i> Pay Now
                                </button>
                            @elseif($res->status == 'pending')
                                <button class="btn btn-outline-secondary w-100 rounded-3 py-2" disabled>
                                    <span class="spinner-grow spinner-grow-sm me-2" role="status"></span>
                                    Waiting for Host
                                </button>
                            @else
                                <button class="btn btn-light text-danger w-100 rounded-3 py-2" disabled>
                                    <i class="bi bi-x-circle me-2"></i> Booking Rejected
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <div class="mb-3">
                        <i class="bi bi-luggage fs-1 text-muted opacity-25"></i>
                    </div>
                    <h5 class="fw-bold">No trips planned yet</h5>
                    <p class="text-muted">Time to pack your bags and find your next adventure!</p>
                    <a href="{{ url('/') }}" class="btn btn-primary rounded-pill px-4">Explore Properties</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection