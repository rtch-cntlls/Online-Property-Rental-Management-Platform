@extends('layouts.admin')
@section('title', 'Host Profile - Admin Panel')

@section('content')
<div class="">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.78rem;">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-primary text-decoration-none">Dashboard</a></li>
                {{-- <li class="breadcrumb-item">
                    @if(($host->hostProfile->status ?? '') === 'pending')
                        <a href="{{ route('admin.hosts.pending') }}" class="text-primary text-decoration-none">Hosts (Pending)</a>
                    @elseif(($host->hostProfile->status ?? '') === 'rejected')
                        <a href="{{ route('admin.hosts.rejected') }}" class="text-primary text-decoration-none">Hosts (Rejected)</a>
                    @else
                        <a href="{{ route('admin.hosts.approved') }}" class="text-primary text-decoration-none">Hosts</a>
                    @endif
                </li> --}}
                <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">{{ $host->name }}</li>
            </ol>
        </nav>
        <a href="{{ url()->previous() }}" class="btn btn-sm btn-light border px-3 d-inline-flex align-items-center gap-1.5" style="border-radius: 6px; height: 32px; font-size: 0.75rem; background: #ffffff;">
            <i class="bi bi-arrow-left text-secondary"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-xl-4 col-lg-5">
            <div class="card border-light-subtle shadow-sm mb-4" style="border-radius: 8px; background: #ffffff;">
                <div class="card-body text-center pt-5 px-4">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="{{ $host->avatar ? asset($host->avatar) : ($host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : asset('images/NewLogo.png')) }}" 
                             class="rounded-circle border border-light-subtle p-1 shadow-sm"
                             style="width: 110px; height: 110px; object-fit: cover;">
                        @if(($host->hostProfile->status ?? '') === 'approved')
                            <span class="position-absolute bottom-0 end-0 bg-success border border-white border-2 rounded-circle p-1.5" title="Approved Status" style="transform: translate(-5px, -5px);"></span>
                        @elseif(($host->hostProfile->status ?? '') === 'pending')
                            <span class="position-absolute bottom-0 end-0 bg-warning border border-white border-2 rounded-circle p-1.5" title="Pending Review" style="transform: translate(-5px, -5px);"></span>
                        @else
                            <span class="position-absolute bottom-0 end-0 bg-danger border border-white border-2 rounded-circle p-1.5" title="Rejected Status" style="transform: translate(-5px, -5px);"></span>
                        @endif
                    </div>
                    <h5 class="fw-bold text-dark mb-1" style="letter-spacing: -0.01em; font-size: 1.1rem;">{{ $host->name }}</h5>
                    <p class="text-muted mb-3.5" style="font-size: 0.75rem;"><i class="bi bi-envelope me-2"></i>{{ $host->email }}</p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="text-primary fw-medium px-2 py-1" style="background-color: rgba(223, 81, 46, 0.06); border-radius: 4px; font-size: 0.72rem;">
                            <i class="bi bi-house-door me-1"></i> {{ $host->properties_count ?? 0 }} Properties
                        </span>
                        <span class="text-secondary fw-medium px-2 py-1" style="background-color: #f1f5f9; border-radius: 4px; font-size: 0.72rem;">
                            <i class="bi bi-calendar-check me-1"></i> Joined {{ $host->created_at->format('M Y') }}
                        </span>
                    </div>

                    <div class="border-top border-light-subtle pt-3.5 text-start">
                        <h6 class="fw-semibold text-secondary text-uppercase mb-2.5" style="font-size: 0.65rem; letter-spacing: 0.04em;">Verification Documents</h6>
                        <div class="d-flex flex-column gap-1.5">
                            <a href="{{ $host->hostProfile->id_document ? asset($host->hostProfile->id_document) : '#' }}" target="_blank" class="btn btn-sm btn-light border text-start d-flex justify-content-between align-items-center px-2.5 py-2" style="border-radius: 6px; font-size: 0.75rem; background: #ffffff;">
                                <span class="text-dark fw-medium"><i class="bi bi-file-earmark-person me-2 text-primary"></i>ID Document</span>
                                <i class="bi bi-box-arrow-up-right text-muted" style="font-size: 0.68rem;"></i>
                            </a>
                            <a href="{{ $host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : '#' }}" target="_blank" class="btn btn-sm btn-light border text-start d-flex justify-content-between align-items-center px-2.5 py-2" style="border-radius: 6px; font-size: 0.75rem; background: #ffffff;">
                                <span class="text-dark fw-medium"><i class="bi bi-camera me-2 text-primary"></i>Selfie with ID</span>
                                <i class="bi bi-box-arrow-up-right text-muted" style="font-size: 0.68rem;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-light-subtle shadow-sm" style="border-radius: 8px; background: #ffffff;">
                <div class="card-header bg-white border-0 pt-3 pb-2 px-3">
                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.85rem;"><i class="bi bi-wallet2 me-2 text-primary"></i>Payout Configuration</h6>
                </div>
                <div class="card-body pt-1 pb-3 px-3" style="font-size: 0.75rem;">
                    <div class="p-2.5 border border-light-subtle rounded-3 bg-light-subtle text-secondary">
                        <div class="d-flex justify-content-between align-items-center mb-1.5">
                            <span>Method Type:</span>
                            <span class="fw-semibold text-dark text-uppercase">{{ $host->hostProfile->payout_method ?? 'Not Set' }}</span>
                        </div>
                        @if(($host->hostProfile->payout_method ?? '') == 'bank')
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span>Bank Name:</span>
                                <span class="fw-medium text-dark text-end">{{ $host->hostProfile->bank_name }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Account No:</span>
                                <span class="fw-medium text-dark font-monospace">{{ $host->hostProfile->bank_account_number }}</span>
                            </div>
                        @elseif(($host->hostProfile->payout_method ?? '') == 'gcash')
                            <div class="d-flex justify-content-between align-items-center">
                                <span>GCash Mobile No:</span>
                                <span class="fw-medium text-dark font-monospace">{{ $host->hostProfile->gcash_number }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card border-light-subtle shadow-sm mb-4" style="border-radius: 8px; background: #ffffff;">
                <div class="card-header bg-white border-0 pt-3 pb-1 px-3">
                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.88rem;">Personal Profile Data</h6>
                </div>
                <div class="card-body px-3 pb-3.5 pt-2" style="font-size: 0.78rem;">
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4">
                            <label class="text-secondary mb-0.5" style="font-size: 0.7rem;">Legal Profile Name</label>
                            <p class="fw-semibold text-dark mb-0">{{ $host->hostProfile->full_name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="text-secondary mb-0.5" style="font-size: 0.7rem;">Contact Number</label>
                            <p class="fw-semibold text-dark mb-0 font-monospace">{{ $host->hostProfile->phone ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="text-secondary mb-0.5" style="font-size: 0.7rem;">Declared Nationality</label>
                            <p class="fw-semibold text-dark mb-0">{{ $host->hostProfile->nationality ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="text-secondary mb-0.5" style="font-size: 0.7rem;">Date of Birth</label>
                            <p class="fw-semibold text-dark mb-0">{{ $host->hostProfile->birthday ?? '-' }}</p>
                        </div>
                        <div class="col-md-12 col-lg-8">
                            <label class="text-secondary mb-0.5" style="font-size: 0.7rem;">Permanent Account Address</label>
                            <p class="fw-semibold text-dark mb-0 text-truncate" title="{{ $host->hostProfile->address ?? '-' }}">{{ $host->hostProfile->address ?? '-' }}</p>
                        </div>
                        <div class="col-12 mt-3.5">
                            <label class="text-secondary mb-1" style="font-size: 0.7rem;">Public Bio Description</label>
                            <div class="p-3 border-start border-primary border-3 bg-light-subtle text-secondary fst-italic" style="border-radius: 0 6px 6px 0; font-size: 0.75rem; line-height: 1.45;">
                                "{{ $host->hostProfile->host_bio ?? 'No public biography details structured for this account listing profile.' }}"
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-light-subtle shadow-sm" style="border-radius: 8px; background: #ffffff;">
                <div class="card-header bg-white border-0 py-2.5 px-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.88rem;">Properties Listed</h6>
                    <span class="text-primary fw-medium px-2 py-0.5" style="background-color: rgba(223, 81, 46, 0.06); border-radius: 4px; font-size: 0.68rem;">
                        {{ $host->properties_count ?? 0 }} post
                    </span>
                </div>
                <div class="card-body p-0">
                    @if($properties->count())
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.78rem;">
                                <thead class="table-light text-secondary fw-semibold text-uppercase" style="background-color: #f8fafc; font-size: 0.65rem; letter-spacing: 0.03em;">
                                    <tr>
                                        <th class="ps-3 py-2.5" style="width: 45%;">Property Title</th>
                                        <th class="py-2.5" style="width: 30%;">Location Address</th>
                                        <th class="py-2.5" style="width: 12%;">Type Tag</th>
                                        <th class="pe-3 py-2.5 text-end" style="width: 13%;">Listing Date</th>
                                    </tr>
                                </thead>
                                <tbody style="color: #334155;">
                                    @foreach($properties as $property)
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td class="ps-3 py-2.5 fw-semibold text-dark text-truncate" style="max-width: 240px;">
                                                {{ $property->title }}
                                            </td>
                                            <td class="py-2.5 text-muted text-truncate" style="max-width: 200px;">
                                                <i class="bi bi-geo-alt me-1" style="font-size: 0.72rem;"></i>{{ $property->full_address }}
                                            </td>
                                            <td class="py-2.5">
                                                <span class="text-secondary px-1.5 py-0.5" style="background-color: #f1f5f9; border-radius: 4px; font-size: 0.72rem;">
                                                    {{ ucfirst($property->type) }}
                                                </span>
                                            </td>
                                            <td class="pe-3 py-2.5 text-end text-muted" style="font-size: 0.75rem;">
                                                {{ $property->created_at->format('M d, Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="px-3 py-2 border-top border-light-subtle pagination-sm-override">
                            {{ $properties->links('pagination::bootstrap-5') }}
                        </div>
                    @else
                        <div class="text-center py-5 px-3">
                            <i class="bi bi-house-dash text-muted mb-2 d-block" style="font-size: 1.5rem;"></i>
                            <div class="fw-medium text-dark" style="font-size: 0.82rem;">No properties listed</div>
                            <p class="text-muted mx-auto mb-0" style="max-width: 280px; font-size: 0.72rem;">This host user has not published or attached active properties to their portfolio structure yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection