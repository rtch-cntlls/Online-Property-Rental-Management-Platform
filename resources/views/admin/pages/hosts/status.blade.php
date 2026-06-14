<div class="modal fade" id="approveModal{{ $host->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 720px;">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden bg-white">

            <div class="p-3 d-flex align-items-center justify-content-between border-bottom border-light-subtle bg-light-subtle/50">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center bg-teal-subtle text-teal rounded-circle" style="width: 24px; height: 24px; background-color: #f0fdfa; color: #0d9488;">
                        <i class="bi bi-shield-check-fill" style="font-size: 0.85rem;"></i>
                    </div>
                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.92rem; letter-spacing: -0.01em;">Verify Host Application</h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.72rem;"></button>
            </div>

            <div class="modal-body p-3">
                <p class="text-muted mb-3" style="font-size: 0.76rem; line-height: 1.45;">
                    Review the profile information and document credentials before granting platform hosting status and listing privileges.
                </p>

                <div class="row g-3">
                    
                    <div class="col-md-5 d-flex flex-column">
                        <div class="border border-light-subtle rounded-3 p-3 bg-light-subtle/30 h-100">
                            <span class="text-uppercase text-muted fw-bold tracking-wider d-block mb-2" style="font-size: 0.62rem; letter-spacing: 0.06em;">Applicant Profile</span>
                            
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-light-subtle">
                                <img src="{{ $host->avatar ? asset($host->avatar) : ($host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : asset('images/NewLogo.png')) }}"
                                    class="rounded-circle border border-light"
                                    style="width: 38px; height: 38px; object-fit: cover;">
                                <div class="d-flex flex-column text-truncate">
                                    <span class="fw-bold text-dark lh-sm mb-0 text-truncate" style="font-size: 0.84rem;">{{ $host->name }}</span>
                                    <span class="text-muted" style="font-size: 0.7rem;">Account Token: #{{ $host->id }}</span>
                                </div>
                            </div>

                            <div class="d-flex flex-column gap-2" style="font-size: 0.76rem;">
                                <div>
                                    <span class="text-muted d-block" style="font-size: 0.68rem;"><i class="bi bi-envelope me-1 text-secondary"></i>Email Address</span>
                                    <span class="text-dark fw-medium text-truncate d-block" title="{{ $host->email }}">{{ $host->email }}</span>
                                </div>
                                <div class="mt-1">
                                    <span class="text-muted d-block" style="font-size: 0.68rem;"><i class="bi bi-telephone me-1 text-secondary"></i>Phone Number</span>
                                    <span class="text-dark fw-medium d-block">{{ $host->hostProfile->phone ?? 'Not Linked' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="border border-light-subtle rounded-3 p-3 bg-white h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-uppercase text-muted fw-bold tracking-wider" style="font-size: 0.62rem; letter-spacing: 0.06em;">Verification Credentials</span>
                                <span class="badge bg-light text-secondary border border-light-subtle rounded-1 text-uppercase" style="font-size: 9px; font-weight: 600; padding: 2px 5px;">
                                    {{ $host->hostProfile->id_type ?? 'Government ID' }}
                                </span>
                            </div>
                            
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="border border-light-subtle rounded-3 p-2 bg-light-subtle/50 h-100 d-flex flex-column justify-content-between" style="min-height: 110px;">
                                        <div class="mb-2">
                                            <div class="fw-semibold text-dark mb-05" style="font-size: 0.74rem;">ID Document Image</div>
                                            <div class="text-muted text-truncate" style="font-size: 0.66rem;" title="{{ $host->hostProfile->id_number ?? 'No ID code provided' }}">
                                                {{ $host->hostProfile->id_number ?? 'No ID code provided' }}
                                            </div>
                                        </div>
                                        <div>
                                            @if($host->hostProfile->id_document)
                                                <a href="{{ asset($host->hostProfile->id_document) }}" target="_blank" class="btn btn-sm btn-white border w-100 py-1 text-secondary font-medium d-inline-flex align-items-center justify-content-center gap-1 shadow-xs transition-all" style="font-size: 0.7rem; border-radius: 5px; background: #ffffff;">
                                                    <i class="bi bi-file-earmark-image" style="font-size: 0.74rem;"></i>
                                                    <span>View ID Card</span>
                                                </a>
                                            @else
                                                <span class="badge bg-light text-muted border w-100 py-1 rounded-2 text-center d-block" style="font-size: 0.68rem; font-weight: 500;">
                                                    Unsubmitted
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="border border-light-subtle rounded-3 p-2 bg-light-subtle/50 h-100 d-flex flex-column justify-content-between" style="min-height: 110px;">
                                        <div class="mb-2">
                                            <div class="fw-semibold text-dark mb-05" style="font-size: 0.74rem;">Selfie Verification</div>
                                            <div class="text-muted" style="font-size: 0.66rem;">Facial match asset</div>
                                        </div>
                                        <div>
                                            @if($host->hostProfile->selfie_with_id)
                                                <a href="{{ asset($host->hostProfile->selfie_with_id) }}" target="_blank" class="btn btn-sm btn-white border w-100 py-1 text-secondary font-medium d-inline-flex align-items-center justify-content-center gap-1 shadow-xs transition-all" style="font-size: 0.7rem; border-radius: 5px; background: #ffffff;">
                                                    <i class="bi bi-person-bounding-box" style="font-size: 0.74rem;"></i>
                                                    <span>View Selfie</span>
                                                </a>
                                            @else
                                                <span class="badge bg-light text-muted border w-100 py-1 rounded-2 text-center d-block" style="font-size: 0.68rem; font-weight: 500;">
                                                    Unsubmitted
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> </div>

            <div class="p-3 border-top border-light-subtle d-flex justify-content-end gap-2 bg-light-subtle/30">
                <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal" style="border-radius: 6px; font-size: 0.74rem; font-weight: 500; height: 32px;">
                    Cancel
                </button>
                <form action="{{ route('admin.hosts.approve', $host->id) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-orange px-3 fw-semibold d-inline-flex align-items-center">
                        Approve Profile
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>