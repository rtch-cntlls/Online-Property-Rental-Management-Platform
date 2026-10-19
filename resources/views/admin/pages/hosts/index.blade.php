@extends('layouts.admin')
@section('title', 'Host Management')

@section('content')
@include('components.sweetAlert')

<div class="px-md-3 px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold m-0 text-dark text-uppercase">Property Host Management</h4>
                <span class="badge fw-semibold rounded-pill px-2 py-1 app-badge-count">
                    {{ $hosts->total() }} total
                </span>
            </div>
            <p class="m-0 text-secondary small">
                Manage host applications, verification documents, and active property accounts.
            </p>
        </div>
    </div>
    <hr>
    <x-cards :cards="$cards" />
    @include('admin.pages.hosts.includes.filter')

    <div class="card border-0 rounded-4 bg-white overflow-hidden shadow-sm">
        <div class="card-body p-0">
            @if($hosts->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0 app-table">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3 text-uppercase text-dark fw-bold">Host Profile</th>
                                <th class="py-3 text-uppercase text-dark fw-bold">Contact Details</th>
                                <th class="py-3 text-uppercase text-dark fw-bold d-none d-md-table-cell">Application Status</th>
                                <th class="text-center py-3 text-uppercase text-dark fw-bold d-none d-md-table-cell">Properties</th>
                                <th class="py-3 text-uppercase text-dark fw-bold d-none d-md-table-cell">Applied Date</th>
                                <th class="pe-4 py-3 text-end text-uppercase text-dark fw-bold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hosts as $host)
                                @php
                                    $status = $host->hostProfile->status ?? 'pending';
                                @endphp
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="position-relative">
                                                <img src="{{ $host->avatar ? asset($host->avatar) : ($host->hostProfile->selfie_with_id ? asset($host->hostProfile->selfie_with_id) : asset('images/NewLogo.png')) }}"
                                                    class="rounded-circle border app-avatar">
                                            </div>
                                            <div class="d-flex flex-column app-col-detail">
                                                <a href="{{ route('admin.hosts.show', $host->id) }}" class="fw-semibold text-decoration-none text-truncate app-link-primary" title="{{ $host->name }}" style="color: #543030;">
                                                    @php
                                                        $nameParts = explode(' ', trim($host->name), 2);
                                                    @endphp
                                                    <div>{{ $nameParts[0] }}</div>
                                                    @if(isset($nameParts[1]))
                                                        <div>{{ $nameParts[1] }}</div>
                                                    @endif
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex flex-column contact-details">
                                            <span class="fw-medium text-truncate app-email" title="{{ $host->email }}">
                                                {{ $host->email }}
                                            </span>
                                            <span class="app-subtext">
                                                {{ $host->hostProfile->phone ?? 'No phone provided' }}
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <td class="py-3 d-none d-md-table-cell">
                                        @php
                                            $badgeConfig = [
                                                'approved' => ['class' => 'app-badge-success', 'dot' => 'app-dot-success', 'label' => 'Approved'],
                                                'pending'  => ['class' => 'app-badge-warning', 'dot' => 'app-dot-warning', 'label' => 'Pending Review'],
                                                'rejected' => ['class' => 'app-badge-danger', 'dot' => 'app-dot-danger', 'label' => 'Rejected'],
                                            ];
                                            $cfg = $badgeConfig[$status] ?? ['class' => 'app-badge-default', 'dot' => 'app-dot-default', 'label' => ucfirst($status)];
                                        @endphp
                                        
                                        @if($status === 'approved')
                                            <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 app-status-badge" style="background-color: #f9f4f4; color: #543030; border-color: #d1b8b8 !important;">
                                                <span class="d-inline-block rounded-circle app-status-dot" style="width: 6px; height: 6px; background-color: #543030;"></span>
                                                {{ $cfg['label'] }}
                                            </span>
                                        @else
                                            <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 app-status-badge {{ $cfg['class'] }}">
                                                <span class="d-inline-block rounded-circle app-status-dot {{ $cfg['dot'] }}"></span>
                                                {{ $cfg['label'] }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center py-3 d-none d-md-table-cell">
                                        <span class="badge rounded-2 px-2 py-1 app-tag" style="background-color: #f8f9fa; color: #543030; border: 1px solid #e2e8f0;">
                                            {{ $host->properties_count ?? 0 }}
                                        </span>
                                    </td>

                                    <td class="py-3 d-none d-md-table-cell">
                                        <span class="fw-medium text-dark app-date">
                                            {{ $host->created_at->format('Y-m-d') }}
                                        </span>
                                    </td>

                                    <td class="pe-4 py-3 text-end">
                                        <div class="d-flex justify-content-end align-items-center gap-1">
                                            @if($status === 'pending')
                                                <button type="button" class="btn btn-sm fw-semibold px-4 rounded-3 m-0 text-white" 
                                                        style="background-color: #543030; border-color: #543030;"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#approveModal{{ $host->id }}">
                                                    Approve
                                                </button>
                                            @else
                                                <a href="{{ route('admin.hosts.show', $host->id) }}" class="btn btn-sm fw-semibold px-4 rounded-3 m-0 text-white" style="background-color: #543030; border-color: #543030;">
                                                    View Details
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                @if($status === 'pending')
                                    @include('admin.pages.hosts.status', ['host' => $host])
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 bg-white">
                    <div class="py-4">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle app-empty-icon-wrap" style="color: #543030;">
                            <i class="bi bi-person-x app-empty-icon"></i>
                        </div>
                        <h6 class="fw-bold mb-1 app-empty-title">No matching hosts found</h6>
                        <p class="mx-auto mb-3 app-empty-text">
                            We couldn't find any host records matching your active filter criteria or search query.
                        </p>
                        @if(request('status') || request('search'))
                            <a href="{{ route('admin.hosts.index') }}" class="btn btn-sm bg-white fw-semibold px-3 app-btn-reset border" style="color: #543030; border-color: #543030 !important;">
                                Reset all filters
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        @if($hosts->count() && $hosts->hasPages())
            <div class="card-footer">
                <div class="app-pagination">
                    {!! $hosts->links('pagination::bootstrap-5') !!}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection