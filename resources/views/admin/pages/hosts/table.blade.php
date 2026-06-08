<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 mb-3 border-bottom border-light-subtle">
    <div>
        <h5 class="fw-bold text-dark mb-0.5" style="letter-spacing: -0.01em; font-size: 1.15rem;">{{ $pageTitle }}</h5>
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

<div class="card border-light-subtle shadow-sm" style="border-radius: 8px; background: #ffffff;">
    <div class="card-body p-0">
        @if($hosts->count())
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.78rem;">
                    <thead class="table-light text-secondary fw-semibold text-uppercase" style="background-color: #f8fafc; font-size: 0.68rem; letter-spacing: 0.03em;">
                        <tr>
                            <th class="ps-3 py-2.5" style="width: 25%;">Host Details</th>
                            <th class="py-2.5" style="width: 20%;">Email</th>
                            <th class="py-2.5" style="width: 15%;">Phone</th>
                            <th class="py-2.5" style="width: 12%;">Status</th>
                            <th class="text-center py-2.5" style="width: 10%;">Properties</th>
                            <th class="py-2.5" style="width: 13%;">Joined</th>
                            <th class="pe-3 py-2.5 text-end" style="width: 10%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody style="color: #334155;">
                        @foreach($hosts as $host)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td class="ps-3 py-2">
                                    <div class="d-flex align-items-center gap-2.5">
                                        <img src="{{ $host->avatar ? asset($host->avatar) : ($host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : asset('images/NewLogo.png')) }}"
                                             class="rounded-circle border border-light-subtle me-2"
                                             style="width: 32px; height: 32px; object-fit: cover;">
                                        <div class="text-truncate" style="max-width: 180px;">
                                            <div class="fw-semibold text-dark text-truncate">{{ $host->name }}</div>
                                            <div class="text-muted" style="font-size: 0.72rem;">ID: #{{ $host->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-2 text-muted text-truncate" style="max-width: 180px;">{{ $host->email }}</td>
                                <td class="py-2 text-muted">{{ $host->hostProfile->phone ?? '-' }}</td>
                                <td class="py-2">
                                    @if(($host->hostProfile->status ?? '') === 'approved')
                                        <span class="d-inline-flex align-items-center gap-1.5 fw-medium text-success">
                                            <span class="d-inline-block rounded-circle" style="width: 5px; height: 5px; background-color: #10b981;"></span>
                                            Approved
                                        </span>
                                    @elseif(($host->hostProfile->status ?? '') === 'pending')
                                        <span class="d-inline-flex align-items-center gap-1.5 fw-medium text-warning">
                                            <span class="d-inline-block rounded-circle" style="width: 5px; height: 5px; background-color: #f59e0b;"></span>
                                            Pending
                                        </span>
                                    @elseif(($host->hostProfile->status ?? '') === 'rejected')
                                        <span class="d-inline-flex align-items-center gap-1.5 fw-medium text-danger">
                                            <span class="d-inline-block rounded-circle" style="width: 5px; height: 5px; background-color: #ef4444;"></span>
                                            Rejected
                                        </span>
                                    @else
                                        <span class="d-inline-flex align-items-center gap-1.5 fw-medium text-muted">
                                            <span class="d-inline-block rounded-circle" style="width: 5px; height: 5px; background-color: #94a3b8;"></span>
                                            Unknown
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center py-2 fw-medium text-dark">
                                    {{ $host->properties_count ?? 0 }}
                                </td>
                                <td class="py-2 text-muted" style="font-size: 0.75rem;">
                                    {{ $host->created_at->format('M d, Y') }}
                                </td>
                                <td class="pe-3 py-2 text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if(($host->hostProfile->status ?? '') === 'pending')
                                            <button type="button" class="btn btn-sm btn-light border px-1.5 py-0.5 text-success" title="Approve Host" data-bs-toggle="modal" data-bs-target="#approveModal{{ $host->id }}" style="font-size: 0.72rem; border-radius: 4px; background: #ffffff;">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        @elseif(($host->hostProfile->status ?? '') === 'approved')
                                            <a href="{{ route('admin.hosts.show', $host->id) }}" class="btn btn-sm btn-light border px-1.5 py-0.5" title="View Profile" style="font-size: 0.72rem; border-radius: 4px; background: #ffffff;">
                                                <i class="bi bi-eye text-secondary"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            @if(($host->hostProfile->status ?? '') === 'pending')
                                <div class="modal fade" id="approveModal{{ $host->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 400px;">
                                        <div class="modal-content border-0 shadow rounded-3 overflow-hidden">
                                            <div style="height: 4px; background: #10b981;"></div>
                                            <div class="modal-header border-0 pt-4 px-4 pb-2">
                                                <h6 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Confirm Host Approval</h6>
                                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
                                            </div>
                                            <div class="modal-body px-4 py-2">
                                                <p class="text-muted mb-3" style="font-size: 0.78rem; line-height: 1.4;">You are about to grant onboarding and listing privileges to this user account.</p>
                                                <div class="p-2.5 rounded border border-light-subtle bg-light-subtle" style="font-size: 0.75rem;">
                                                    <div class="text-dark fw-semibold mb-1">{{ $host->name }}</div>
                                                    <div class="text-muted mb-0.5"><i class="bi bi-envelope me-1.5"></i>{{ $host->email }}</div>
                                                    <div class="text-muted"><i class="bi bi-telephone me-1.5"></i>{{ $host->hostProfile->phone ?? 'No phone' }}</div>
                                                </div>
                                            </div>
                                            <div class="modal-header border-0 p-4 pt-3 d-flex justify-content-end gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal" style="border-radius: 6px; font-size: 0.75rem;">Cancel</button>
                                                <form action="{{ route('admin.hosts.approve', $host->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success px-3 fw-medium" style="border-radius: 6px; font-size: 0.75rem; background-color: #10b981; border-color: #10b981;">
                                                        Approve Account
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-3 py-2 border-top border-light-subtle d-flex align-items-center justify-content-between" style="background-color: #fafafa;">
                <div class="text-muted" style="font-size: 0.72rem;">
                    Displaying {{ $hosts->firstItem() }}-{{ $hosts->lastItem() }} of {{ $hosts->total() }} records
                </div>
                <div class="pagination-sm-override" style="font-size: 0.72rem;">
                    {{ $hosts->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            <div class="text-center py-5 px-3">
                <i class="bi bi-people text-muted mb-2 d-block" style="font-size: 1.5rem;"></i>
                <div class="fw-medium text-dark" style="font-size: 0.85rem;">No hosts found</div>
                <p class="text-muted mx-auto mb-0" style="max-width: 280px; font-size: 0.72rem;">
                    There are currently no {{ strtolower($pageTitle) }} registered on the application.
                </p>
            </div>
        @endif
    </div>
</div>

<style>
    .pagination-sm-override .pagination { margin-bottom: 0 !important; gap: 2px; }
    .pagination-sm-override .page-link { padding: 0.25rem 0.5rem !important; font-size: 0.72rem !important; border-radius: 4px !important; }
</style>