@extends('layouts.host')
@section('title', 'Reservations')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">All Reservations</h4>
            <p class="text-muted small mb-0">Manage and track your incoming property bookings.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-white border shadow-sm btn-sm px-3">
                <i class="bi bi-download me-1"></i> Export
            </button>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light border-bottom">
                        <tr>
                            <th class="ps-4 py-3 text-muted fw-semibold text-uppercase small" style="letter-spacing: 0.05em;">Guest</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase small" style="letter-spacing: 0.05em;">Property</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase small" style="letter-spacing: 0.05em;">Duration</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase small" style="letter-spacing: 0.05em;">Total Amount</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase small" style="letter-spacing: 0.05em;">Status</th>
                            <th class="pe-4 py-3 text-end text-muted fw-semibold text-uppercase small" style="letter-spacing: 0.05em;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $res)
                            <tr class="hover-bg-light transition-all">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex justify-content-center align-items-center fw-bold shadow-sm"
                                             style="width:40px; height:40px; background: #e0e7ff; color: #4338ca; font-size: 0.85rem;">
                                            {{ strtoupper(substr($res->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $res->user->name }}</div>
                                            <div class="text-muted small">{{ $res->user->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3">
                                    <div class="fw-semibold text-dark">{{ $res->property->title }}</div>
                                    <div class="badge bg-secondary bg-opacity-10 text-secondary border-0 fw-normal" style="font-size: 0.7rem;">
                                        {{ ucfirst($res->property->type) }}
                                    </div>
                                </td>

                                <td class="py-3">
                                    <div class="text-dark">{{ $res->property->fixed_days ?? 1 }} day(s)</div>
                                    <div class="text-muted extra-small">Fixed Term</div>
                                </td>

                                <td class="py-3">
                                    <span class="fw-bold text-dark">₱{{ number_format($res->total_price, 2) }}</span>
                                </td>

                                <td class="py-3">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-warning text-warning',
                                            'approved' => 'bg-success text-success',
                                            'rejected' => 'bg-danger text-danger',
                                            'cancelled' => 'bg-secondary text-secondary'
                                        ];
                                        $class = $statusClasses[$res->status] ?? 'bg-secondary text-secondary';
                                    @endphp
                                    <span class="badge {{ $class }} bg-opacity-10 px-3 py-2 rounded-pill border-0 fw-semibold" style="font-size: 0.75rem;">
                                        <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                        {{ ucfirst($res->status) }}
                                    </span>
                                </td>

                                <td class="pe-4 py-3 text-end">
                                    @if($res->status == 'pending')
                                        <div class="d-flex justify-content-end gap-2">
                                            <form action="{{ route('host.reservations.update', $res->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button class="btn btn-sm btn-success rounded-3 px-3 fw-semibold shadow-sm">
                                                    Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('host.reservations.update', $res->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="btn btn-sm btn-outline-danger rounded-3 px-3 fw-semibold">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <button class="btn btn-sm btn-light text-muted rounded-3 px-3" disabled>
                                            Complete
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="bi bi-calendar-x fs-1 text-muted opacity-25"></i>
                                        <h5 class="text-muted mt-3">No reservations found</h5>
                                        <p class="text-muted small">When guests book your properties, they will appear here.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>

    .hover-bg-light:hover {
        background-color: #f8fafc;
    }
    
    .extra-small {
        font-size: 0.7rem;
    }

    .transition-all {
        transition: all 0.2s ease;
    }

    .btn-sm {
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
    }
    .btn-white {
        background: #fff;
        color: #1e293b;
    }
    .avatar-placeholder {
        background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }
</style>
@endsection