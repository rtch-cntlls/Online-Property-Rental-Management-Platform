@extends('layouts.admin')

@section('title', 'Users Management')
@section('page_heading', 'Users Directory')
@section('content')
@include('components.sweetAlert')

@php
    $totalCount = method_exists($users, 'total') ? $users->total() : $users->count();
    $currentRole = $activeRole ?? request('role');
    $currentSearch = $searchQuery ?? request('search', '');

    $exportParams = array_filter([
        'search' => $currentSearch !== '' ? $currentSearch : null,
        'role'   => $currentRole ?: null,
        'sort'   => ($currentSort ?? 'newest') !== 'newest' ? $currentSort : null,
    ]);
@endphp

<div class="users-page">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-end justify-content-between gap-3 pb-3 mb-4 border-bottom dash-header">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h2 class="dash-heading fw-bold mb-0">
                    Users Directory
                </h2>
                <span class="users-count-pill rounded-pill fw-semibold">
                    {{ number_format($totalCount) }} {{ \Illuminate\Support\Str::plural('Account', (int) $totalCount) }}
                </span>
            </div>
            <p class="dash-subtitle mb-0">
                Manage platform user accounts, role assignments, verification status, and sign-in methods.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <a href="{{ route('admin.users.export.csv', $exportParams) }}"
            class="btn users-export-btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-1">
                <i class="bi bi-filetype-csv"></i>
                <span>Export CSV</span>
            </a>

            <a href="{{ route('admin.users.export.pdf', $exportParams) }}"
            class="btn users-export-btn btn-sm is-primary rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-1">
                <i class="bi bi-filetype-pdf"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- Search & Role Filter -->
    @include('admin.pages.users.includes.filter')

    <!-- Users Table Card -->
    <div class="users-table-card shadow-sm rounded-3 bg-white border-0 overflow-hidden">
        @if($users->count())
            <div class="table-responsive">
                <table class="table align-middle mb-0 users-table">
                    <thead>
                        <tr>
                            <th class="ps-3 ps-md-4 py-3 text-uppercase">User Profile</th>
                            <th class="py-3 text-uppercase">Role</th>
                            <th class="py-3 text-uppercase d-none d-md-table-cell">Verification</th>
                            <th class="py-3 text-uppercase d-none d-lg-table-cell">Authentication</th>
                            <th class="py-3 text-uppercase d-none d-lg-table-cell">Joined</th>
                            <th class="pe-3 pe-md-4 py-3 text-end text-uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            @php
                                $initial = strtoupper(substr((string) ($user->name ?? 'U'), 0, 1));
                                $avatarRaw = $user->avatar ?? null;
                                $avatarUrl = $avatarRaw
                                    ? (\Illuminate\Support\Str::startsWith($avatarRaw, ['http://', 'https://'])
                                        ? $avatarRaw
                                        : asset('storage/' . ltrim($avatarRaw, '/')))
                                    : null;
                                $isHost = ($user->role ?? 'user') === 'host';
                                $isVerified = (bool) ($user->is_verified ?? false);
                            @endphp

                            <tr class="users-row">
                                <td class="ps-3 ps-md-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        @if($avatarUrl)
                                            <img src="{{ $avatarUrl }}"
                                                 alt="{{ $user->name }} avatar"
                                                 width="38"
                                                 height="38"
                                                 class="users-avatar rounded-circle object-fit-cover flex-shrink-0">
                                        @else
                                            <span class="users-avatar-fallback rounded-circle fw-bold flex-shrink-0">
                                                {{ $initial }}
                                            </span>
                                        @endif

                                        <div class="overflow-hidden lh-sm">
                                            <span class="users-name fw-semibold text-truncate d-block">
                                                {{ $user->name }}
                                            </span>
                                            <span class="users-email text-truncate d-block">
                                                {{ $user->email }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3">
                                    <span class="users-role-badge rounded-pill fw-semibold {{ $isHost ? 'is-host' : 'is-user' }}">
                                        {{ $isHost ? 'Host Account' : 'Standard User' }}
                                    </span>
                                </td>

                                <td class="py-3 d-none d-md-table-cell">
                                    @if($isVerified)
                                        <span class="users-status-pill is-verified rounded-pill fw-semibold d-inline-flex align-items-center gap-1">
                                            <span class="users-dot is-verified"></span>
                                            <span>Verified</span>
                                        </span>
                                    @else
                                        <span class="users-status-pill is-unverified rounded-pill fw-semibold d-inline-flex align-items-center gap-1">
                                            <span class="users-dot is-unverified"></span>
                                            <span>Unverified</span>
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3 d-none d-lg-table-cell">
                                    @if(!empty($user->google_id))
                                        <span class="users-auth-pill rounded-2 fw-semibold d-inline-flex align-items-center gap-1">
                                            <i class="bi bi-google"></i>
                                            <span>Google OAuth</span>
                                        </span>
                                    @else
                                        <span class="users-auth-pill rounded-2 fw-medium d-inline-flex align-items-center gap-1">
                                            <i class="bi bi-envelope"></i>
                                            <span>Email &amp; Password</span>
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3 d-none d-lg-table-cell">
                                    <span class="users-date">
                                        {{ optional($user->created_at)->format('M d, Y') ?? '—' }}
                                    </span>
                                </td>

                                <td class="pe-3 pe-md-4 py-3 text-end">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button type="button"
                                                class="btn users-action-btn rounded-2 px-2 py-1 fw-semibold d-md-none"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#user-details-{{ $user->id }}"
                                                aria-expanded="false"
                                                aria-controls="user-details-{{ $user->id }}">
                                            Details
                                        </button>

                                        @if($isHost)
                                            <a href="{{ route('admin.hosts.show', $user->id) }}"
                                               class="btn users-action-btn rounded-2 px-2 py-1 fw-semibold text-decoration-none">
                                                Host Profile
                                            </a>
                                        @else
                                            <span class="users-id-tag fw-medium">
                                                #{{ $user->id }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- Mobile Expandable Row -->
                            <tr class="d-md-none users-collapse-row">
                                <td colspan="4" class="p-0 border-0">
                                    <div class="collapse" id="user-details-{{ $user->id }}">
                                        <div class="p-3 users-collapse-body border-top">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <span class="users-detail-label text-uppercase fw-bold d-block mb-1">Verification</span>
                                                    @if($isVerified)
                                                        <span class="users-status-pill is-verified rounded-pill fw-semibold">Verified</span>
                                                    @else
                                                        <span class="users-status-pill is-unverified rounded-pill fw-semibold">Unverified</span>
                                                    @endif
                                                </div>

                                                <div class="col-6">
                                                    <span class="users-detail-label text-uppercase fw-bold d-block mb-1">Authentication</span>
                                                    <span class="users-detail-value fw-medium d-block">
                                                        {{ !empty($user->google_id) ? 'Google OAuth' : 'Email & Password' }}
                                                    </span>
                                                </div>

                                                <div class="col-6">
                                                    <span class="users-detail-label text-uppercase fw-bold d-block mb-1">Joined Date</span>
                                                    <span class="users-detail-value fw-medium d-block">
                                                        {{ optional($user->created_at)->format('M d, Y') ?? '—' }}
                                                    </span>
                                                </div>

                                                <div class="col-6">
                                                    <span class="users-detail-label text-uppercase fw-bold d-block mb-1">Account ID</span>
                                                    <span class="users-detail-value fw-semibold d-block">
                                                        #{{ $user->id }}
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
            <div class="text-center py-5 px-4">
                <div class="users-empty-badge rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <h3 class="users-empty-title fw-bold mb-1">No matching users found</h3>
                <p class="users-empty-desc mx-auto mb-3">
                    No user accounts matched your active search query or role filter.
                </p>
                @if($currentRole || $currentSearch !== '')
                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-brand-primary btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none">
                        Reset filters
                    </a>
                @endif
            </div>
        @endif

        @if($users->count() && method_exists($users, 'hasPages') && $users->hasPages())
            <div class="users-pagination-footer px-4 py-3 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <span class="users-pagination-info">
                    Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ number_format($users->total()) }}
                </span>
                <div class="users-pagination-links">
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection