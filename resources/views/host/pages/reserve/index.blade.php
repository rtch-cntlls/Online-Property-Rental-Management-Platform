@extends('layouts.host')
@section('title', 'Reservations')

@section('content')
@include('components.sweetAlert')
<div class="container-fluid px-0">
   
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Bookings</h6>
            <p class="text-muted mb-0" style="font-size: 0.78rem;">Track, accept, and manage guest reservations for your listings.</p>
        </div>
        <div>
            <button class="btn btn-dark border border-light-subtle shadow-sm px-2 py-1 d-flex align-items-center gap-1" style="font-size: 0.75rem; font-weight: 600; border-radius: 6px;">
                <i class="bi bi-download"></i> Download Report
            </button>
        </div>
    </div>

    @include('host.pages.reserve.card')

    @include('host.pages.reserve.filter')

    <div class="card border-0 rounded-0 overflow-hidden bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-borderless align-middle mb-0" style="white-space: nowrap; font-size: 0.82rem; --bs-table-striped-bg: #f8fafc; --bs-table-hover-bg: #f1f5f9;">
                    <thead class="table-light-subtle text-secondary fw-bold border-bottom border-light" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="ps-4 py-2 text-uppercase text-muted" style="width: 25%;">Guest Details</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 25%;">Property</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 15%;">Stay Duration</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 15%;">Total Payout</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 10%;">Status</th>
                            <th class="pe-4 py-2 text-end text-uppercase text-muted" style="width: 10%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $res)
                            <tr style="transition: background-color 0.15s ease-in-out;">
                                <td class="ps-4 py-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex justify-content-center align-items-center fw-bold shadow-sm border border-light-subtle text-uppercase"
                                             style="width: 30px; height: 30px; background: #f0f7ff; color: #1d4ed8; font-size: 0.72rem;">
                                            {{ substr($res->user->name ?? 'G', 0, 1) }}
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-dark lh-sm mb-0">
                                                {{ $res->user->name ?? 'Guest' }}
                                            </span>
                                            <span class="lh-1">
                                                <a href="#" class="text-primary text-decoration-none fw-medium" data-bs-toggle="modal" data-bs-target="#resModal-{{ $res->id }}" style="font-size: 0.74rem;">
                                                    View summary details →
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                
                                <td class="py-2">
                                    <div class="fw-semibold text-dark text-truncate d-block mb-0" style="max-width: 240px;" title="{{ $res->property->title }}">
                                        {{ $res->property->title }}
                                    </div>
                                    <span class="badge bg-light text-secondary border border-light-subtle rounded-1 text-uppercase" style="font-size: 9px; font-weight: 600; padding: 1px 4px; letter-spacing: 0.2px;">
                                        {{ $res->property->type }}
                                    </span>
                                </td>
                
                                <td class="py-2">
                                    <span class="text-dark fw-medium d-block">{{ $res->property->fixed_days ?? 1 }} {{ Str::plural('night', $res->property->fixed_days) }}</span>
                                    <span class="text-muted d-block" style="font-size: 9px; letter-spacing: 0.3px;">STANDARD STAY</span>
                                </td>
                
                                <td class="py-2 fw-bold text-dark">
                                    ₱{{ number_format($res->total_price, 2) }}
                                </td>
                
                                <td class="py-2">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-dark text-white ',
                                            'confirmed' => 'bg-success text-white',
                                            'approved' => 'bg-success text-white',
                                            'rejected' => 'bg-danger text-white',
                                            'cancelled' => 'bg-secondary-subtle text-secondary '
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Needs Review',
                                            'confirmed' => 'Confirmed',
                                            'approved' => 'Confirmed',
                                            'rejected' => 'Declined',
                                            'cancelled' => 'Cancelled'
                                        ];
                                        $class = $statusClasses[$res->status] ?? 'bg-light text-muted border-light-subtle';
                                        $label = $statusLabels[$res->status] ?? ucfirst($res->status);
                                    @endphp
                                    <span class="badge {{ $class }} border rounded-1 px-2 py-1 d-inline-flex align-items-center gap-1" style="font-size: 0.7rem; font-weight: 600;">
                                        <span class="d-inline-block rounded-circle" style="width: 4px; height: 4px; background-color: currentColor;"></span>
                                        {{ $label }}
                                    </span>
                                </td>
                
                                <td class="pe-4 py-2 text-end">
                                    @if($res->status == 'pending')
                                        <div class="d-flex justify-content-end gap-1">
                                            <form action="{{ route('host.reservations.update', $res->id) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button class="btn btn-sm btn-success fw-semibold px-2 py-1 shadow-none" style="font-size: 0.72rem; border-radius: 4px;">
                                                    Accept
                                                </button>
                                            </form>
                                            <form action="{{ route('host.reservations.update', $res->id) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="btn btn-sm btn-light border text-danger fw-medium px-2 py-1" style="font-size: 0.72rem; border-radius: 4px;">
                                                    Decline
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted pe-2" style="font-size: 0.72rem; opacity: 0.4;">No actions required</span>
                                    @endif
                                </td>
                            </tr>

                            @include('host.pages.reserve.view')

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 bg-white">
                                    <div class="py-4">
                                        <div class="mb-2 text-muted opacity-25">
                                            <i class="bi bi-funnel display-6"></i>
                                        </div>
                                        <h6 class="text-secondary fw-bold mb-1" style="font-size: 0.85rem;">No matching bookings found</h6>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($reservations->hasPages())
            <div class="card-footer bg-white border-top border-light-subtle px-4 py-3 d-flex justify-content-end">
                {!! $reservations->links('pagination::bootstrap-5') !!}
            </div>
        @endif
    </div>
</div>
@endsection