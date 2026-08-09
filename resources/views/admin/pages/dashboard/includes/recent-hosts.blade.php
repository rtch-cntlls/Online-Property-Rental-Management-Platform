<div class="d-flex align-items-center justify-content-between px-1 mb-3">
    <div>
        <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
            Recent Registered Hosts
        </h6>
        <p class="text-muted mb-0" style="font-family: -apple-system, BlinkMacSystemFont, sans-serif; font-size: 0.775rem;">
            Newly onboarded account managers awaiting credential review
        </p>
    </div>
    <span class="badge bg-light text-secondary border fw-medium px-2 py-1 rounded-2" style="font-size: 0.65rem;">
        Live Directory
    </span>
</div>

<div class="card border-0 shadow-xs rounded-3 overflow-hidden" style="border: 1px solid #e2e8f0 !important; background-color: #ffffff;">
    <div class="card-body p-0">
        @if(!empty($recenthosts) && $recenthosts->count())
            <div class="d-flex flex-column">
                @foreach($recenthosts as $host)
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom border-light host-row-item" style="transition: background-color 0.15s ease; font-family: -apple-system, BlinkMacSystemFont, sans-serif;">
                        
                        <div class="d-flex align-items-center gap-3">
                            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center fw-bold text-dark" 
                                 style="width: 36px; height: 36px; background-color: #f0f4f8; font-size: 0.75rem; border: 1px solid #e2e8f0;">
                                {{ strtoupper(substr($host->name, 0, 2)) }}
                            </div>
                            <div style="line-height: 1.3;">
                                <span class="fw-semibold text-dark d-block" style="font-size: 0.85rem; letter-spacing: -0.01em;">
                                    {{ $host->hostProfile->full_name ?? $host->name }}
                                </span>
                                <span class="text-muted d-block text-truncate" style="color: #697386 !important; font-size: 0.725rem;">
                                    {{ $host->email }}
                                </span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-4">
                            <div class="d-none d-md-block text-end">
                                <span class="text-muted d-block" style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.03em;">Joined</span>
                                <span class="text-secondary fw-medium" style="font-size: 0.75rem;">
                                    {{ $host->created_at->format('M d, Y') }}
                                </span>
                            </div>

                            <div>
                                @if($host->is_verified)
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-success border-opacity-25 fw-medium px-2.5 py-1 rounded-pill" style="font-size: 0.7rem;">
                                        Verified
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 fw-medium px-2.5 py-1 rounded-pill" style="font-size: 0.7rem;">
                                        Pending
                                    </span>
                                @endif
                            </div>

                            <div>
                                <a href="{{ route('admin.hosts.show', $host->id) }}" 
                                   class="btn btn-light btn-sm d-inline-flex align-items-center justify-content-center border rounded-2 text-secondary hover-dark" 
                                   style="width: 30px; height: 30px; border-color: #e2e8f0 !important;" title="View Profile">
                                    <i class="bi bi-arrow-right" style="font-size: 0.8rem;"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-muted py-5">
                <i class="bi bi-people text-muted opacity-40 mb-2 d-block" style="font-size: 1.5rem;"></i>
                <p class="mb-0 fw-medium" style="font-size: 0.8rem; font-family: -apple-system, BlinkMacSystemFont, sans-serif;">No recent host accounts located.</p>
            </div>
        @endif
    </div>
</div>

<style>
    .host-row-item:last-child { border-bottom: none !important; }
    .host-row-item:hover { background-color: #fafbfc !important; }
</style>