<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">{{ $pageTitle }}</h4>
</div>
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            @forelse($hosts as $host)
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th class="ps-4">Host</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th class="text-center">Properties</th>
                            <th>Joined</th>
                            <th class="text-center pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                    
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $host->avatar ? asset($host->avatar) 
                                            : ($host->hostProfile->selfie_with_id 
                                                ? asset($host->hostProfile->selfie_with_id) 
                                                : asset('images/default.png')) }}"
                                            class="rounded-circle border"
                                            style="width:42px;height:42px;object-fit:cover">

                                        <div>
                                            <div class="fw-semibold">{{ $host->name }}</div>
                                            <div class="text-muted small">Host</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $host->email }}</td>
                                <td>{{ $host->hostProfile->phone ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill px-3
                                        @if($host->hostProfile->status === 'approved') bg-success
                                        @elseif($host->hostProfile->status === 'pending') bg-warning text-dark
                                        @elseif($host->hostProfile->status === 'rejected') bg-danger
                                        @else bg-secondary @endif">
                                        {{ ucfirst($host->hostProfile->status) }}
                                    </span>
                                </td>
                                <td class="text-center fw-semibold">
                                    {{ $host->properties_count ?? 0 }}
                                </td>
                                <td>{{ $host->created_at->format('M d, Y') }}</td>
                                <td class="text-center pe-4">
                                    @if($host->hostProfile->status === 'pending')
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                            data-bs-toggle="modal"
                                            data-bs-target="#approveModal{{ $host->id }}">
                                            <i class="bi bi-check-circle me-1"></i> Approve
                                        </button>
                                    @elseif($host->hostProfile->status === 'approved')
                                        <a href="{{ route('admin.hosts.show', $host->id) }}"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="bi bi-eye me-1"></i> View
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @if($host->hostProfile->status === 'pending')
                                <div class="modal fade" id="approveModal{{ $host->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow rounded-4">

                                            <div class="modal-header border-0">
                                                <h5 class="fw-bold text-primary mb-0">
                                                    <i class="bi bi-check-circle me-2"></i> Approve Host
                                                </h5>
                                                <button class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-muted small">
                                                    Confirm approval of this host:
                                                </p>
                                                <div class="bg-light rounded-3 p-3 small">
                                                    <p class="mb-1 fw-semibold">{{ $host->name }}</p>
                                                    <p class="mb-1 text-muted"><i class="bi bi-envelope me-1"></i>{{ $host->email }}</p>
                                                    <p class="mb-1 text-muted"><i class="bi bi-telephone me-1"></i>{{ $host->hostProfile->phone ?? '-' }}</p>
                                                    <p class="mb-0 text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $host->hostProfile->address ?? '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                                                    data-bs-dismiss="modal">Cancel</button>

                                                <form action="{{ route('admin.hosts.approve', $host->id) }}" method="POST">
                                                    @csrf
                                                    <button class="btn btn-sm btn-primary rounded-pill px-3">
                                                        <i class="bi bi-check-lg me-1"></i> Approve
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </tbody>
                    </table>
                @empty
                    <div class="text-center py-5 text-muted">
                        <img src="{{ asset('images/empty.png') }}" width="220" class="mb-3">
                        <p class="mb-0">No properties found</p>
                    </div>
            @endforelse 
        </div>
    </div>
</div>
@if ($hosts->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="small text-muted">
            Showing
            <strong>{{ $hosts->firstItem() }}</strong>
            to
            <strong>{{ $hosts->lastItem() }}</strong>
            of
            <strong>{{ $hosts->total() }}</strong>
            hosts
        </div>
        <div>
            {{ $hosts->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif

