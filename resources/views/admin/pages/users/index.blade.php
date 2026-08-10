@extends('layouts.admin')
@section('title', 'Users Management')

@section('content')
@include('components.sweetAlert')

<div class="container-fluid pe-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold m-0 tracking-tight app-title">Users Directory</h4>
                <span class="badge fw-semibold rounded-pill px-2 py-1 app-badge-count">
                    {{ $users->total() }} total
                </span>
            </div>
            <p class="m-0 app-subtitle">
                Manage platform-wide user accounts, roles, verification statuses, and authentication records.
            </p>
        </div>
    </div>
    @include('admin.pages.users.includes.filter')

    <div class="card border-0 rounded-3 bg-white overflow-hidden shadow-sm">
        <div class="card-body p-0">
            @if($users->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0 app-table">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3 text-uppercase fw-bold">User Profile</th>
                                <th class="py-3 text-uppercase fw-bold">Role</th>
                                <th class="py-3 text-uppercase fw-bold">Verification Status</th>
                                <th class="py-3 text-uppercase fw-bold">Authentication</th>
                                <th class="py-3 text-uppercase fw-bold">Joined Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="position-relative">
                                                @if($user->avatar)
                                                <img src="{{ $user->avatar ? ($user->google_id ? $user->avatar : asset('storage/' . $user->avatar)) : ($user->hostProfile && $user->hostProfile->selfie_with_id ? asset($user->hostProfile->selfie_with_id) : asset('images/NewLogo.png')) }}" 
                                                    alt=""  class="rounded-circle border app-avatar"  width="36" 
                                                    height="36"  style="object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center fw-bold app-avatar" style="width: 36px; height: 36px; font-size: 0.85rem;">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="d-flex flex-column app-col-detail">
                                                <span class="fw-semibold text-truncate text-dark" title="{{ $user->name }}">
                                                    {{ $user->name }}
                                                </span>
                                                <span class="font-monospace app-user-id text-muted" style="font-size: 0.75rem;">
                                                    usr_{{ $user->id }} &bull; {{ $user->email }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge rounded-pill px-2 py-1 text-capitalize {{ $user->role === 'host' ? 'app-badge-success' : 'app-badge-default' }}">
                                            {{ $user->role }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        @if($user->is_verified)
                                            <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 app-status-badge app-badge-success">
                                                <span class="d-inline-block rounded-circle app-status-dot app-dot-success"></span>
                                                Verified
                                            </span>
                                        @else
                                            <span class="badge border rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 app-status-badge app-badge-warning">
                                                <span class="d-inline-block rounded-circle app-status-dot app-dot-warning"></span>
                                                Unverified
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        @if($user->google_id)
                                            <span class="badge rounded-2 px-2 py-1 font-monospace app-tag bg-light text-danger">
                                                <i class="fab fa-google me-1"></i> Google
                                            </span>
                                        @else
                                            <span class="badge rounded-2 px-2 py-1 font-monospace app-tag bg-light text-secondary">
                                                Standard
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <span class="font-monospace app-date">
                                            {{ $user->created_at->format('Y-m-d') }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 bg-white">
                    <div class="py-4">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle app-empty-icon-wrap">
                            <i class="bi bi-people app-empty-icon"></i>
                        </div>
                        <h6 class="fw-bold mb-1 app-empty-title">No matching users found</h6>
                        <p class="mx-auto mb-3 app-empty-text">
                            We couldn't find any user records matching your active filter criteria or search query.
                        </p>
                        @if(request('role') || request('search'))
                            <a href="{{ route('admin.users.index') }}" class="btn btn-sm bg-white fw-semibold px-3 app-btn-reset">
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
                    {!! $users->links('pagination::bootstrap-5') !!}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection