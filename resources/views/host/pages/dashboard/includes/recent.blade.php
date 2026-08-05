<div class="card border-0 rounded-4 shadow-sm bg-white mb-2 p-3">
    <div class="card-header bg-transparent border-0 pt-3 px-3 pb-1 d-flex align-items-center justify-content-between">
        <div>
            <span class="text-uppercase tracking-wider d-block mb-0" style="font-size: 12px; font-weight: 600; color: #64748b; letter-spacing: 0.05em;">Reservation Logs</span>
            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.95rem; color: #0f172a; letter-spacing: -0.02em;">Recent Activity</h6>
        </div>
    </div>

    <div class="card-body px-0 pb-0 pt-1">
        <div class="table-responsive">
            <table class="table align-middle mb-0" style="font-size: 11px;">
                <thead>
                    <tr style="background-color: #f8fafc; border-bottom: 1px solid #f1f5f9;">
                        <th class="text-uppercase tracking-wider ps-3 py-2" style="font-size: 9px; font-weight: 700; color: #64748b; width: 25%;">Property</th>
                        <th class="text-uppercase tracking-wider py-2" style="font-size: 9px; font-weight: 700; color: #64748b;">Guest</th>
                        <th class="text-uppercase tracking-wider py-2" style="font-size: 9px; font-weight: 700; color: #64748b;">Schedule</th>
                        <th class="text-uppercase tracking-wider py-2" style="font-size: 9px; font-weight: 700; color: #64748b;">Status</th>
                        <th class="text-uppercase tracking-wider pe-3 py-2 text-end" style="font-size: 9px; font-weight: 700; color: #64748b;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentReservations as $reservation)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td class="ps-3 py-2">
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 180px; color: #0f172a !important;">
                                    {{ $reservation->property->title }}
                                </div>
                                <div style="font-size: 12px; color: #94a3b8;">ID: #{{ $reservation->id }}</div>
                            </td>
                            <td class="py-2">
                                <div class="fw-medium text-dark" style="color: #334155 !important;">{{ $reservation->user->name }}</div>
                                <div style="font-size: 12px; color: #94a3b8;">{{ $reservation->user->email }}</div>
                            </td>
                            <td class="py-2 text-muted">
                                <div class="fw-medium" style="color: #475569;">{{ \Carbon\Carbon::parse($reservation->check_in)->format('M d') }} - {{ \Carbon\Carbon::parse($reservation->check_out)->format('M d, Y') }}</div>
                                <div style="font-size: 12px; color: #94a3b8;">{{ \Carbon\Carbon::parse($reservation->check_in)->diffInDays($reservation->check_out) }} nights</div>
                            </td>
                            <td class="py-2">
                                @php
                                    $status = strtolower($reservation->status);
                                    $badgeStyle = match($status) {
                                        'approved', 'confirmed' => 'background-color: #f0fdf4; color: #166534;',
                                        'pending' => 'background-color: #fff7ed; color: #9a3412;',
                                        'cancelled', 'declined', 'rejected' => 'background-color: #fef2f2; color: #991b1b;',
                                        default => 'background-color: #f8fafc; color: #475569;'
                                    };
                                @endphp
                                <span class="badge rounded-2 px-2 py-1 fw-semibold text-uppercase" style="font-size: 9px; letter-spacing: 0.03em; {{ $badgeStyle }}">
                                    {{ $reservation->status }}
                                </span>
                            </td>
                            <td class="pe-3 py-2 text-end fw-bold text-dark" style="color: #0f172a !important;">
                                ₱{{ number_format($reservation->total_price, 0) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted" style="font-size: 12px;">
                                <i class="bi bi-inbox d-block mb-1 fs-4" style="color: #cbd5e1;"></i>
                                No recent reservations found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>