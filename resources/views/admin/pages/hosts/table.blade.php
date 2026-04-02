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
                            <div class="modal fade" id="approveModal{{ $host->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm-custom">
                                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                        
                                        <div style="height: 4px; background: linear-gradient(90deg, #28a745, #b4ec51);"></div>
                            
                                        <div class="modal-header border-0 pt-4 px-4">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-success bg-opacity-10 p-2 rounded-circle me-3">
                                                    <i class="bi bi-person-check-fill text-success fs-5"></i>
                                                </div>
                                                <h5 class="fw-bold mb-0 text-dark">Approve Host</h5>
                                            </div>
                                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                            
                                        <div class="modal-body px-4 pb-0">
                                            <p class="text-secondary mb-3">You are about to grant host privileges to this user. Please verify the details below:</p>
                                            
                                            <div class="p-3 rounded-4 border border-light-subtle bg-light">
                                                <div class="d-flex flex-column gap-2">
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge bg-white text-dark border fw-medium rounded-pill px-3 py-2 shadow-sm w-100 text-start">
                                                            <i class="bi bi-person me-2 text-success"></i> {{ $host->name }}
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="small px-2 mt-1">
                                                        <div class="text-muted mb-1 d-flex align-items-center">
                                                            <i class="bi bi-envelope-at me-2"></i> {{ $host->email }}
                                                        </div>
                                                        <div class="text-muted mb-1 d-flex align-items-center">
                                                            <i class="bi bi-telephone me-2"></i> {{ $host->hostProfile->phone ?? 'No phone provided' }}
                                                        </div>
                                                        <div class="text-muted d-flex align-items-center">
                                                            <i class="bi bi-geo-alt me-2"></i> {{ $host->hostProfile->address ?? 'No address provided' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                            
                                        <div class="modal-footer border-0 p-4 pt-3">
                                            <button type="button" class="btn btn-link text-decoration-none text-muted fw-semibold me-auto" data-bs-dismiss="modal">Discard</button>
                                            
                                            <form action="{{ route('admin.hosts.approve', $host->id) }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm transition-all hover-lift">
                                                    Confirm Approval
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

