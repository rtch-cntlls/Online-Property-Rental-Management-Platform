@extends('layouts.admin')
@section('title', 'Host Profile - Admin Panel')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-primary text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.hosts.approved') }}" class="text-primary text-decoration-none">Hosts</a></li>
                <li class="breadcrumb-item active fw-bold">{{ $host->name }}</li>
            </ol>
        </nav>
        <a href="{{ url()->previous() }}" class="btn btn-light border-0 shadow-sm rounded-pill px-3 mt-2 mt-md-0">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-body text-center pt-5">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="{{ $host->avatar ? asset($host->avatar) : ($host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : asset('images/default.png')) }}" 
                             class="rounded-circle border border-4 border-white shadow-sm"
                             style="width:120px; height:120px; object-fit:cover;">
                        <span class="position-absolute bottom-0 end-0 bg-success border border-white border-3 rounded-circle p-2" title="Active Host"></span>
                    </div>
                    <h4 class="fw-bold mb-1">{{ $host->name }}</h4>
                    <p class="text-muted small mb-3"><i class="bi bi-envelope me-1"></i>{{ $host->email }}</p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                            <i class="bi bi-house-door me-1"></i> {{ $host->properties_count ?? 0 }} Properties
                        </span>
                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                            <i class="bi bi-calendar-check me-1"></i> Joined {{ $host->created_at->format('M Y') }}
                        </span>
                    </div>

                    <div class="border-top pt-3 text-start px-2">
                        <h6 class="fw-bold small text-uppercase text-muted mb-3">Verification Documents</h6>
                        <div class="d-grid gap-2">
                            <a href="{{ $host->hostProfile->id_document ? asset($host->hostProfile->id_document) : '#' }}" target="_blank" class="btn btn-outline-light text-dark border btn-sm text-start d-flex justify-content-between align-items-center rounded-3 p-2">
                                <span><i class="bi bi-file-earmark-person me-2 text-primary"></i>ID Document</span>
                                <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                            <a href="{{ $host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : '#' }}" target="_blank" class="btn btn-outline-light text-dark border btn-sm text-start d-flex justify-content-between align-items-center rounded-3 p-2">
                                <span><i class="bi bi-camera me-2 text-primary"></i>Selfie with ID</span>
                                <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-wallet2 me-2 text-primary"></i> Payout Details</h6>
                </div>
                <div class="card-body pt-0 small">
                    <div class="bg-light rounded-3 p-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Method:</span>
                            <span class="fw-bold text-uppercase">{{ $host->hostProfile->payout_method ?? '-' }}</span>
                        </div>
                        @if($host->hostProfile->payout_method == 'bank')
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Bank:</span>
                                <span class="fw-semibold">{{ $host->hostProfile->bank_name }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Account:</span>
                                <span class="fw-semibold">{{ $host->hostProfile->bank_account_number }}</span>
                            </div>
                        @elseif($host->hostProfile->payout_method == 'gcash')
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">GCash No:</span>
                                <span class="fw-semibold">{{ $host->hostProfile->gcash_number }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex align-items-center">
                    <h5 class="fw-bold mb-0">Personal Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <label class="text-muted small d-block mb-1">Full Name</label>
                            <p class="fw-semibold mb-0">{{ $host->hostProfile->full_name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="text-muted small d-block mb-1">Phone Number</label>
                            <p class="fw-semibold mb-0">{{ $host->hostProfile->phone ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="text-muted small d-block mb-1">Nationality</label>
                            <p class="fw-semibold mb-0">{{ $host->hostProfile->nationality ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="text-muted small d-block mb-1">Birthday</label>
                            <p class="fw-semibold mb-0">{{ $host->hostProfile->birthday ?? '-' }}</p>
                        </div>
                        <div class="col-md-12 col-lg-8">
                            <label class="text-muted small d-block mb-1">Address</label>
                            <p class="fw-semibold mb-0">{{ $host->hostProfile->address ?? '-' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small d-block mb-1">Bio</label>
                            <div class="p-3 bg-light rounded-3 fst-italic shadow-sm border-start border-primary border-4">
                                "{{ $host->hostProfile->host_bio ?? 'No bio provided.' }}"
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Managed Properties</h5>
                    <span class="badge bg-primary rounded-pill px-3">{{ $host->properties_count ?? 0 }} Total</span>
                </div>
                <div class="card-body p-0">
                    @if($properties->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr class="small text-muted text-uppercase">
                                        <th class="ps-4">Property</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th class="pe-4 text-end">Date Listed</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($properties as $property)
                                        <tr>
                                            <td class="ps-4 fw-bold text-dark">{{ $property->title }}</td>
                                            <td><small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ Str::limit($property->full_address, 30) }}</small></td>
                                            <td><span class="badge bg-light text-dark border fw-normal">{{ $property->type }}</span></td>
                                            <td class="pe-4 text-end small">{{ $property->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="px-4 py-3">
                            {{ $properties->links('pagination::bootstrap-5') }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-house-exclamation fs-1 text-muted opacity-25"></i>
                            <p class="text-muted mt-2">No properties listed under this host.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection