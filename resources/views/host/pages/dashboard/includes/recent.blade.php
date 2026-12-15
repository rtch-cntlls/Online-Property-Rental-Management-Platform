<section class="host-table-card rounded-3 bg-white border border-light shadow-sm overflow-hidden">
    <div class="d-flex align-items-center justify-content-between gap-2 px-4 py-3 border-bottom host-card-header">
        <div>
            <span class="host-eyebrow text-uppercase fw-bold d-block">
                Bookings
            </span>
            <h3 class="host-section-title fw-bold mb-0">
                Recent Activity
            </h3>
        </div>

        <a href="{{ route('host.reservations') }}"
           class="host-view-all-link text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
            <span>View all</span>
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="table-responsive host-recent-scroll">
        <table class="table host-recent-table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Property</th>
                    <th>Guest</th>
                    <th>Schedule</th>
                    <th>Status</th>
                    <th class="pe-4 text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReservations as $reservation)
                    @php
                        $propertyTitle = $reservation->property->title ?? 'Listing Unavailable';
                        $guestName = $reservation->user->name ?? 'Guest';
                        $guestEmail = $reservation->user->email ?? '';
                        $checkIn = $reservation->check_in ? \Carbon\Carbon::parse($reservation->check_in) : null;
                        $checkOut = $reservation->check_out ? \Carbon\Carbon::parse($reservation->check_out) : null;
                        $nights = ($checkIn && $checkOut) ? max(1, $checkIn->diffInDays($checkOut)) : 0;

                        $statusKey = strtolower((string) ($reservation->status ?? 'pending'));
                        $statusClass = match ($statusKey) {
                            'approved', 'confirmed' => 'host-badge-approved',
                            'pending' => 'host-badge-pending',
                            'cancelled', 'declined', 'rejected' => 'host-badge-cancelled',
                            default => 'host-badge-default',
                        };
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="host-cell-primary fw-semibold text-truncate" title="{{ $propertyTitle }}">
                                {{ $propertyTitle }}
                            </div>
                        </td>
                        <td>
                            <div class="host-cell-primary fw-medium text-truncate">
                                {{ $guestName }}
                            </div>
                            @if($guestEmail !== '')
                                <div class="host-cell-sub text-truncate">
                                    {{ $guestEmail }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($checkIn && $checkOut)
                                <div class="host-cell-primary fw-medium">
                                    {{ $checkIn->format('M d') }} - {{ $checkOut->format('M d, Y') }}
                                </div>
                                <div class="host-cell-sub">
                                    {{ $nights }} {{ \Illuminate\Support\Str::plural('night', $nights) }}
                                </div>
                            @else
                                <span class="host-cell-sub">Dates pending</span>
                            @endif
                        </td>
                        <td>
                            <span class="host-status-badge rounded-2 text-uppercase fw-bold {{ $statusClass }}">
                                {{ $reservation->status ?? 'pending' }}
                            </span>
                        </td>
                        <td class="pe-4 text-end fw-bold host-amount-cell">
                            &#8369;{{ number_format((float) ($reservation->total_price ?? 0), 0) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="host-empty-state py-3">
                                <i class="bi bi-inbox d-block mb-2"></i>
                                <div class="fw-semibold">No recent reservations found</div>
                                <span class="d-block mt-1">New guest booking requests will appear here.</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>