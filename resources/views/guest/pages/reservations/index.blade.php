@extends('layouts.guest')
@section('title', 'My Trips & Bookings')

@section('content')
@include('components.sweetAlert')

<section class="trips-section py-5">
    <div class="container px-3 px-lg-5 my-lg-2">

        <!-- Page Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 pb-3 border-bottom trips-header">
            <div>
                <span class="trips-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-1">
                    Traveler Ledger
                </span>
                <h1 class="trips-heading fw-bold text-brand-ink mb-1">
                    My Trips &amp; Reservations
                </h1>
                <p class="trips-subtitle text-brand-muted mb-0">
                    Track booking approvals, complete payments, and leave reviews after checkout.
                </p>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="trips-count-pill rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-2">
                    <i class="bi bi-suitcase2"></i>
                    <span>{{ $reservations->count() }} {{ \Illuminate\Support\Str::plural('Booking', $reservations->count()) }}</span>
                </span>
            </div>
        </div>

        <!-- Bookings Grid -->
        <div class="row g-4">
            @forelse($reservations as $res)
                @continue(!$res->property)

                @php
                    $firstImage = $res->property->images->first() ?? null;
                    $rawImgPath = $firstImage->image_path ?? $firstImage->path ?? null;
                    $imgUrl = $rawImgPath
                        ? (\Illuminate\Support\Str::startsWith($rawImgPath, ['http://', 'https://', '/'])
                            ? ltrim($rawImgPath, '/')
                            : $rawImgPath)
                        : 'images/no-image.png';

                    $checkIn = \Carbon\Carbon::parse($res->check_in);
                    $checkOut = \Carbon\Carbon::parse($res->check_out);
                    $now = now();

                    if (!empty($res->paid_at)) {
                        $statusVariant = 'is-confirmed';
                        $statusLabel = 'Confirmed Stay';
                    } elseif (in_array($res->status, ['rejected', 'cancelled'], true)) {
                        $statusVariant = 'is-cancelled';
                        $statusLabel = 'Cancelled';
                    } elseif ($res->status === 'confirmed') {
                        $statusVariant = 'is-payment';
                        $statusLabel = 'Payment Required';
                    } else {
                        $statusVariant = 'is-pending';
                        $statusLabel = 'Awaiting Approval';
                    }

                    if ($now->between($checkIn->copy()->startOfDay(), $checkOut->copy()->endOfDay())) {
                        $timelineText = 'Happening Now';
                        $timelineClass = 'text-brand-primary';
                    } elseif ($now->lt($checkIn->copy()->startOfDay())) {
                        $daysUntil = $now->copy()->startOfDay()->diffInDays($checkIn->copy()->startOfDay());
                        $timelineText = 'Starts in ' . $daysUntil . ' ' . \Illuminate\Support\Str::plural('day', $daysUntil);
                        $timelineClass = 'text-brand-ink';
                    } else {
                        $timelineText = 'Completed Stay';
                        $timelineClass = 'text-brand-muted';
                    }

                    $canReview = !empty($res->paid_at) && $now->gt($checkOut->copy()->endOfDay());
                @endphp

                <div class="col-md-6 col-lg-4">
                    <article class="trip-card rounded-4 bg-white border overflow-hidden h-100 d-flex flex-column">

                        <!-- Property Cover -->
                        <div class="trip-media position-relative overflow-hidden">
                            <a href="{{ route('guest.property.show', $res->property->id) }}" class="d-block w-100 h-100">
                                <img src="{{ asset($imgUrl) }}"
                                     class="w-100 h-100 object-fit-cover trip-media-img"
                                     alt="{{ $res->property->title }}">
                            </a>

                            <span class="trip-status-badge position-absolute top-0 end-0 m-3 rounded-pill fw-semibold {{ $statusVariant }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="mb-3">
                                <h2 class="trip-property-title fw-bold text-brand-ink text-truncate mb-1" title="{{ $res->property->title }}">
                                    <a href="{{ route('guest.property.show', $res->property->id) }}" class="text-decoration-none text-brand-ink">
                                        {{ $res->property->title }}
                                    </a>
                                </h2>
                                <p class="trip-address text-brand-muted text-truncate mb-0">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $res->property->full_address ?? ($res->property->address ?? 'Cebu City') }}
                                </p>
                            </div>

                            <!-- Booking Summary Box -->
                            <div class="trip-summary-box rounded-3 border p-3 mb-4 mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2 trip-meta-row">
                                    <span class="text-brand-muted">Check-In</span>
                                    <span class="fw-semibold text-brand-ink">{{ $checkIn->format('M d, Y') }}</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2 trip-meta-row">
                                    <span class="text-brand-muted">Check-Out</span>
                                    <span class="fw-semibold text-brand-ink">{{ $checkOut->format('M d, Y') }}</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2 trip-meta-row">
                                    <span class="text-brand-muted">Guests</span>
                                    <span class="fw-semibold text-brand-ink">{{ $res->guests }} {{ \Illuminate\Support\Str::plural('Guest', (int) $res->guests) }}</span>
                                </div>

                                @if(!empty($res->transaction_reference))
                                    <div class="d-flex justify-content-between align-items-center mb-2 pt-2 border-top trip-meta-row">
                                        <span class="text-brand-muted">Reference</span>
                                        <span class="font-monospace fw-semibold text-brand-ink text-uppercase">{{ $res->transaction_reference }}</span>
                                    </div>
                                @endif

                                <div class="d-flex justify-content-between align-items-center mb-2 pt-2 border-top trip-meta-row">
                                    <span class="text-brand-muted">Status</span>
                                    <span class="fw-semibold {{ $timelineClass }}">{{ $timelineText }}</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-baseline pt-2 border-top mt-2">
                                    <span class="trip-total-label fw-bold text-uppercase text-brand-muted">
                                        {{ !empty($res->paid_at) ? 'Paid Total' : 'Estimated Total' }}
                                    </span>
                                    <span class="trip-total-amount fw-bold text-brand-ink">
                                        ₱{{ number_format((float) $res->total_price, 2) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Primary Action -->
                            <div>
                                @if(!empty($res->paid_at))
                                    @if($canReview)
                                        <button type="button"
                                                class="btn btn-brand-outline w-100 rounded-3 fw-semibold py-2 d-inline-flex align-items-center justify-content-center gap-2 trip-action-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#reviewModal{{ $res->id }}">
                                            <i class="bi bi-star"></i>
                                            <span>Leave a Review</span>
                                        </button>
                                    @else
                                        <button type="button"
                                                class="btn trip-state-btn is-secured w-100 rounded-3 fw-semibold py-2 d-inline-flex align-items-center justify-content-center gap-2 trip-action-btn"
                                                disabled>
                                            <i class="bi bi-shield-check"></i>
                                            <span>Booking Secured</span>
                                        </button>
                                    @endif
                                @elseif(in_array($res->status, ['rejected', 'cancelled'], true))
                                    <button type="button"
                                            class="btn trip-state-btn is-cancelled w-100 rounded-3 fw-semibold py-2 d-inline-flex align-items-center justify-content-center gap-2 trip-action-btn"
                                            disabled>
                                        <i class="bi bi-x-circle"></i>
                                        <span>Trip Cancelled</span>
                                    </button>
                                @elseif($res->status === 'confirmed')
                                    <button type="button"
                                            class="btn btn-brand-primary w-100 rounded-3 fw-semibold py-2 d-inline-flex align-items-center justify-content-center gap-2 trip-action-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#paymentModal{{ $res->id }}">
                                        <i class="bi bi-credit-card"></i>
                                        <span>Complete Payment</span>
                                    </button>
                                @else
                                    <button type="button"
                                            class="btn trip-state-btn is-waiting w-100 rounded-3 fw-semibold py-2 d-inline-flex align-items-center justify-content-center gap-2 trip-action-btn"
                                            disabled>
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        <span>Waiting for Host Review</span>
                                    </button>
                                @endif
                            </div>
                        </div>

                    </article>
                </div>

                @if(empty($res->paid_at) && $res->status === 'confirmed')
                    @include('guest.pages.reservations.payment')
                @endif

                @if($canReview)
                    <div class="modal fade" id="reviewModal{{ $res->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered trip-modal-dialog">
                            <div class="modal-content border rounded-4 shadow-lg trip-modal-content">
                                <form action="{{ route('guest.reservations.review', $res->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header border-bottom px-4 pt-4 pb-3 d-flex justify-content-between align-items-start">
                                        <div>
                                            <h3 class="modal-title fw-bold text-brand-ink mb-1 trip-modal-title">Rate Your Stay</h3>
                                            <p class="text-brand-muted mb-0 trip-modal-subtitle">
                                                Share feedback on <strong class="text-brand-ink">{{ $res->property->title }}</strong>
                                            </p>
                                        </div>
                                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold text-brand-ink trip-field-label">Overall Rating</label>
                                            <select name="rating" class="form-select rounded-3 py-2 trip-input" required>
                                                <option value="5">5 — Exceptional</option>
                                                <option value="4">4 — Great</option>
                                                <option value="3">3 — Good</option>
                                                <option value="2">2 — Fair</option>
                                                <option value="1">1 — Poor</option>
                                            </select>
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label fw-semibold text-brand-ink trip-field-label">Review Comments</label>
                                            <textarea name="comment"
                                                      rows="4"
                                                      class="form-control rounded-3 py-2 trip-input"
                                                      placeholder="What stood out about the space, location, or host?"
                                                      required
                                                      maxlength="500"></textarea>
                                        </div>
                                    </div>

                                    <div class="modal-footer border-top px-4 py-3 d-flex gap-2">
                                        <button type="button" class="btn btn-brand-outline fw-semibold py-2 flex-grow-1 rounded-3 trip-action-btn" data-bs-dismiss="modal">
                                            Cancel
                                        </button>
                                        <button type="submit" class="btn btn-brand-primary fw-semibold py-2 flex-grow-1 rounded-3 trip-action-btn">
                                            Submit Review
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif

            @empty
                <div class="col-12 py-4">
                    <div class="trip-empty-card rounded-4 bg-white border text-center p-5 mx-auto">
                        <span class="trips-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-1">
                            No Trips Yet
                        </span>
                        <h2 class="trip-empty-title fw-bold text-brand-ink mb-2">No trips booked yet</h2>
                        <p class="trip-empty-copy text-brand-muted mb-4">
                            Explore verified apartments, condos, and stays to plan your next trip.
                        </p>
                        <a href="{{ route('guest.properties.index') }}" class="btn btn-brand-primary fw-semibold px-4 py-2 rounded-pill trip-action-btn">
                            Explore Properties
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</section>
@endsection