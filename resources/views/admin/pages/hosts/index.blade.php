@extends('layouts.admin')
@section('title', 'Host Management')

@section('content')
@include('components.sweetAlert')

<div class="hm-container pe-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold m-0 tracking-tight hm-title">Hosts</h4>
                <span class="badge fw-semibold rounded-pill px-2 py-1 hm-badge-count">
                    {{ $hosts->total() }} total
                </span>
            </div>
            <p class="m-0 hm-subtitle">
                Manage host applications, verification documents, and active property accounts.
            </p>
        </div>

        <div class="d-flex align-items-center gap-3 bg-white p-1 rounded-3 hm-metric-bar">
            <div class="px-3 py-1 hm-metric-border">
                <div class="text-uppercase fw-bold hm-metric-label">Pending Review</div>
                <div class="fw-bold hm-metric-value">
                    {{ \App\Models\HostProfile::where('status', 'pending')->count() }}
                </div>
            </div>
            <div class="px-3 py-1">
                <div class="text-uppercase fw-bold hm-metric-label">Approved Hosts</div>
                <div class="fw-bold hm-metric-value">
                    {{ \App\Models\HostProfile::where('status', 'approved')->count() }}
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 rounded-3 mb-3 bg-white hm-card-shadow">
        <div class="card-body p-3">
            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center justify-content-between gap-3">
                
                <div class="d-flex align-items-center p-1 rounded-2 gap-1 overflow-x-auto hm-tab-bar">
                    @php $currentStatus = request('status'); @endphp
                    <a href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'))) }}" 
                       class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 hm-tab-item {{ !$currentStatus ? 'hm-tab-active' : '' }}">
                        All Statuses
                    </a>
                    <a href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'), ['status' => 'pending'])) }}" 
                       class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 hm-tab-item {{ $currentStatus === 'pending' ? 'hm-tab-active hm-text-pending' : '' }}">
                        <span class="d-inline-block rounded-circle me-1 hm-dot hm-dot-pending"></span>
                        Pending
                    </a>
                    <a href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'), ['status' => 'approved'])) }}" 
                       class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 hm-tab-item {{ $currentStatus === 'approved' ? 'hm-tab-active hm-text-approved' : '' }}">
                        <span class="d-inline-block rounded-circle me-1 hm-dot hm-dot-approved"></span>
                        Approved
                    </a>
                    <a href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'), ['status' => 'rejected'])) }}" 
                       class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 hm-tab-item {{ $currentStatus === 'rejected' ? 'hm-tab-active hm-text-rejected' : '' }}">
                        <span class="d-inline-block rounded-circle me-1 hm-dot hm-dot-rejected"></span>
                        Rejected
                    </a>
                </div>

                <form method="GET" action="{{ route('admin.hosts.index') }}" class="d-flex align-items-center gap-2">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif

                    <div class="input-group input-group-sm hm-search-box">
                        <span class="input-group-text bg-white border-end-0 ps-2 hm-search-icon">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               class="form-control border-start-0 ps-1 shadow-none hm-search-input" 
                               placeholder="Filter by name, email or ID...">
                    </div>

                    @if(request('search'))
                        <a href="{{ route('admin.hosts.index', request()->only('status')) }}" class="btn btn-sm bg-white hm-btn-icon" title="Clear search">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </form>

            </div>
        </div>
    </div>

    <div class="card border-0 rounded-3 bg-white overflow-hidden hm-card-shadow">
        <div class="card-body p-0">
            @if($hosts->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0 hm-table">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3 text-uppercase fw-bold">Host Profile</th>
                                <th class="py-3 text-uppercase fw-bold">Contact Details</th>
                                <th class="py-3 text-uppercase fw-bold">Application Status</th>
                                <th class="text-center py-3 text-uppercase fw-bold">Properties</th>
                                <th class="py-3 text-uppercase fw-bold">Applied Date</th>
                                <th class="pe-4 py-3 text-end text-uppercase fw-bold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hosts as $host)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="position-relative">
                                                <img src="{{ $host->avatar ? asset($host->avatar) : ($host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : asset('images/NewLogo.png')) }}"
                                                     class="rounded-circle border hm-avatar">
                                            </div>
                                            <div class="d-flex flex-column hm-col-host">
                                                <a href="{{ route('admin.hosts.show', $host->id) }}" class="fw-semibold text-decoration-none text-truncate hm-link-primary" title="{{ $host->name }}">
                                                    {{ $host->name }}
                                                </a>
                                                <span class="font-monospace hm-user-id">
                                                    usr_{{ $host->id }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex flex-column">
                                            <span class="fw-medium text-truncate hm-email" title="{{ $host->email }}">
                                                {{ $host->email }}
                                            </span>
                                            <span class="hm-phone">
                                                {{ $host->hostProfile->phone ?? 'No phone provided' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        @php
                                            $status = $host->hostProfile->status ?? 'pending';
                                            $badgeConfig = [
                                                'approved' => ['class' => 'hm-badge-approved', 'dot' => '#10b981', 'label' => 'Approved'],
                                                'pending'  => ['class' => 'hm-badge-pending', 'dot' => '#f59e0b', 'label' => 'Pending Review'],
                                                'rejected' => ['class' => 'hm-badge-rejected', 'dot' => '#f43f5e', 'label' => 'Rejected'],
                                            ];
                                            $cfg = $badgeConfig[$status] ?? ['class' => 'hm-badge-default', 'dot' => '#94a3b8', 'label' => ucfirst($status)];
                                        @endphp
                                        
                                        <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 hm-status-badge {{ $cfg['class'] }}">
                                            <span class="d-inline-block rounded-circle" style="width: 5px; height: 5px; background-color: {{ $cfg['dot'] }};"></span>
                                            {{ $cfg['label'] }}
                                        </span>
                                    </td>

                                    <td class="text-center py-3">
                                        <span class="badge rounded-2 px-2 py-1 font-monospace hm-prop-count">
                                            {{ $host->properties_count ?? 0 }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <span class="font-monospace hm-date">
                                            {{ $host->created_at->format('Y-m-d') }}
                                        </span>
                                    </td>
                                    <td class="pe-4 py-3 text-end">
                                        <div class="d-flex justify-content-end align-items-center gap-1">
                                            @if(($host->hostProfile->status ?? '') === 'pending')
                                                <button type="button" class="btn btn-sm fw-semibold px-2 py-1 hm-btn-approve" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#approveModal{{ $host->id }}">
                                                    Approve
                                                </button>
                                            @endif

                                            <a href="{{ route('admin.hosts.show', $host->id) }}" class="btn btn-sm bg-white fw-semibold px-2 py-1 hm-btn-details">
                                                View Details
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                @if(($host->hostProfile->status ?? '') === 'pending')
                                    @include('admin.pages.hosts.status', ['host' => $host])
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 bg-white">
                    <div class="py-4">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle hm-empty-icon-wrap">
                            <i class="bi bi-person-x hm-empty-icon"></i>
                        </div>
                        <h6 class="fw-bold mb-1 hm-empty-title">No matching hosts found</h6>
                        <p class="mx-auto mb-3 hm-empty-text">
                            We couldn't find any host records matching your active filter criteria or search query.
                        </p>
                        @if(request('status') || request('search'))
                            <a href="{{ route('admin.hosts.index') }}" class="btn btn-sm bg-white fw-semibold px-3 hm-btn-reset">
                                Reset all filters
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        @if($hosts->count() && $hosts->hasPages())
            <div class="card-footer bg-white px-4 py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 hm-pagination-footer">
                <div class="font-monospace hm-pagination-info">
                    Showing <span class="fw-semibold text-dark">{{ $hosts->firstItem() }}</span> to <span class="fw-semibold text-dark">{{ $hosts->lastItem() }}</span> of <span class="fw-semibold text-dark">{{ $hosts->total() }}</span> hosts
                </div>
                <div class="hm-pagination">
                    {!! $hosts->links('pagination::bootstrap-5') !!}
                </div>
            </div>
        @endif
    </div>
</div>

@endsection