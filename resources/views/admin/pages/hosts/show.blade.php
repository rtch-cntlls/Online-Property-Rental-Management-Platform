@extends('layouts.admin')
@section('title', 'Host Profile - Admin Panel')
@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 mb-md-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
                        <i class="bi bi-house me-1"></i> Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.hosts.approved') }}" class="text-decoration-none">
                        Hosts
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $host->name }}
                </li>
            </ol>
        </nav>
        <a href="{{ url()->previous() }}"
           class="btn btn-sm btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
            <div class="d-flex align-items-center gap-4">
                <div class="position-relative">
                    <img src="{{ $host->avatar ? asset($host->avatar) 
                        : ($host->hostProfile->selfie_with_id 
                            ? asset($host->hostProfile->selfie_with_id) 
                            : asset('images/default.png')) }}" 
                        class="rounded-circle border border-3 border-primary"
                        style="width:110px;height:110px;object-fit:cover;">
                </div>
                <div>
                    <h4 class="fw-bold mb-1">{{ $host->name }}</h4>
                    <p class="text-muted mb-1">{{ $host->email }}</p>
                </div>
            </div>
            <div class="d-flex gap-3">
                <div class="card border-0 shadow-sm rounded-3 text-center px-3 py-2">
                    <i class="bi bi-house-door fs-4 text-primary"></i>
                    <p class="small text-muted mb-1">Properties</p>
                    <h5 class="fw-bold mb-0">{{ $host->properties_count ?? 0 }}</h5>
                </div>
                <div class="card border-0 shadow-sm rounded-3 text-center px-3 py-2">
                    <i class="bi bi-calendar-event fs-4 text-primary"></i>
                    <p class="small text-muted mb-1">Joined</p>
                    <h6 class="fw-semibold mb-0">{{ $host->created_at->format('M d, Y') }}</h6>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 fw-semibold fs-5">
            <i class="bi bi-person me-2 text-primary"></i> Personal Information
        </div>
        <div class="card-body">
            <div class="row g-4 small">
                <div class="col-md-4">
                    <p><span class="text-muted">Full Name</span><br><strong>{{ $host->hostProfile->full_name ?? '-' }}</strong></p>
                    <p><span class="text-muted">Email</span><br><strong>{{ $host->email }}</strong></p>
                    <p><span class="text-muted">Phone</span><br><strong>{{ $host->hostProfile->phone ?? '-' }}</strong></p>
                </div>
                <div class="col-md-4">
                    <p><span class="text-muted">Address</span><br><strong>{{ $host->hostProfile->address ?? '-' }}</strong></p>
                    <p><span class="text-muted">Nationality</span><br><strong>{{ $host->hostProfile->nationality ?? '-' }}</strong></p>
                    <p><span class="text-muted">Birthday</span><br><strong>{{ $host->hostProfile->birthday ?? '-' }}</strong></p>
                </div>
                <div class="col-md-4">
                    <p class="text-muted mb-1">Bio</p>
                    <p class="fst-italic">{{ $host->hostProfile->host_bio ?? 'No bio provided.' }}</p>
                </div>
            </div>
            <hr>
            <div class="d-flex gap-2">
                <a href="{{ $host->hostProfile->id_document ? asset($host->hostProfile->id_document) : '#' }}"
                   target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                    <i class="bi bi-file-earmark-text me-1"></i> ID Document
                </a>
                <a href="{{ $host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : '#' }}"
                   target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                    <i class="bi bi-camera me-1"></i> Selfie with ID
                </a>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 fw-semibold fs-5">
            <i class="bi bi-wallet2 me-2 text-primary"></i> Payout Information
        </div>
        <div class="card-body small">
            <p><strong>Method:</strong> {{ ucfirst($host->hostProfile->payout_method ?? '-') }}</p>
            @if($host->hostProfile->payout_method == 'bank')
                <p><strong>Bank:</strong> {{ $host->hostProfile->bank_name }}</p>
                <p><strong>Account #:</strong> {{ $host->hostProfile->bank_account_number }}</p>
            @elseif($host->hostProfile->payout_method == 'gcash')
                <p><strong>GCash:</strong> {{ $host->hostProfile->gcash_number }}</p>
            @endif
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center fw-semibold fs-5">
            <span><i class="bi bi-list-ul me-2 text-primary"></i> Properties</span>
            <span class="badge bg-primary rounded-pill">{{ $host->properties_count ?? 0 }}</span>
        </div>
        <div class="card-body p-0">
            @if($properties->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Title</th>
                                <th>Address</th>
                                <th>Type</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($properties as $property)
                                <tr>
                                    <td class="fw-semibold">{{ $property->title }}</td>
                                    <td class="text-muted">{{ $property->full_address }}</td>
                                    <td>{{ $property->type }}</td>
                                    <td>{{ $property->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-3 mt-3">
                    {{ $properties->links('pagination::bootstrap-5') }}
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    No properties listed yet.
                </div>
            @endif
        </div>        
    </div>
</div>
@endsection
