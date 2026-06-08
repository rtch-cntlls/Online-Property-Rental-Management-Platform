@extends('layouts.guest')
@section('title', 'My Reservations')

@section('content')
<div class="container py-5" style="max-width: 1100px;">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-5 border-bottom pb-4">
        <div>
            <h5 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.5px;">My Reservations</h5>
            <p class="text-muted small mb-0" style="font-size: 13px;">Track your active stays, pending requests, and complete history of past travel experiences.</p>
        </div>
        <div>
            <span class="badge bg-light text-dark border px-3 py-2 fw-semibold rounded-pill" style="font-size: 0.8rem;">
                <i class="bi bi-calendar-event me-1.5 text-secondary"></i> {{ count($reservations) }} {{ Str::plural('Booking', count($reservations)) }}
            </span>
        </div>
    </div>

    <div class="row g-4">
        @forelse($reservations as $res)
            @continue(!$res->property)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 reservation-card">
                    <div class="position-relative overflow-hidden" style="height: 200px;">
                        <img src="{{ asset($res->property->images[0]->image_path ?? 'images/no-image.png') }}"
                             class="w-100 h-100 object-fit-cover transition-image"
                             alt="{{ $res->property->title }}">
                        
                        <div class="position-absolute top-0 end-0 m-3">
                            @php
                                $statusStyle = [
                                    'pending' => 'bg-warning-subtle text-warning border-warning-subtle',
                                    'approved' => 'bg-success-subtle text-success border-success-subtle',
                                    'rejected' => 'bg-danger-subtle text-danger border-danger-subtle'
                                ];
                                $currentStyle = $statusStyle[$res->status] ?? 'bg-light text-secondary border';
                            @endphp
                            <span class="badge {{ $currentStyle }} px-3 py-2 rounded-pill fw-bold border shadow-sm" style="font-size: 0.72rem; letter-spacing: 0.2px;">
                                <span class="status-dot me-1.5 {{ $res->status == 'pending' ? 'bg-warning' : ($res->status == 'approved' ? 'bg-success' : 'bg-danger') }}"></span>
                                {{ ucfirst($res->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3.5">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h5 class="fw-bold text-dark text-truncate m-0" style="letter-spacing: -0.3px; font-size: 1.1rem;" title="{{ $res->property->title }}">
                                    {{ $res->property->title }}
                                </h5>
                            </div>
                            <p class="text-muted small d-flex align-items-center gap-1.5 mb-0 text-truncate" style="font-size: 0.8rem;">
                                <i class="bi bi-geo-alt text-secondary"></i> {{ $res->property->full_address }}
                            </p>
                        </div>

                        <div class="reservation-details rounded-3 border p-3 mb-4 mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2.5">
                                <span class="text-muted small"><i class="bi bi-people me-1.5"></i> Guests</span>
                                <span class="fw-semibold small text-dark">{{ $res->guests }} {{ Str::plural('Guest', $res->guests) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2.5">
                                <span class="text-muted small"><i class="bi bi-calendar-check me-1.5"></i> Booked on</span>
                                <span class="fw-semibold small text-dark">{{ optional($res->created_at)->format('M d, Y') ?? 'N/A' }}</span>
                            </div>

                            @if(isset($res->start_date) && isset($res->end_date))
                                <div class="d-flex justify-content-between align-items-center mb-2.5 pt-2 border-top border-light">
                                    <span class="text-muted small"><i class="bi bi-clock-history me-1.5"></i> Timeline</span>
                                    <span class="fw-medium small text-secondary">
                                        @if(now()->between($res->start_date, $res->end_date))
                                            <span class="text-success fw-bold">Active Stay Now</span>
                                        @elseif(now()->lt($res->start_date))
                                            <span>In {{ now()->diffInDays($res->start_date) }} days</span>
                                        @else
                                            <span class="text-decoration-line-through text-muted">Completed</span>
                                        @endif
                                    </span>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between align-items-center border-top pt-2.5 mt-2.5">
                                <span class="fw-bold text-dark small">Total Paid Amount</span>
                                <span class="fw-bold text-dark" style="font-size: 1.05rem;">₱{{ number_format($res->total_price, 2) }}</span>
                            </div>
                        </div>

                        <div>
                            @if($res->status == 'approved')
                                <button class="btn btn-primary w-100 rounded-3 fw-bold py-2.5 shadow-sm btn-pay">
                                    <i class="bi bi-credit-card me-2"></i> Pay Now
                                </button>
                            @elseif($res->status == 'pending')
                                <button class="btn btn-light text-muted w-100 rounded-3 py-2.5 d-flex align-items-center justify-content-center gap-2 border" disabled>
                                    <span class="spinner-grow spinner-grow-sm text-secondary" role="status"></span>
                                    <span class="fw-semibold" style="font-size: 0.88rem;">Awaiting Host Review</span>
                                </button>
                            @else
                                <button class="btn btn-light text-danger w-100 rounded-3 py-2.5 border border-danger-subtle d-flex align-items-center justify-content-center gap-2" disabled>
                                    <i class="bi bi-x-circle"></i>
                                    <span class="fw-bold" style="font-size: 0.88rem;">Booking Cancelled</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-dashed-ui mx-auto mt-4" style="max-width: 620px;">
                    <div class="mb-4 position-relative d-inline-block">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle border shadow-sm" 
                             style="width: 80px; height: 80px; background: #f8fafc; color: #64748b;">
                            <i class="bi bi-luggage-fill fs-2 opacity-75"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold text-dark mb-2" style="letter-spacing: -0.5px;">No bookings found</h4>
                    <p class="text-muted mx-auto mb-4" style="max-width: 400px; font-size: 0.92rem; line-height: 1.5;">
                        You haven't scheduled any stays yet. Let's find some cozy spaces for your upcoming travels!
                    </p>
                    <div class="pt-1">
                        <a href="{{ url('/') }}" class="btn btn-dark fw-semibold px-4 py-2.5 rounded-3 style-btn" style="background: #0f172a;">
                            Explore Properties
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>

@endsection