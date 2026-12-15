@extends('layouts.host')

@section('title', 'Reservations & Bookings')
@section('page_heading', 'Reservations & Bookings')

@section('content')
@include('components.sweetAlert')

<div class="host-reserve-page">
    <!-- Header -->
    <div class="mb-4">
        <h2 class="host-reserve-title fw-bold mb-1">
            Reservations Directory
        </h2>
        <p class="host-reserve-subtitle mb-0">
            Monitor guest arrivals, review pending stay requests, and oversee financial payouts.
        </p>
    </div>

    <!-- KPI Cards -->
    @include('host.pages.reserve.card')

    <!-- Customized Filter Toolbar -->
    @include('host.pages.reserve.filter')

    <!-- Reservations Table Card -->
    <div class="host-reserve-table-card rounded-3 bg-white border border-light shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table host-reserve-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 host-col-guest">Guest Details</th>
                        <th class="host-col-property">Assigned Property</th>
                        <th class="host-col-duration">Duration</th>
                        <th class="host-col-payout">Total Payout</th>
                        <th class="host-col-status">Status</th>
                        <th class="pe-4 text-end host-col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $res)
                        @php
                            $guestName = trim((string) ($res->user->name ?? 'Guest User'));
                            $guestInitial = strtoupper(substr($guestName !== '' ? $guestName : 'G', 0, 1));
                            $propertyTitle = trim((string) ($res->property->title ?? 'Listing Unavailable'));
                            $propertyType = trim((string) ($res->property->type ?? 'Property'));
                            $nights = max(1, (int) ($res->property->fixed_days ?? 1));
                            $totalPayout = (float) ($res->total_price ?? 0);
                            $rawStatus = strtolower(trim((string) ($res->status ?? 'pending')));

                            $statusMap = [
                                'pending'   => ['class' => 'host-badge-pending',   'label' => 'Needs Review'],
                                'confirmed' => ['class' => 'host-badge-confirmed', 'label' => 'Confirmed'],
                                'approved'  => ['class' => 'host-badge-confirmed', 'label' => 'Confirmed'],
                                'rejected'  => ['class' => 'host-badge-declined',  'label' => 'Declined'],
                                'cancelled' => ['class' => 'host-badge-cancelled', 'label' => 'Cancelled'],
                            ];
                            $badge = $statusMap[$rawStatus] ?? ['class' => 'host-badge-cancelled', 'label' => ucfirst($rawStatus)];
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="host-reserve-avatar rounded-3 fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0">
                                        {{ $guestInitial }}
                                    </span>
                                    <div class="overflow-hidden lh-sm">
                                        <div class="host-reserve-guest-name fw-semibold text-truncate mb-1">
                                            {{ $guestName }}
                                        </div>
                                        <button type="button"
                                                class="btn btn-link p-0 border-0 host-reserve-breakdown-link fw-semibold text-decoration-none d-inline-flex align-items-center gap-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#resModal-{{ $res->id }}">
                                            <span>Summary breakdown</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="host-reserve-prop-title fw-semibold text-truncate" title="{{ $propertyTitle }}">
                                    {{ $propertyTitle }}
                                </div>
                                <span class="host-reserve-type-badge rounded-2 border border-light text-uppercase fw-semibold d-inline-block mt-1">
                                    {{ $propertyType }}
                                </span>
                            </td>

                            <td>
                                <div class="host-reserve-nights fw-semibold">
                                    {{ $nights }} {{ \Illuminate\Support\Str::plural('night', $nights) }}
                                </div>
                                <span class="host-reserve-stay-note text-uppercase d-block">
                                    Standard Stay
                                </span>
                            </td>

                            <td>
                                <span class="host-reserve-amount fw-bold">
                                    &#8369;{{ number_format($totalPayout, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="host-status-badge rounded-pill fw-semibold d-inline-flex align-items-center gap-2 {{ $badge['class'] }}">
                                    <span class="host-status-dot rounded-circle"></span>
                                    <span>{{ $badge['label'] }}</span>
                                </span>
                            </td>

                            <td class="pe-4 text-end">
                                @if($rawStatus === 'pending')
                                    <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                        <form action="{{ route('host.reservations.update', $res->id) }}" method="POST" class="d-inline m-0">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit"
                                                    class="btn btn-sm host-accept-btn rounded-3 px-3 py-1 fw-semibold">
                                                Accept
                                            </button>
                                        </form>

                                        <form action="{{ route('host.reservations.update', $res->id) }}" method="POST" class="d-inline m-0">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit"
                                                    class="btn btn-sm host-decline-btn rounded-3 px-3 py-1 fw-semibold">
                                                Decline
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="host-reserve-processed fst-italic pe-2">Processed</span>
                                @endif
                            </td>
                        </tr>
                        @include('host.pages.reserve.view', ['res' => $res])
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="host-reserve-empty py-4">
                                    <i class="bi bi-calendar-x d-block mb-2"></i>
                                    <h3 class="host-reserve-empty-title fw-bold mb-1">No matching reservations found</h3>
                                    <p class="mb-0">Try modifying your filter parameters or check back later for new bookings.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($reservations, 'hasPages') && $reservations->hasPages())
            <div class="host-reserve-footer px-4 py-3 border-top border-light bg-white">
                {!! $reservations->withQueryString()->links('pagination::bootstrap-5') !!}
            </div>
        @endif
    </div>
</div>
@endsection