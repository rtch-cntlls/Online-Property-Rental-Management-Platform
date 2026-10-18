<div class="modal fade" id="approveModal{{ $host->id }}" tabindex="-1" aria-labelledby="approveModalLabel{{ $host->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden bg-white">
            <div class="modal-header bg-light border-bottom py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="modal-title fw-bold text-dark mb-0" id="approveModalLabel{{ $host->id }}">Verify Host Application</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <p class="text-muted small mb-4">
                    Review the applicant's profile details and submitted identification documents prior to granting host status and property listing permissions.
                </p>

                <div class="row g-3">
                    
                    <div class="col-md-5">
                        <div class="border rounded-3 p-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <span class="text-uppercase text-muted fw-bold small d-block mb-3" style="letter-spacing: 0.05em; font-size: 0.7rem;">Applicant Profile</span>
                                
                                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                                    <img src="{{ $host->avatar ? asset($host->avatar) : ($host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : asset('images/NewLogo.png')) }}"
                                         alt="{{ $host->name }}"
                                         class="rounded-circle border border-2 border-white shadow-sm object-fit-cover"
                                         width="44" 
                                         height="44">
                                    <div class="overflow-hidden">
                                        <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $host->name }}</h6>
                                        <span class="text-muted small">Host ID: #{{ $host->id }}</span>
                                    </div>
                                </div>

                                <div class="d-flex flex-column gap-3">
                                    <div>
                                        <span class="text-muted small d-block mb-1"><i class="bi bi-envelope me-2 text-secondary"></i>Email Address</span>
                                        <span class="text-dark fw-medium small text-truncate d-block" title="{{ $host->email }}">{{ $host->email }}</span>
                                    </div>
                                    <div>
                                        <span class="text-muted small d-block mb-1"><i class="bi bi-telephone me-2 text-secondary"></i>Phone Number</span>
                                        <span class="text-dark fw-medium small d-block">{{ $host->hostProfile->phone ?? 'Not Provided' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="border rounded-3 p-3 bg-white h-100">
                            <span class="text-uppercase text-muted fw-bold small d-block mb-3" style="letter-spacing: 0.05em; font-size: 0.7rem;">Verification Documents</span>
                            
                            <div class="row g-2">
                                <div class="col-12">
                                    <div class="border rounded-3 p-3 bg-light h-100 d-flex flex-column justify-content-between">
                                        <div class="mb-3">
                                            <span class="fw-semibold text-dark small d-block mb-1">ID Document</span>
                                            <span class="text-muted small text-truncate d-block" title="{{ $host->hostProfile->id_number ?? 'No ID provided' }}">
                                                {{ $host->hostProfile->id_number ?? 'No ID provided' }}
                                            </span>
                                        </div>
                                        <div>
                                            @if($host->hostProfile->id_document)
                                                <a href="{{ asset($host->hostProfile->id_document) }}" target="_blank" class="btn btn-sm btn-outline-secondary bg-white w-100 d-inline-flex align-items-center justify-content-center gap-1 shadow-sm">
                                                    <i class="bi bi-file-earmark-image"></i>
                                                    <span>View ID</span>
                                                </a>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary border w-100 py-2 rounded-2 text-center d-block fw-normal">
                                                    Unsubmitted
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer bg-light border-top py-3 px-4 d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-sm px-3" data-bs-dismiss="modal">
                    Cancel
                </button>
                <form action="{{ route('admin.hosts.approve', $host->id) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-primary px-3 py-2 rounded-3 fw-medium d-inline-flex align-items-center gap-1 shadow-sm">
                        <span>Approve Application</span>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>