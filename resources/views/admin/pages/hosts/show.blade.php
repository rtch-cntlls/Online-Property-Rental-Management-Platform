@extends('layouts.admin')
@section('title', $host->name . ' - Host Profile')

@section('content')
<div class="container-fluid px-3 px-md-4 py-2">
    <div class="mb-3">
        <a href="{{ url()->previous() }}" class="btn py-1 btn-sm">
            <i class="bi bi-arrow-left"></i> Return to Directory
        </a>
    </div>

    <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden mb-4">
        <div style="height: 100px; background: linear-gradient(135deg, #947575 0%, #947575 100%);"></div>
        <div class="card-body position-relative pt-0 px-4 pb-4">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-end justify-content-between gap-3" style="margin-top: -45px;">
                <div class="d-flex align-items-end gap-3">
                    @if($host->avatar)
                        <img src="{{ $host->google_id ? $host->avatar : $host->avatar }}" 
                            class="rounded-circle border border-4 border-white shadow bg-white" 
                            width="100" height="80" style="object-fit: cover;">
                    @else
                        <div class="rounded-circle border border-4 border-white shadow text-white d-flex align-items-center justify-content-center fw-bold" style="width: 100px; height: 80px; font-size: 2rem; background-color: #543030;">
                            {{ strtoupper(substr($host->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="mb-1">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h4 class="fw-bold text-white mb-0">{{ $host->name }}</h4>
                            @php
                                $status = strtolower($host->hostProfile->status ?? 'pending');
                                $statusConfig = match($status) {
                                    'approved' => ['bg' => 'bg-success-subtle text-success', 'label' => 'Approved'],
                                    'rejected' => ['bg' => 'bg-danger-subtle text-danger', 'label' => 'Rejected'],
                                    default    => ['bg' => 'bg-warning-subtle text-warning-emphasis', 'label' => 'Pending Review']
                                };
                            @endphp
                            <span class="badge {{ $statusConfig['bg'] }} px-2.5 py-1 rounded-pill fw-medium" style="font-size: 0.7rem;">
                                {{ $statusConfig['label'] }}
                            </span>
                        </div>
                        <span class="text-secondary small"><i class="bi bi-envelope me-1"></i>{{ $host->email }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 bg-light border rounded-3 px-3 py-2 w-100 w-md-auto justify-content-around justify-content-md-start">
                    <div>
                        <span class="d-block text-secondary text-uppercase fw-bold" style="font-size: 0.65rem;">Properties</span>
                        <span class="fw-bold text-dark fs-6">{{ $host->properties_count ?? 0 }}</span>
                    </div>
                    <div class="vr text-secondary opacity-25"></div>
                    <div>
                        <span class="d-block text-secondary text-uppercase fw-bold" style="font-size: 0.65rem;">Member Since</span>
                        <span class="fw-semibold text-dark small font-monospace">{{ $host->created_at->format('M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card border rounded-4 shadow-sm bg-white mb-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-person-badge text-secondary"></i> Personal Bio & Information
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6 col-lg-3">
                            <span class="d-block text-secondary text-uppercase fw-bold mb-1" style="font-size: 0.68rem;">Full Legal Name</span>
                            <span class="fw-semibold text-dark small">{{ $host->hostProfile?->full_name ?? $host->name }}</span>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <span class="d-block text-secondary text-uppercase fw-bold mb-1" style="font-size: 0.68rem;">Contact Number</span>
                            <span class="fw-semibold text-dark small font-monospace">{{ $host->hostProfile?->phone ?? 'Not provided' }}</span>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <span class="d-block text-secondary text-uppercase fw-bold mb-1" style="font-size: 0.68rem;">Nationality</span>
                            <span class="fw-semibold text-dark small">{{ $host->hostProfile?->nationality ?? 'Not specified' }}</span>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <span class="d-block text-secondary text-uppercase fw-bold mb-1" style="font-size: 0.68rem;">Date of Birth</span>
                            <span class="fw-semibold text-dark small">{{ $host->hostProfile?->birthday ? \Carbon\Carbon::parse($host->hostProfile->birthday)->format('M d, Y') : 'Not provided' }}</span>
                        </div>
                        <div class="col-12">
                            <span class="d-block text-secondary text-uppercase fw-bold mb-1" style="font-size: 0.68rem;">Permanent Address</span>
                            <span class="fw-semibold text-dark small">{{ $host->hostProfile?->address ?? 'Not provided' }}</span>
                        </div>
                    </div>

                    <div class="bg-light border-0 rounded-3 p-3">
                        <span class="d-block text-uppercase fw-bold text-secondary mb-1" style="font-size: 0.68rem;">Public Biography</span>
                        <p class="text-secondary small mb-0 fst-italic">
                            "{{ $host->hostProfile?->host_bio ?: 'No host biography available for this account.' }}"
                        </p>
                    </div>
                </div>
            </div>

            
        </div>

        <div class="col-xl-4">
            <div class="card border rounded-4 shadow-sm bg-white mb-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-secondary"></i> Verification Documents
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ $host->hostProfile?->id_document ? asset($host->hostProfile->id_document) : '#' }}" 
                           target="_blank" 
                           class="btn btn-sm btn-light border text-start d-flex justify-content-between align-items-center px-3 py-2.5 text-decoration-none text-dark rounded-3">
                            <span class="small fw-medium d-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-person text-secondary fs-6"></i> Government ID Card
                            </span>
                            <i class="bi bi-box-arrow-up-right text-secondary" style="font-size: 0.75rem;"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border rounded-4 shadow-sm bg-white">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-wallet2 text-secondary"></i> Payout Settings
                    </h6>
                </div>
                <div class="card-body p-4">
                    @php $payoutMethod = strtolower($host->hostProfile?->payout_method ?? ''); @endphp
                    
                    @if($payoutMethod === 'bank')
                        <div class="d-flex flex-column gap-2.5">
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                                <span class="text-secondary small">Gateway</span>
                                <span class="badge bg-light text-dark border font-monospace text-uppercase" style="font-size: 0.65rem;">Bank Transfer</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                                <span class="text-secondary small">Institution</span>
                                <span class="fw-semibold text-dark small">{{ $host->hostProfile->bank_name ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-secondary small">Account Number</span>
                                <span class="fw-semibold text-dark font-monospace small">{{ $host->hostProfile->bank_account_number ?? '-' }}</span>
                            </div>
                        </div>
                    @elseif($payoutMethod === 'gcash')
                        <div class="d-flex flex-column gap-2.5">
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                                <span class="text-secondary small">Gateway</span>
                                <span class="badge bg-light text-dark border font-monospace text-uppercase" style="font-size: 0.65rem;">GCash</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-secondary small">Mobile Number</span>
                                <span class="fw-semibold text-dark font-monospace small">{{ $host->hostProfile->gcash_number ?? '-' }}</span>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-credit-card-2-front text-secondary fs-4 d-block mb-1"></i>
                            <span class="text-secondary small">No payout gateway linked.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="card border rounded-4 shadow-sm bg-white overflow-hidden">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-houses text-secondary"></i> Property Portfolio
                    </h6>
                    <span class="badge bg-light text-secondary border fw-medium px-2.5 py-1 rounded-pill" style="font-size: 0.7rem;">
                        {{ $host->properties_count ?? 0 }} Listings
                    </span>
                </div>
                <div class="card-body p-0">
                    @if(isset($properties) && $properties->count())
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light text-uppercase" style="font-size: 0.7rem;">
                                    <tr>
                                        <th class="ps-4 py-3 text-secondary fw-bold" style="width: 45%;">Property Title</th>
                                        <th class="py-3 text-secondary fw-bold" style="width: 30%;">Location</th>
                                        <th class="py-3 text-secondary fw-bold" style="width: 12%;">Type</th>
                                        <th class="pe-4 py-3 text-end text-secondary fw-bold" style="width: 13%;">Listed Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($properties as $property)
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <span class="fw-semibold text-dark text-truncate d-block small" style="max-width: 240px;" title="{{ $property->title }}">
                                                    {{ $property->title }}
                                                </span>
                                            </td>
                                            <td class="py-3">
                                                <span class="text-secondary text-truncate d-block small" style="max-width: 200px;" title="{{ $property->full_address }}">
                                                    <i class="bi bi-geo-alt me-1 text-secondary"></i>{{ $property->full_address }}
                                                </span>
                                            </td>
                                            <td class="py-3">
                                                <span class="badge bg-light text-dark border text-uppercase font-monospace" style="font-size: 0.65rem;">
                                                    {{ $property->type }}
                                                </span>
                                            </td>
                                            <td class="pe-4 py-3 text-end font-monospace text-secondary small">
                                                {{ $property->created_at->format('M d, Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($properties->hasPages())
                            <div class="card-footer bg-white px-4 py-3 border-0">
                                {{ $properties->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-house-slash text-secondary fs-3 d-block mb-2"></i>
                            <h6 class="fw-bold text-dark mb-1 small">No properties indexed</h6>
                            <p class="text-secondary small mb-0">This host has not published any property units yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection