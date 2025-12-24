@extends('layouts.admin')
@section('title', 'Host Profile - Admin Panel')
@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center mb-3 mb-md-0">
            <img src="{{ $host->avatar ? asset($host->avatar) 
                    : ($host->hostProfile->selfie_with_id 
                        ? asset($host->hostProfile->selfie_with_id) 
                        : asset('images/default.png'))}}" 
                alt="Host Image" class="rounded-circle shadow-sm me-4" style="width:120px; height:120px; object-fit:cover;">    
            <div>
                <h3 class="mb-1 text-primary">{{ $host->name }}</h3>
                <p class="mb-1 text-muted">{{ $host->email }}</p>
                <span class="badge rounded-pill 
                    @if($host->hostProfile->status == 'approved') bg-success 
                    @elseif($host->hostProfile->status == 'pending') bg-warning 
                    @else bg-danger @endif">
                    {{ ucfirst($host->hostProfile->status) }}
                </span>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-3">
            <div class="card shadow-sm text-center">
                <div class="card-body px-3 py-2">
                    <h6 class="text-muted mb-1">Total Properties</h6>
                    <h5 class="text-primary mb-0">{{ $host->properties_count ?? 0 }}</h5>
                </div>
            </div>
            <div class="card shadow-sm text-center">
                <div class="card-body px-3 py-2">
                    <h6 class="text-muted mb-1">Joined At</h6>
                    <p class="mb-0">{{ $host->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
    <hr>    
    <div class="card shadow-sm rounded mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 text-primary"><i class="bi bi-person me-2"></i>Personal Information</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <p><strong>Full Name:</strong> {{ $host->hostProfile->full_name ?? '-' }}</p>
                    <p><strong>Email:</strong> {{ $host->email }}</p>
                    <p><strong>Phone:</strong> {{ $host->hostProfile->phone ?? '-' }}</p>
                    <p><strong>Birthday:</strong> {{ $host->hostProfile->birthday ?? '-' }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Address:</strong> {{ $host->hostProfile->address ?? '-' }}</p>
                    <p><strong>Nationality:</strong> {{ $host->hostProfile->nationality ?? '-' }}</p>
                    <p><strong>ID Type:</strong> {{ $host->hostProfile->id_type ?? '-' }}</p>
                    <p><strong>ID Number:</strong> {{ $host->hostProfile->id_number ?? '-' }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Bio:</strong></p>
                    <p class="text-muted">{{ $host->hostProfile->host_bio ?? '-' }}</p>
                </div>
            </div>
            <div class="mt-3">
                <h6 class="text-primary"><i class="bi bi-folder2-open me-2"></i>Documents</h6>
                <div class="d-flex gap-2">
                    <a href="{{ $host->hostProfile->id_document ? asset($host->hostProfile->id_document) : '#' }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-file-earmark-text me-1"></i> ID Document
                    </a>
                    <a href="{{ $host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : '#' }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-card-image me-1"></i> Selfie with ID
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm rounded mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 text-primary"><i class="bi bi-wallet2 me-2"></i>Payout Information</h5>
        </div>
        <div class="card-body">
            <p><strong>Method:</strong> {{ ucfirst($host->hostProfile->payout_method ?? '-') }}</p>
            @if($host->hostProfile->payout_method == 'bank')
                <p><strong>Bank Name:</strong> {{ $host->hostProfile->bank_name ?? '-' }}</p>
                <p><strong>Account Number:</strong> {{ $host->hostProfile->bank_account_number ?? '-' }}</p>
            @elseif($host->hostProfile->payout_method == 'gcash')
                <p><strong>Gcash Number:</strong> {{ $host->hostProfile->gcash_number ?? '-' }}</p>
            @endif
        </div>
    </div>
    <div class="card shadow-sm rounded mb-5">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-primary"><i class="bi bi-list-ul me-2"></i>Properties Listed by {{ $host->name }}</h5>
            <span class="badge bg-primary">{{ $host->properties_count ?? 0 }} Total</span>
        </div>
        <div class="card-body p-0">
            @if($host->properties->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light text-uppercase small">
                            <tr>
                                <th>Title</th>
                                <th>Address</th>
                                <th>Type</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($host->properties as $property)
                                <tr>
                                    <td>{{ $property->title }}</td>
                                    <td>{{ $property->full_address }}</td>
                                    <td>{{ $property->type }}</td>
                                    <td>{{ $property->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-3 text-center text-muted">
                    This host has not listed any properties yet.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
