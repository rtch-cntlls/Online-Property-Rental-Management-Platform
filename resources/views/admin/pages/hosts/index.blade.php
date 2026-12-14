@extends('layouts.admin')

@section('title', 'Host Management')
@section('page_heading', 'Host Management')
@section('content')
@include('components.sweetAlert')

@php
    $totalHosts = method_exists($hosts, 'total') ? (int) $hosts->total() : (int) $hosts->count();
    $currentStatus = $status ?? request('status', '');
    $currentSearch = $search ?? request('search', '');
    $currentSort = $sort ?? request('sort', 'newest');

    $exportParams = array_filter([
        'search' => $currentSearch !== '' ? $currentSearch : null,
        'status' => $currentStatus !== '' ? $currentStatus : null,
        'sort'   => $currentSort !== 'newest' ? $currentSort : null,
    ]);
@endphp

<div class="hosts-page">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-end justify-content-between gap-3 pb-3 mb-4 border-bottom dash-header">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h2 class="dash-heading fw-bold mb-0">
                    Property Host Management
                </h2>
                <span class="hosts-count-pill rounded-pill fw-semibold">
                    {{ number_format($totalHosts) }} {{ \Illuminate\Support\Str::plural('Host', $totalHosts) }}
                </span>
            </div>
            <p class="dash-subtitle mb-0">
                Review host applications, verify credentials, and manage active property host accounts.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <a href="{{ route('admin.hosts.export.csv', $exportParams) }}"
               class="btn hosts-export-btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-1">
                <i class="bi bi-filetype-csv"></i>
                <span>Export CSV</span>
            </a>

            <a href="{{ route('admin.hosts.export.pdf', $exportParams) }}"
               class="btn hosts-export-btn btn-sm is-primary rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-1">
                <i class="bi bi-filetype-pdf"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <x-cards :cards="$cards ?? []" />

    <!-- Search & Status Filter -->
    @include('admin.pages.hosts.includes.filter')

    <!-- Hosts Table Card -->
    <div class="hosts-table-card shadow-sm rounded-3 bg-white border-0 overflow-hidden">
        @if($hosts->count())
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0 hosts-table">
                    <thead>
                        <tr>
                            <th class="ps-3 ps-md-4 py-3 text-uppercase">Host Profile</th>
                            <th class="py-3 text-uppercase">Contact Details</th>
                            <th class="py-3 text-uppercase d-none d-md-table-cell">Status</th>
                            <th class="text-center py-3 text-uppercase d-none d-lg-table-cell">Properties</th>
                            <th class="py-3 text-uppercase d-none d-lg-table-cell">Applied</th>
                            <th class="pe-3 pe-md-4 py-3 text-end text-uppercase"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hosts as $host)
                            @php
                                $hostStatus = strtolower((string) ($host->hostProfile->status ?? 'pending'));
                                $statusClass = match ($hostStatus) {
                                    'approved' => 'is-approved',
                                    'rejected' => 'is-rejected',
                                    default    => 'is-pending',
                                };
                                $statusLabel = match ($hostStatus) {
                                    'approved' => 'Approved',
                                    'rejected' => 'Rejected',
                                    default    => 'Pending Review',
                                };

                                $displayName = trim((string) ($host->hostProfile->full_name ?? $host->name ?? 'Host'));
                                $initial = mb_strtoupper(mb_substr($displayName !== '' ? $displayName : 'H', 0, 1));

                                $avatarRaw = $host->avatar ?? null;
                                $selfieRaw = $host->hostProfile->selfie_with_id ?? null;

                                if (!empty($avatarRaw)) {
                                    $avatarUrl = \Illuminate\Support\Str::startsWith($avatarRaw, ['http://', 'https://', '/'])
                                        ? $avatarRaw
                                        : asset($avatarRaw);
                                } elseif (!empty($selfieRaw)) {
                                    $avatarUrl = \Illuminate\Support\Str::startsWith($selfieRaw, ['http://', 'https://', '/'])
                                        ? $selfieRaw
                                        : asset($selfieRaw);
                                } else {
                                    $avatarUrl = null;
                                }

                                $propertiesCount = (int) ($host->properties_count ?? 0);
                            @endphp

                            <tr class="hosts-row">
                                <td class="ps-3 ps-md-4 py-2">
                                    <div class="d-flex align-items-center gap-3">
                                        @if($avatarUrl)
                                            <img src="{{ $avatarUrl }}"
                                                 alt="{{ $displayName }}"
                                                 width="38"
                                                 height="38"
                                                 class="hosts-avatar rounded-circle object-fit-cover flex-shrink-0">
                                        @else
                                            <span class="hosts-avatar-fallback rounded-circle fw-bold flex-shrink-0"
                                                  aria-hidden="true">
                                                {{ $initial }}
                                            </span>
                                        @endif

                                        <div class="overflow-hidden lh-sm">
                                            <a href="{{ route('admin.hosts.show', $host->id) }}"
                                               class="hosts-name fw-semibold text-truncate text-decoration-none d-block"
                                               title="{{ $displayName }}">
                                                {{ $displayName }}
                                            </a>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-2">
                                    <div class="overflow-hidden lh-sm">
                                        <span class="hosts-email text-truncate d-block" title="{{ $host->email }}">
                                            {{ $host->email }}
                                        </span>
                                        <span class="hosts-phone d-block">
                                            {{ $host->hostProfile->phone ?? 'No phone provided' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="py-2 d-none d-md-table-cell">
                                    <span class="hosts-status-pill rounded-pill fw-semibold d-inline-flex align-items-center gap-1 {{ $statusClass }}">
                                        <span class="hosts-dot {{ $statusClass }}"></span>
                                        <span>{{ $statusLabel }}</span>
                                    </span>
                                </td>

                                <td class="text-center py-2 d-none d-lg-table-cell">
                                    <span class="hosts-count-tag fw-bold rounded-2 px-2 py-1">
                                        {{ number_format($propertiesCount) }}
                                    </span>
                                </td>

                                <td class="py-2 d-none d-lg-table-cell">
                                    <span class="hosts-date">
                                        {{ optional($host->created_at)->format('M d, Y') ?? '—' }}
                                    </span>
                                </td>

                                <td class="pe-3 pe-md-4 py-2 text-end">
                                    <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                        @if($hostStatus === 'pending')
                                            <button type="button"
                                                    class="btn hosts-btn-primary btn-sm rounded-3 px-3 py-1 fw-semibold"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#approveModal{{ $host->id }}">
                                                Review
                                            </button>
                                        @else
                                            <a href="{{ route('admin.hosts.show', $host->id) }}"
                                               class="btn hosts-btn-outline btn-sm rounded-3 px-3 py-1 fw-semibold text-decoration-none">
                                                Details
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            @if($hostStatus === 'pending')
                                @include('admin.pages.hosts.status', ['host' => $host])
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5 px-4">
                <div class="hosts-empty-badge rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <i class="bi bi-person-badge fs-4"></i>
                </div>
                <h3 class="hosts-empty-title fw-bold mb-1">No matching hosts found</h3>
                <p class="hosts-empty-desc mx-auto mb-3">
                    No host profiles matched your active status filter or search query.
                </p>
                @if($currentStatus !== '' || $currentSearch !== '')
                    <a href="{{ route('admin.hosts.index') }}"
                       class="btn hosts-btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none">
                        Reset filters
                    </a>
                @endif
            </div>
        @endif

        @if($hosts->count() && method_exists($hosts, 'hasPages') && $hosts->hasPages())
            <div class="hosts-pagination-footer px-4 py-3 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <span class="hosts-pagination-info">
                    Showing {{ $hosts->firstItem() }}–{{ $hosts->lastItem() }} of {{ number_format($hosts->total()) }}
                </span>
                <div class="hosts-pagination-links">
                    {{ $hosts->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection