@extends('layouts.admin')
@section('title', 'Users Management')

@section('content')
@include('components.sweetAlert')

<div class="px-md-3 px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold m-0 text-dark text-uppercase">Users Directory</h5>
                <span class="badge fw-semibold rounded-pill px-2 py-1 app-badge-count">
                    {{ $users->total() }} total
                </span>
            </div>
           <p class="m-0 text-secondary small">
                Manage platform-wide user accounts, roles, verification statuses, and authentication records.
            </p>
        </div>
    </div><hr>
    @include('admin.pages.users.includes.filter')

    <div class="card border-0 rounded-4 bg-white overflow-hidden shadow-sm">
        <div class="card-body p-0">
            @if($users->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0 app-table">
                        <thead>
                            <tr>
                                <th class="ps-3 ps-md-4 py-3 text-uppercase text-dark fw-bold">User Profile</th>
                                <th class="py-3 text-uppercase text-dark fw-bold">Role</th>
                                <th class="py-3 text-uppercase text-dark fw-bold text-dark d-none d-md-table-cell">Verification Status</th>
                                <th class="py-3 text-uppercase text-dark fw-bold d-none d-md-table-cell">Authentication</th>
                                <th class="py-3 text-uppercase text-dark fw-bold d-none d-md-table-cell">Joined Date</th>
                                <th class="pe-3 pe-md-4 py-3 text-end text-uppercase text-dark fw-bold d-md-none">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td class="ps-3 ps-md-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="position-relative flex-shrink-0">
                                                @if($user->avatar)
                                                    <img src="{{ $user->avatar ? ($user->google_id ? $user->avatar : asset('storage/' . $user->avatar)) : ($user->hostProfile && $user->hostProfile->selfie_with_id ? asset($user->hostProfile->selfie_with_id) : asset('images/NewLogo.png')) }}" 
                                                        alt="" class="rounded-circle border app-avatar" width="36" height="36" style="object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold app-avatar" style="width: 36px; height: 36px; font-size: 0.85rem; background-color: #543030;">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="d-flex flex-column app-col-detail">
                                                <a href="{{ route('admin.hosts.show', $user->id) }}" class="fw-semibold text-decoration-none text-truncate app-link-primary" title="{{ $user->name }}" style="color: #543030;">
                                                    @php
                                                        $nameParts = explode(' ', trim($user->name), 2);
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
                                        <span class="badge px-2 py-1 text-capitalize" style="{{ $user->role === 'host' ? 'background-color: #543030; color: #ffffff;' : 'background-color: #f8f9fa; color: #3d2222; border: 1px solid #e2e8f0;' }}">
                                            {{ $user->role }} Account
                                        </span>
                                    </td>

                                    <td class="py-3 d-none d-md-table-cell">
                                        @if($user->is_verified)
                                            <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 app-status-badge" style="background-color: #f9f4f4; color: #543030; border-color: #d1b8b8 !important;">
                                                <span class="d-inline-block rounded-circle app-status-dot" style="width: 6px; height: 6px; background-color: #543030;"></span>
                                                Verified
                                            </span>
                                        @else
                                            <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 app-status-badge app-badge-warning">
                                                <span class="d-inline-block rounded-circle app-status-dot app-dot-warning"></span>
                                                Unverified
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 d-none d-md-table-cell">
                                        @if($user->google_id)
                                            <span class="badge rounded-2 px-2 py-1 app-tag bg-light text-danger">
                                                <i class="fab fa-google me-1"></i> Google
                                            </span>
                                        @else
                                            <span class="badge rounded-2 px-2 py-1 app-tag bg-light text-secondary">
                                                Standard
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 d-none d-md-table-cell">
                                        <span class="app-date">
                                            {{ $user->created_at->format('Y-m-d') }}
                                        </span>
                                    </td>

                                    <td class="pe-3 py-3 text-end d-md-none">
                                        <button class="btn btn-sm py-1 px-2 text-nowrap text-white" 
                                                style="background-color: #543030; border-color: #543030;"
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#user-details-{{ $user->id }}" 
                                                aria-expanded="false" 
                                                aria-controls="user-details-{{ $user->id }}">
                                            View Details
                                        </button>
                                    </td>
                                </tr>

                                <tr class="d-md-none border-0">
                                    <td colspan="3" class="p-0 border-0">
                                        <div class="collapse" id="user-details-{{ $user->id }}">
                                            <div class="p-3 bg-white border-top border-bottom">
                                                <div class="row g-2 fs-7">
                                                    <div class="col-6">
                                                        <span class="text-muted d-block small fw-bold text-uppercase head-title">Verification</span>
                                                        @if($user->is_verified)
                                                            <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 app-status-badge" style="background-color: #f9f4f4; color: #543030; border-color: #d1b8b8 !important;">
                                                                <span class="d-inline-block rounded-circle app-status-dot" style="width: 6px; height: 6px; background-color: #543030;"></span>
                                                                Verified
                                                            </span>
                                                        @else
                                                            <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 app-status-badge app-badge-warning">
                                                                <span class="d-inline-block rounded-circle app-status-dot app-dot-warning"></span>
                                                                Unverified
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-6">
                                                        <span class="text-muted d-block small fw-bold text-uppercase head-title">Auth Method</span>
                                                        @if($user->google_id)
                                                            <span class="badge rounded-2 px-2 py-1 app-tag bg-white text-danger border">
                                                                <i class="fab fa-google me-1"></i> Google
                                                            </span>
                                                        @else
                                                            <span class="badge rounded-2 px-2 py-1 app-tag bg-white text-secondary border">
                                                                Standard
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-6 mt-2">
                                                        <span class="text-muted d-block small fw-bold text-uppercase head-title">Joined Date</span>
                                                        <span class="small text-dark date">
                                                            {{ $user->created_at->format('Y-m-d') }}
                                                        </span>
                                                    </div>
                                                    <div class="col-6 mt-1">
                                                        <span class="text-muted d-block small fw-bold text-uppercase head-title">User ID & Email</span>
                                                        <span class="text-dark small email">
                                                            {{ $user->email }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 bg-white">
                    <div class="py-4">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle app-empty-icon-wrap" style="color: #543030;">
                            <i class="bi bi-people app-empty-icon"></i>
                        </div>
                        <h6 class="fw-bold mb-1 app-empty-title">No matching users found</h6>
                        <p class="mx-auto mb-3 app-empty-text">
                            We couldn't find any user records matching your active filter criteria or search query.
                        </p>
                        @if(request('role') || request('search'))
                            <a href="{{ route('admin.users.index') }}" class="btn btn-sm bg-white fw-semibold px-3 app-btn-reset border" style="color: #543030; border-color: #543030 !important;">
                                Reset all filters
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        @if($users->count() && $users->hasPages())
            <div class="card-footer">
                <div class="app-pagination">
                    {!! $hosts->links('pagination::bootstrap-5') ?? $users->links('pagination::bootstrap-5') !!}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection