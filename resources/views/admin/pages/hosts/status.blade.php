@php
    $profile = $host->hostProfile;
    $displayName = trim((string) ($profile->full_name ?? $host->name ?? 'Host'));
    $initial = mb_strtoupper(mb_substr($displayName !== '' ? $displayName : 'H', 0, 1));

    $avatarRaw = $host->avatar ?? null;
    $selfieRaw = $profile->selfie_with_id ?? null;

    if (!empty($avatarRaw)) {
        $modalAvatarUrl = \Illuminate\Support\Str::startsWith($avatarRaw, ['http://', 'https://', '/'])
            ? $avatarRaw
            : asset($avatarRaw);
    } elseif (!empty($selfieRaw)) {
        $modalAvatarUrl = \Illuminate\Support\Str::startsWith($selfieRaw, ['http://', 'https://', '/'])
            ? $selfieRaw
            : asset($selfieRaw);
    } else {
        $modalAvatarUrl = null;
    }

    $idDocRaw = $profile->id_document ?? null;
    $idDocUrl = !empty($idDocRaw)
        ? (\Illuminate\Support\Str::startsWith($idDocRaw, ['http://', 'https://', '/'])
            ? $idDocRaw
            : asset($idDocRaw))
        : null;

    $selfieDocUrl = !empty($selfieRaw)
        ? (\Illuminate\Support\Str::startsWith($selfieRaw, ['http://', 'https://', '/'])
            ? $selfieRaw
            : asset($selfieRaw))
        : null;
@endphp

<div class="modal fade"
     id="approveModal{{ $host->id }}"
     tabindex="-1"
     aria-labelledby="approveModalLabel{{ $host->id }}"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content hosts-modal-content rounded-3 border shadow-sm bg-white overflow-hidden">

            <!-- Modal Header -->
            <div class="modal-header hosts-modal-header border-bottom py-3 px-4">
                <div>
                    <span class="hosts-modal-eyebrow text-uppercase fw-bold d-block">
                        Host Verification
                    </span>
                    <h5 class="modal-title hosts-modal-title fw-bold mb-0" id="approveModalLabel{{ $host->id }}">
                        Verify Host Application
                    </h5>
                </div>
                <button type="button"
                        class="btn-close shadow-none"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
                <p class="hosts-modal-lead mb-4">
                    Review the applicant's contact credentials and submitted identity files before granting host privileges and property listing access.
                </p>

                <div class="row g-3">

                    <!-- Applicant Profile Column -->
                    <div class="col-12 col-md-5">
                        <div class="hosts-modal-panel is-tinted rounded-3 border p-3 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <span class="hosts-panel-eyebrow text-uppercase fw-bold d-block mb-3">
                                    Applicant Profile
                                </span>

                                <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom hosts-modal-divider">
                                    @if($modalAvatarUrl)
                                        <img src="{{ $modalAvatarUrl }}"
                                             alt="{{ $displayName }}"
                                             width="44"
                                             height="44"
                                             class="hosts-avatar rounded-circle object-fit-cover flex-shrink-0">
                                    @else
                                        <span class="hosts-modal-avatar-fallback rounded-circle fw-bold flex-shrink-0"
                                              aria-hidden="true">
                                            {{ $initial }}
                                        </span>
                                    @endif

                                    <div class="overflow-hidden lh-sm">
                                        <span class="hosts-modal-name fw-bold text-truncate d-block" title="{{ $displayName }}">
                                            {{ $displayName }}
                                        </span>
                                        <span class="hosts-modal-id d-block">
                                            Host ID #{{ $host->id }}
                                        </span>
                                    </div>
                                </div>

                                <div class="d-flex flex-column gap-3">
                                    <div>
                                        <span class="hosts-field-label text-uppercase fw-bold d-block mb-1">
                                            Email Address
                                        </span>
                                        <span class="hosts-field-value text-truncate d-block" title="{{ $host->email }}">
                                            {{ $host->email }}
                                        </span>
                                    </div>

                                    <div>
                                        <span class="hosts-field-label text-uppercase fw-bold d-block mb-1">
                                            Phone Number
                                        </span>
                                        <span class="hosts-field-value d-block">
                                            {{ $profile->phone ?? 'Not provided' }}
                                        </span>
                                    </div>

                                    <div>
                                        <span class="hosts-field-label text-uppercase fw-bold d-block mb-1">
                                            Submitted On
                                        </span>
                                        <span class="hosts-field-value d-block">
                                            {{ optional($profile->created_at ?? $host->created_at)->format('M d, Y · h:i A') ?? '—' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Verification Documents Column -->
                    <div class="col-12 col-md-7">
                        <div class="hosts-modal-panel rounded-3 border p-3 bg-white h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="hosts-panel-eyebrow text-uppercase fw-bold">
                                        Verification Documents
                                    </span>
                                    <span class="hosts-status-pill is-pending rounded-pill fw-semibold">
                                        Pending Review
                                    </span>
                                </div>

                                <div class="d-flex flex-column gap-3">
                                    <!-- Government ID Document -->
                                    <div class="hosts-doc-box rounded-3 border p-3">
                                        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                                            <div class="overflow-hidden">
                                                <span class="hosts-doc-title fw-semibold d-block">
                                                    Government ID Document
                                                </span>
                                                <span class="hosts-doc-meta text-truncate d-block"
                                                      title="{{ $profile->id_number ?? 'No ID number provided' }}">
                                                    ID No: {{ $profile->id_number ?? 'Not provided' }}
                                                </span>
                                            </div>
                                            <span class="hosts-doc-tag rounded-2 fw-semibold flex-shrink-0">
                                                Primary ID
                                            </span>
                                        </div>

                                        @if($idDocUrl)
                                            <a href="{{ $idDocUrl }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn hosts-btn-outline btn-sm rounded-3 w-100 py-2 fw-semibold d-inline-flex align-items-center justify-content-center gap-2 text-decoration-none">
                                                <i class="bi bi-file-earmark-text"></i>
                                                <span>Open ID Document</span>
                                            </a>
                                        @else
                                            <div class="hosts-doc-missing rounded-2 text-center py-2 px-3 fw-medium">
                                                No ID document uploaded
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Selfie with ID -->
                                    <div class="hosts-doc-box rounded-3 border p-3">
                                        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                                            <div>
                                                <span class="hosts-doc-title fw-semibold d-block">
                                                    Selfie with Identity Card
                                                </span>
                                                <span class="hosts-doc-meta d-block">
                                                    Live facial match verification
                                                </span>
                                            </div>
                                            <span class="hosts-doc-tag rounded-2 fw-semibold flex-shrink-0">
                                                Liveness
                                            </span>
                                        </div>

                                        @if($selfieDocUrl)
                                            <a href="{{ $selfieDocUrl }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn hosts-btn-outline btn-sm rounded-3 w-100 py-2 fw-semibold d-inline-flex align-items-center justify-content-center gap-2 text-decoration-none">
                                                <i class="bi bi-person-bounding-box"></i>
                                                <span>Open Selfie Photo</span>
                                            </a>
                                        @else
                                            <div class="hosts-doc-missing rounded-2 text-center py-2 px-3 fw-medium">
                                                No selfie photo uploaded
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer hosts-modal-footer border-top py-3 px-4 d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2">
                <button type="button"
                        class="btn hosts-reset-btn btn-sm rounded-3 px-3 py-2 fw-semibold"
                        data-bs-dismiss="modal">
                    Close
                </button>

                <div class="d-flex align-items-center justify-content-end gap-2">
                    <form action="{{ route('admin.hosts.reject', $host->id) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit"
                                class="btn hosts-btn-reject btn-sm rounded-3 px-3 py-2 fw-semibold">
                            Reject Application
                        </button>
                    </form>

                    <form action="{{ route('admin.hosts.approve', $host->id) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit"
                                class="btn hosts-btn-primary btn-sm rounded-3 px-4 py-2 fw-semibold">
                            Approve Application
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>