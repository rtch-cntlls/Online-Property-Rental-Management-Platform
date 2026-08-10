@extends('layouts.admin')
@section('title', $host->name . ' - Host Profile')
@section('content')
<div class="ontainer-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 app-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none app-breadcrumb-link">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.hosts.index') }}" class="text-decoration-none app-breadcrumb-link">Hosts</a></li>
                <li class="breadcrumb-item active fw-semibold app-breadcrumb-active" aria-current="page">{{ $host->name }}</li>
            </ol>
        </nav>

        <a href="{{ url()->previous() }}" class="btn btn-sm d-inline-flex align-items-center gap-2 app-btn-back">
            <i class="bi bi-arrow-left"></i> Back to Hosts
        </a>
    </div>

    <div class="row g-4">
        <div class="col-xl-4 col-lg-5">
            <div class="card app-card mb-4">
                <div class="card-body text-center pt-5 px-4 pb-4">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="{{ $host->avatar ? asset($host->avatar) : ($host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : asset('images/NewLogo.png')) }}" 
                             class="rounded-circle border p-1 shadow-sm app-avatar-lg">
                        
                        @php
                            $status = $host->hostProfile->status ?? 'pending';
                            $statusColor = match($status) {
                                'approved' => 'bg-success',
                                'pending'  => 'bg-warning',
                                'rejected' => 'bg-danger',
                                default    => 'bg-secondary'
                            };
                        @endphp
                        <span class="position-absolute bottom-0 end-0 border border-white border-2 rounded-circle app-status-indicator {{ $statusColor }}" 
                              title="{{ ucfirst($status) }} Status"></span>
                    </div>

                    <h5 class="fw-bold mb-1 app-profile-name">{{ $host->name }}</h5>
                    <p class="mb-3 app-profile-email">
                        <i class="bi bi-envelope me-1 text-secondary"></i>{{ $host->email }}
                    </p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="app-chip app-chip-primary">
                            <i class="bi bi-house-door me-1"></i> {{ $host->properties_count ?? 0 }} Properties
                        </span>
                        <span class="app-chip app-chip-neutral">
                            <i class="bi bi-calendar-check me-1"></i> Joined {{ $host->created_at->format('M Y') }}
                        </span>
                    </div>

                    <div class="border-top pt-4 text-start">
                        <h6 class="fw-bold text-uppercase mb-3 app-section-label">Verification Documents</h6>
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ $host->hostProfile->id_document ? asset($host->hostProfile->id_document) : '#' }}" 
                               target="_blank" 
                               class="btn btn-sm text-start d-flex justify-content-between align-items-center px-3 py-2 app-doc-btn">
                                <span class="fw-medium"><i class="bi bi-file-earmark-person me-2 text-primary"></i>Government ID Document</span>
                                <i class="bi bi-box-arrow-up-right text-muted" style="font-size: 0.7rem;"></i>
                            </a>
                            <a href="{{ $host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : '#' }}" 
                               target="_blank" 
                               class="btn btn-sm text-start d-flex justify-content-between align-items-center px-3 py-2 app-doc-btn">
                                <span class="fw-medium"><i class="bi bi-camera me-2 text-primary"></i>Selfie with ID</span>
                                <i class="bi bi-box-arrow-up-right text-muted" style="font-size: 0.7rem;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card app-card">
                <div class="card-header app-card-header d-flex align-items-center gap-2">
                    <i class="bi bi-wallet2 text-primary"></i>
                    <h6 class="fw-bold mb-0 app-card-title">Payout Configuration</h6>
                </div>
                <div class="card-body p-3">
                    <div class="p-3 app-payout-box">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="app-data-label">Payment Gateway:</span>
                            <span class="fw-bold text-dark text-uppercase font-monospace" style="font-size: 0.75rem;">
                                {{ $host->hostProfile->payout_method ?? 'Not Configured' }}
                            </span>
                        </div>

                        @if(($host->hostProfile->payout_method ?? '') == 'bank')
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="app-data-label">Bank Institution:</span>
                                <span class="fw-semibold text-dark text-end" style="font-size: 0.78rem;">{{ $host->hostProfile->bank_name }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="app-data-label">Account Identifier:</span>
                                <span class="fw-semibold text-dark font-monospace" style="font-size: 0.78rem;">{{ $host->hostProfile->bank_account_number }}</span>
                            </div>
                        @elseif(($host->hostProfile->payout_method ?? '') == 'gcash')
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="app-data-label">GCash Mobile Number:</span>
                                <span class="fw-semibold text-dark font-monospace" style="font-size: 0.78rem;">{{ $host->hostProfile->gcash_number }}</span>
                            </div>
                        @else
                            <div class="text-muted text-center py-1" style="font-size: 0.74rem;">
                                No payout accounts attached to this profile.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card app-card mb-4">
                <div class="card-header app-card-header">
                    <h6 class="fw-bold mb-0 app-card-title">Personal Profile Information</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4">
                            <label class="d-block text-uppercase mb-1 app-section-label">Legal Name</label>
                            <p class="fw-semibold mb-0 app-data-value">{{ $host->hostProfile->full_name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="d-block text-uppercase mb-1 app-section-label">Contact Number</label>
                            <p class="fw-semibold mb-0 font-monospace app-data-value">{{ $host->hostProfile->phone ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="d-block text-uppercase mb-1 app-section-label">Declared Nationality</label>
                            <p class="fw-semibold mb-0 app-data-value">{{ $host->hostProfile->nationality ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label class="d-block text-uppercase mb-1 app-section-label">Date of Birth</label>
                            <p class="fw-semibold mb-0 app-data-value">{{ $host->hostProfile->birthday ?? '-' }}</p>
                        </div>
                        <div class="col-md-12 col-lg-8">
                            <label class="d-block text-uppercase mb-1 app-section-label">Permanent Billing Address</label>
                            <p class="fw-semibold mb-0 text-truncate app-data-value" title="{{ $host->hostProfile->address ?? '-' }}">
                                {{ $host->hostProfile->address ?? '-' }}
                            </p>
                        </div>
                        <div class="col-12 mt-4">
                            <label class="d-block text-uppercase mb-1 app-section-label">Public Biography Details</label>
                            <div class="p-3 border-start border-primary border-3 app-bio-box fst-italic">
                                "{{ $host->hostProfile->host_bio ?? 'No public biography structured for this account listing profile.' }}"
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card app-card">
                <div class="card-header app-card-header d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 app-card-title">Listed Properties</h6>
                    <span class="badge rounded-pill app-tag">
                        {{ $host->properties_count ?? 0 }} total listings
                    </span>
                </div>
                <div class="card-body p-0">
                    @if($properties->count())
                        <div class="table-responsive">
                            <table class="table align-middle mb-0 app-table">
                                <thead>
                                    <tr>
                                        <th class="ps-4 py-3 text-uppercase fw-bold" style="width: 40%;">Property Title</th>
                                        <th class="py-3 text-uppercase fw-bold" style="width: 30%;">Location Address</th>
                                        <th class="py-3 text-uppercase fw-bold" style="width: 15%;">Type Tag</th>
                                        <th class="pe-4 py-3 text-end text-uppercase fw-bold" style="width: 15%;">Listing Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($properties as $property)
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <span class="fw-semibold text-dark text-truncate d-block app-table-title" title="{{ $property->title }}">
                                                    {{ $property->title }}
                                                </span>
                                            </td>
                                            <td class="py-3">
                                                <span class="text-muted text-truncate d-block app-table-address" title="{{ $property->full_address }}">
                                                    <i class="bi bi-geo-alt me-1"></i>{{ $property->full_address }}
                                                </span>
                                            </td>
                                            <td class="py-3">
                                                <span class="badge rounded-2 px-2 py-1 font-monospace app-tag text-uppercase">
                                                    {{ $property->type }}
                                                </span>
                                            </td>
                                            <td class="pe-4 py-3 text-end font-monospace app-subtext">
                                                {{ $property->created_at->format('M d, Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white px-4 py-3 border-top app-pagination-footer">
                            <div class="app-pagination">
                                {{ $properties->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5 bg-white">
                            <div class="py-3">
                                <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle app-empty-icon-wrap">
                                    <i class="bi bi-house-dash app-empty-icon"></i>
                                </div>
                                <h6 class="fw-bold mb-1 app-empty-title">No properties listed</h6>
                                <p class="mx-auto mb-0 app-empty-text">
                                    This host user has not published or attached active properties to their portfolio structure yet.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection