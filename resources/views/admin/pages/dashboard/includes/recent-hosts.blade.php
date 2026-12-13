<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
    <div>
        <h3 class="dash-section-title fw-bold mb-1">
            Recent Registered Hosts
        </h3>
        <p class="dash-section-desc mb-0">
            Newly onboarded host accounts and verification status
        </p>
    </div>

    <div class="d-flex align-items-center gap-2">
        <span class="dash-live-pill rounded-pill fw-semibold">
            Directory
        </span>
        <a href="{{ route('admin.hosts.index') }}" class="dash-view-all-link text-decoration-none fw-semibold">
            Manage hosts &rarr;
        </a>
    </div>
</div>

<div class="dash-hosts-list rounded-3 border overflow-hidden">
    @if(!empty($recenthosts) && $recenthosts->count())
        @foreach($recenthosts as $host)
            @php
                $displayName = $host->hostProfile->full_name ?? $host->name;
                $initials = strtoupper(substr((string) $displayName, 0, 2));
                $isVerified = (bool) ($host->is_verified ?? false);
                $profileStatus = $host->hostProfile->status ?? ($isVerified ? 'approved' : 'pending');
                $listingCount = $host->properties_count ?? ($host->properties->count() ?? 0);
            @endphp

            <div class="dash-host-row d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 px-3 py-3">
                <div class="d-flex align-items-center gap-3 overflow-hidden">
                    <span class="dash-host-avatar flex-shrink-0">
                        {{ $initials }}
                    </span>
                    <div class="overflow-hidden lh-sm">
                        <span class="dash-host-name fw-semibold text-truncate d-block">
                            {{ $displayName }}
                        </span>
                        <span class="dash-host-email text-truncate d-block">
                            {{ $host->email }}
                        </span>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between justify-content-sm-end gap-3 flex-shrink-0">
                    <div class="text-sm-end lh-sm">
                        <span class="dash-host-meta-label text-uppercase d-block">
                            {{ $listingCount }} {{ \Illuminate\Support\Str::plural('Listing', (int) $listingCount) }}
                        </span>
                        <span class="dash-host-date d-block">
                            Joined {{ optional($host->created_at)->format('M d, Y') ?? '—' }}
                        </span>
                    </div>

                    @if($isVerified || $profileStatus === 'approved')
                        <span class="dash-status-pill is-verified rounded-pill fw-semibold">
                            Verified
                        </span>
                    @elseif($profileStatus === 'rejected')
                        <span class="dash-status-pill is-rejected rounded-pill fw-semibold">
                            Rejected
                        </span>
                    @else
                        <span class="dash-status-pill is-pending rounded-pill fw-semibold">
                            Pending
                        </span>
                    @endif

                    <a href="{{ route('admin.hosts.show', $host->id) }}"
                       class="dash-inspect-link text-decoration-none fw-semibold rounded-2 px-2 py-1">
                        Inspect
                    </a>
                </div>
            </div>
        @endforeach
    @else
        <div class="text-center py-4 px-3">
            <p class="dash-empty-text fw-medium mb-0">No recent host accounts found.</p>
        </div>
    @endif
</div>