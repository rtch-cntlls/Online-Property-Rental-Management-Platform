<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 mb-3 border-bottom border-light-subtle">
    <div>
        <h5 class="fw-bold text-dark mb-0" style="letter-spacing: -0.01em; font-size: 1.15rem;">{{ $pageTitle }}</h5>
        <p class="text-muted mb-0" style="font-size: 0.78rem;">
            @if(str_contains(strtolower($pageTitle), 'pending'))
                Review and manage host applications awaiting platform verification.
            @elseif(str_contains(strtolower($pageTitle), 'rejected'))
                Directory of host applications that were declined registration.
            @else
                View and manage all active, verified host profiles on the platform.
            @endif
        </p>
    </div>
</div>

<div class="card border-0 rounded-0 overflow-hidden bg-white">
    <div class="card-body p-0">
        @if($hosts->count())
            <div class="table-responsive">
                <table class="table table-striped table-hover table-borderless align-middle mb-0" style="white-space: nowrap; font-size: 0.82rem; --bs-table-striped-bg: #f8fafc; --bs-table-hover-bg: #f1f5f9;">
                    <thead class="table-light-subtle text-secondary fw-bold border-bottom border-light" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="ps-4 py-2 text-uppercase text-muted" style="width: 25%;">Host Details</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 20%;">Email Address</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 15%;">Phone Connection</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 15%;">Status</th>
                            <th class="text-center py-2 text-uppercase text-muted" style="width: 10%;">Properties</th>
                            <th class="py-2 text-uppercase text-muted" style="width: 10%;">Joined Date</th>
                            <th class="pe-4 py-2 text-end text-uppercase text-muted" style="width: 5%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hosts as $host)
                            <tr style="transition: background-color 0.15s ease-in-out;">
                                <td class="ps-4 py-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $host->avatar ? asset($host->avatar) : ($host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : asset('images/NewLogo.png')) }}"
                                             class="rounded-circle border border-light-subtle"
                                             style="width: 32px; height: 32px; object-fit: cover;">
                                        <div class="d-flex flex-column" style="max-width: 180px;">
                                            <span class="fw-semibold text-dark lh-sm mb-0 text-truncate" title="{{ $host->name }}">
                                                {{ $host->name }}
                                            </span>
                                            <span class="text-muted fw-medium" style="font-size: 0.74rem;">
                                                ID: #{{ $host->id }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-2 text-muted text-truncate" style="max-width: 180px;" title="{{ $host->email }}">
                                    {{ $host->email }}
                                </td>

                                <td class="py-2 text-muted fw-medium">
                                    {{ $host->hostProfile->phone ?? '-' }}
                                </td>

                                <td class="py-2">
                                    @php
                                        $statusStyles = [
                                            'approved' => 'background-color: #df512e; color: #ffffff;',
                                            'pending'  => 'background-color: #1e3a8a; color: #ffffff;',
                                            'rejected' => 'background-color: #334155; color: #ffffff;'
                                        ];

                                        $statusLabels = [
                                            'approved' => 'Approved',
                                            'pending'  => 'Pending',
                                            'rejected' => 'Rejected'
                                        ];

                                        $currentStatus = $host->hostProfile->status ?? 'unknown';
                                        $style = $statusStyles[$currentStatus] ?? 'background-color: #64748b; color: #ffffff; border-color: #64748b !important;';
                                        $label = $statusLabels[$currentStatus] ?? ucfirst($currentStatus);
                                    @endphp
                                    
                                    <span class="badge border rounded-1 px-2 py-1 d-inline-flex align-items-center gap-1" style="font-size: 0.7rem; font-weight: 600; {{ $style }}">
                                        <span class="d-inline-block rounded-circle" style="width: 4px; height: 4px; background-color: currentColor;"></span>
                                        {{ $label }}
                                    </span>
                                </td>

                                <td class="text-center py-2 fw-bold text-dark">
                                    {{ $host->properties_count ?? 0 }}
                                </td>

                                <td class="py-2 text-muted fw-medium" style="font-size: 0.74rem;">
                                    {{ $host->created_at->format('M d, Y') }}
                                </td>

                                <td class="pe-4 py-2 text-end">
                                    @if(($host->hostProfile->status ?? '') === 'pending')
                                        <button type="button" class="btn btn-sm btn-orange border fw-semibold px-2 py-1 shadow-none" data-bs-toggle="modal" data-bs-target="#approveModal{{ $host->id }}" style="font-size: 0.72rem; border-radius: 4px;">
                                            Approve
                                        </button>
                                    @elseif(($host->hostProfile->status ?? '') === 'approved')
                                        <a href="{{ route('admin.hosts.show', $host->id) }}" class="btn btn-sm btn-dark border fw-semibold px-2 py-1 shadow-none" style="font-size: 0.72rem; border-radius: 4px;">
                                            View Profile
                                        </a>
                                    @endif
                                </td>
                            </tr>

                            @if(($host->hostProfile->status ?? '') === 'pending')
                                @include('admin.pages.hosts.status', ['host' => $host])
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5 bg-white">
                <div class="py-4">
                    <div class="mb-2 text-muted opacity-25">
                        <i class="bi bi-people display-6"></i>
                    </div>
                    <h6 class="text-secondary fw-bold mb-1" style="font-size: 0.85rem;">No hosts found</h6>
                    <p class="text-muted mx-auto mb-0" style="max-width: 280px; font-size: 0.72rem;">
                        There are currently no {{ strtolower($pageTitle) }} registered on the application.
                    </p>
                </div>
            </div>
        @endif
    </div>

    @if($hosts->count() && $hosts->hasPages())
        <div class="card-footer bg-white border-top border-light-subtle px-4 py-3 d-flex justify-content-between align-items-center">
            <div class="text-muted" style="font-size: 0.72rem;">
                Displaying {{ $hosts->firstItem() }}-{{ $hosts->lastItem() }} of {{ $hosts->total() }} records
            </div>
            <div class="pagination-sm-override">
                {!! $hosts->links('pagination::bootstrap-5') !!}
            </div>
        </div>
    @endif
</div>

<style>
    .pagination-sm-override .pagination { margin-bottom: 0 !important; gap: 2px; }
    .pagination-sm-override .page-link { padding: 0.25rem 0.5rem !important; font-size: 0.72rem !important; border-radius: 4px !important; }
</style>