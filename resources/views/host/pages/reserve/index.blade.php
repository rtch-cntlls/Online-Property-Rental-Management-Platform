@extends('layouts.host')
@section('title', 'Reservations & Bookings')

@section('content')
@include('components.sweetAlert')

<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="font-size: 1.25rem; color: #0f172a; letter-spacing: -0.02em;">Reservations Directory</h4>
            <p class="text-muted mb-0" style="font-size: 0.85rem;">Monitor guest arrivals, review pending stay requests, and oversee financial payouts.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-white border border-light-subtle shadow-sm px-3 py-2 d-flex align-items-center gap-2 text-dark fw-semibold rounded-2" style="font-size: 0.78rem;">
                <i class="bi bi-download text-secondary"></i> Export Report
            </button>
        </div>
    </div>
    @include('host.pages.reserve.card')
    @include('host.pages.reserve.filter')
    <div class="card border border-light-subtle rounded-3 overflow-hidden bg-white shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="white-space: nowrap; font-size: 0.84rem;">
                    <thead class="bg-light text-uppercase text-secondary fw-bold border-bottom border-light-subtle" style="font-size: 0.7rem; letter-spacing: 0.06em;">
                        <tr>
                            <th class="ps-4 py-3 text-muted" style="width: 26%;">Guest Details</th>
                            <th class="py-3 text-muted" style="width: 24%;">Assigned Property</th>
                            <th class="py-3 text-muted" style="width: 14%;">Duration</th>
                            <th class="py-3 text-muted" style="width: 14%;">Total Payout</th>
                            <th class="py-3 text-muted" style="width: 12%;">Status</th>
                            <th class="pe-4 py-3 text-end text-muted" style="width: 10%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $res)
                            <tr style="transition: background-color 0.1s ease-in-out;">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex justify-content-center align-items-center fw-bold shadow-sm border border-light-subtle text-uppercase flex-shrink-0"
                                             style="width: 36px; height: 36px; background: #f8fafc; color: #2563eb; font-size: 0.78rem;">
                                            {{ substr($res->user->name ?? 'G', 0, 1) }}
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-dark lh-sm mb-1" style="font-size: 0.85rem;">
                                                {{ $res->user->name ?? 'Guest User' }}
                                            </span>
                                            <span>
                                                <a href="#" class="text-primary text-decoration-none fw-medium d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#resModal-{{ $res->id }}" style="font-size: 0.75rem;">
                                                    Summary breakdown <i class="bi bi-arrow-right" style="font-size: 10px;"></i>
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold text-dark text-truncate d-block mb-1" style="max-width: 220px; font-size: 0.85rem;" title="{{ $res->property->title }}">
                                        {{ $res->property->title }}
                                    </div>
                                    <span class="badge bg-light text-secondary border border-light-subtle rounded-1 text-uppercase px-2 py-1" style="font-size: 9px; font-weight: 600; letter-spacing: 0.3px;">
                                        {{ $res->property->type }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="text-dark fw-semibold d-block" style="font-size: 0.82rem;">
                                        {{ $res->property->fixed_days ?? 1 }} {{ Str::plural('night', $res->property->fixed_days) }}
                                    </span>
                                    <span class="text-muted d-block text-uppercase" style="font-size: 9px; letter-spacing: 0.4px; font-weight: 500;">Standard Stay</span>
                                </td>
                                <td class="py-3 fw-bold text-dark font-monospace" style="font-size: 0.88rem;">
                                    ₱{{ number_format($res->total_price, 2) }}
                                </td>
                                <td class="py-3">
                                    @php
                                        $statusConfig = [
                                            'pending'   => ['class' => 'bg-warning bg-opacity-10 text-warning-emphasis border-warning-subtle', 'label' => 'Needs Review'],
                                            'confirmed' => ['class' => 'bg-success bg-opacity-10 text-success border-success-subtle', 'label' => 'Confirmed'],
                                            'approved'  => ['class' => 'bg-success bg-opacity-10 text-success border-success-subtle', 'label' => 'Confirmed'],
                                            'rejected'  => ['class' => 'bg-danger bg-opacity-10 text-danger border-danger-subtle', 'label' => 'Declined'],
                                            'cancelled' => ['class' => 'bg-secondary bg-opacity-10 text-secondary border-secondary-subtle', 'label' => 'Cancelled']
                                        ];
                                        $currentStatus = $statusConfig[$res->status] ?? ['class' => 'bg-light text-muted border-light', 'label' => ucfirst($res->status)];
                                    @endphp
                                    <span class="badge {{ $currentStatus['class'] }} border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 fw-semibold" style="font-size: 0.72rem;">
                                        <span class="d-inline-block rounded-circle" style="width: 5px; height: 5px; background-color: currentColor;"></span>
                                        {{ $currentStatus['label'] }}
                                    </span>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    @if($res->status == 'pending')
                                        <div class="d-flex justify-content-end align-items-center gap-2">
                                            <form action="{{ route('host.reservations.update', $res->id) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="btn btn-sm btn-dark fw-semibold px-3 py-1 shadow-none" style="font-size: 0.75rem; border-radius: 6px;">
                                                    Accept
                                                </button>
                                            </form>
                                            <form action="{{ route('host.reservations.update', $res->id) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="btn btn-sm btn-light border border-light-subtle text-danger fw-semibold px-3 py-1 shadow-none" style="font-size: 0.75rem; border-radius: 6px;">
                                                    Decline
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted pe-2" style="font-size: 0.75rem; font-style: italic;">Processed</span>
                                    @endif
                                </td>
                            </tr>
                            @include('host.pages.reserve.view')
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 bg-white">
                                    <div class="py-4">
                                        <div class="mb-3 text-secondary opacity-50">
                                            <i class="bi bi-calendar-x display-6"></i>
                                        </div>
                                        <h6 class="text-dark fw-bold mb-1" style="font-size: 0.95rem;">No matching reservations found</h6>
                                        <p class="text-muted mb-0" style="font-size: 0.8rem;">Try modifying your filter parameters or check back later for new bookings.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($reservations->hasPages())
            <div class="card-footer mt-5">
                <div>
                    {!! $reservations->links('pagination::bootstrap-5') !!}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection