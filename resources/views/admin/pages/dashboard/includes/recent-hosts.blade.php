<div class="d-flex align-items-center justify-content-between px-1">
    <div>
        <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: sans-serif;">
            Recent Registered Hosts
        </h6>
        <p class="text-muted mb-0 fs-8" style="font-family: sans-serif;">Newly joined platform managers pending approval.</p>
    </div>
    <button type="button" class="btn btn-sm fw-semibold" 
            style="border: 1px solid #e5e7eb; background-color: #ffffff; color: #374151; font-size: 0.72rem; padding: 0.4rem 0.75rem; border-radius: 6px;">
        View All
    </button>
</div>

<div class="card border-0 overflow-hidden" style="border: 1px solid #e5e7eb !important; border-radius: 12px; background-color: #ffffff;">
    <div class="card-body p-0">
        <div class="table-responsive">
            @if(!empty($recenthosts) && $recenthosts->count())
                <table class="table align-middle mb-0" style="font-family: sans-serif;">
                    <thead>
                        <tr style="background-color: #fafafa; border-bottom: 1px solid #e5e7eb;">
                            <th class="ps-4 py-2.5 text-muted fw-semibold fs-8" style="width: 50%;">Host Details</th>
                            <th class="py-2.5 text-muted fw-semibold fs-8">Joined Date</th>
                            <th class="py-2.5 text-muted fw-semibold fs-8">Status</th>
                            <th class="pe-4 py-2.5" style="width: 10%;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recenthosts as $host)
                            <tr style="border-bottom: 1px solid #f3f4f6; transition: background-color 0.2s ease;">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center fw-bold text-secondary" 
                                             style="width: 34px; height: 34px; background-color: #f3f4f6; font-size: 0.75rem; border: 1px solid #e5e7eb;">
                                            {{ strtoupper(substr($host->name, 0, 2)) }}
                                        </div>
                                        <div class="ms-3 overflow-hidden" style="line-height: 1.3;">
                                            <span class="fw-semibold text-dark d-block fs-7 text-truncate">
                                                {{ $host->hostProfile->full_name ?? $host->name }}
                                            </span>
                                            <span class="text-muted d-block fs-8 text-truncate" style="color: #6b7280 !important; font-size: 0.72rem !important;">
                                                {{ $host->email }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 text-secondary fs-8">
                                    {{ $host->created_at->format('M d, Y') }}
                                </td>
                                <td class="py-3">
                                    @if($host->is_verified)
                                        <span class="d-inline-flex align-items-center gap-1.5 fw-medium fs-8" style="color: #10b981;">
                                            <span class="rounded-circle d-inline-block" style="width: 6px; height: 6px; background-color: #10b981;"></span>
                                            Verified
                                        </span>
                                    @else
                                        <span class="d-inline-flex align-items-center gap-1.5 fw-medium fs-8" style="color: #f59e0b;">
                                            <span class="rounded-circle d-inline-block" style="width: 6px; height: 6px; background-color: #f59e0b;"></span>
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <a href="{{ route('admin.hosts.show', $host->id) }}" 
                                       class="btn btn-sm d-inline-flex align-items-center justify-content-center rounded-circle" 
                                       style="width: 28px; height: 28px; border: 1px solid #e5e7eb; background-color: #ffffff; color: #4b5563;">
                                        <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center text-muted py-5">
                    <i class="bi bi-people text-muted opacity-40 mb-2 d-block" style="font-size: 1.5rem;"></i>
                    <p class="mb-0 fs-8 fw-medium">No recent accounts located.</p>
                </div>
            @endif
        </div>                
    </div>
</div>

<style>
    .fs-7 { font-size: 0.82rem !important; }
    .fs-8 { font-size: 0.75rem !important; }
    table tbody tr:hover { background-color: #fafafa !important; }
</style>