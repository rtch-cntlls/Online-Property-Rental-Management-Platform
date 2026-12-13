@extends('layouts.admin')

@section('title', 'Properties')
@section('page_heading', 'Property Management')
@section('content')
@include('components.sweetAlert')

@php
    $totalProperties = method_exists($properties, 'total') ? (int) $properties->total() : (int) $properties->count();
    $currentSearch = $searchQuery ?? request('search', '');
    $currentType = $activeType ?? request('type', '');
    $currentStatus = $activeStatus ?? request('status', '');
@endphp

<div class="props-page">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-end justify-content-between gap-3 pb-3 mb-4 border-bottom dash-header">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h2 class="dash-heading fw-bold mb-0">
                    Host Property Management
                </h2>
                <span class="props-count-pill rounded-pill fw-semibold">
                    {{ number_format($totalProperties) }} {{ \Illuminate\Support\Str::plural('Listing', $totalProperties) }}
                </span>
            </div>
            <p class="dash-subtitle mb-0">
                Review active inventory, monitor occupancy shifts, and moderate host property listings.
            </p>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    @if(!empty($cards))
        <div class="row g-3 mb-4">
            @foreach($cards as $card)
                @php
                    $isPositive = (bool) ($card['trend_is_up'] ?? true);
                    $badgeTone = $isPositive ? 'is-up' : 'is-down';
                    $prefix = $isPositive ? 'Up ' : 'Down ';
                @endphp

                <div class="col-6 col-md-3 d-flex">
                    <article class="dash-kpi-card rounded-4 bg-white border px-4 py-3 w-100 d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between gap-2 pb-2 dash-kpi-top">
                            <span class="dash-kpi-label text-uppercase fw-bold">
                                {{ $card['title'] }}
                            </span>
                            <span class="dash-kpi-dot {{ $badgeTone }}" aria-hidden="true"></span>
                        </div>

                        <div>
                            <div class="fs-3 fw-bold">
                                {{ $card['value'] }}
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2 pt-2 dash-kpi-bottom">
                            @if(!empty($card['subtext']))
                                <span class="dash-kpi-subtext">
                                    {{ $card['subtext'] }}
                                </span>
                            @endif

                            @if(!empty($card['trend']))
                                <span class="dash-kpi-trend rounded-pill fw-semibold {{ $badgeTone }}">
                                    {{ $prefix }}{{ $card['trend'] }}
                                </span>
                            @endif
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Search & Filter Bar -->
    @include('admin.pages.properties.includes.filter')

    <!-- Properties Table Card -->
    <div class="props-table-card shadow-sm rounded-3 bg-white border-0 overflow-hidden">
        @if($properties->count())
            <div class="table-responsive">
                <table class="table align-middle mb-0 props-table">
                    <thead>
                        <tr>
                            <th class="ps-3 ps-md-4 py-3 text-uppercase">Property &amp; Location</th>
                            <th class="py-3 text-uppercase d-none d-md-table-cell">Host Account</th>
                            <th class="py-3 text-uppercase">Category</th>
                            <th class="py-3 text-uppercase">Status</th>
                            <th class="py-3 text-uppercase">Nightly Rate</th>
                            <th class="pe-3 pe-md-4 py-3 text-end text-uppercase">Moderation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($properties as $property)
                            @php
                                $status = strtolower((string) ($property->status ?? 'available'));
                                $isSuspended = $status === 'suspended';
                                $statusClass = match ($status) {
                                    'available' => 'is-available',
                                    'occupied'  => 'is-occupied',
                                    'suspended' => 'is-suspended',
                                    default     => 'is-neutral',
                                };
                                $hostName = $property->user->name ?? 'System User';
                                $hostEmail = $property->user->email ?? 'No email on file';
                            @endphp

                            <tr class="props-row">
                                <td class="ps-3 ps-md-4 py-3">
                                    <div class="overflow-hidden lh-sm">
                                        <span class="props-title fw-semibold text-truncate d-block" title="{{ $property->title }}">
                                            {{ $property->title }}
                                        </span>
                                        <span class="props-address text-truncate d-block" title="{{ $property->full_address ?? '' }}">
                                            {{ $property->full_address ?? ($property->address ?? 'Address not specified') }}
                                        </span>
                                        @if($isSuspended && !empty($property->suspension_note))
                                            <span class="props-note-tag d-block text-truncate" title="{{ $property->suspension_note }}">
                                                Note: {{ $property->suspension_note }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-3 d-none d-md-table-cell">
                                    <div class="overflow-hidden lh-sm">
                                        <span class="props-host-name fw-semibold text-truncate d-block">
                                            {{ $hostName }}
                                        </span>
                                        <span class="props-host-email text-truncate d-block">
                                            {{ $hostEmail }}
                                        </span>
                                    </div>
                                </td>

                                <td class="py-3">
                                    <span class="props-type-badge rounded-2 fw-semibold text-uppercase">
                                        {{ $property->type ?? 'Listing' }}
                                    </span>
                                </td>

                                <td class="py-3">
                                    <span class="props-status-badge rounded-pill fw-semibold {{ $statusClass }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>

                                <td class="py-3">
                                    <span class="props-price fw-bold">
                                        ₱{{ number_format((float) ($property->price_per_night ?? 0), 2) }}
                                    </span>
                                    <span class="props-per">/ night</span>
                                </td>

                                <td class="pe-3 pe-md-4 py-3 text-end">
                                    <form id="status-form-{{ $property->id }}"
                                          action="{{ route('admin.properties.toggleStatus', $property->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="suspension_note" id="note-input-{{ $property->id }}">

                                        @if($isSuspended)
                                            <button type="button"
                                                    class="btn props-btn-restore btn-sm rounded-2 px-3 py-1 fw-semibold btn-toggle-status"
                                                    data-id="{{ $property->id }}"
                                                    data-action="unsuspend"
                                                    data-title="{{ $property->title }}">
                                                Restore
                                            </button>
                                        @else
                                            <button type="button"
                                                    class="btn props-btn-suspend btn-sm rounded-2 px-3 py-1 fw-semibold btn-toggle-status"
                                                    data-id="{{ $property->id }}"
                                                    data-action="suspend"
                                                    data-title="{{ $property->title }}">
                                                Suspend
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5 px-4">
                <div class="props-empty-badge rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <i class="bi bi-buildings fs-4"></i>
                </div>
                <h3 class="props-empty-title fw-bold mb-1">No matching properties found</h3>
                <p class="props-empty-desc mx-auto mb-3">
                    No property listings matched your active search query, category, or status filter.
                </p>
                @if($currentSearch !== '' || $currentType !== '' || $currentStatus !== '')
                    <a href="{{ route('admin.properties.index') }}"
                       class="btn props-btn-restore btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none">
                        Reset filters
                    </a>
                @endif
            </div>
        @endif

        @if($properties->count() && method_exists($properties, 'hasPages') && $properties->hasPages())
            <div class="props-pagination-footer px-4 py-3 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <span class="props-pagination-info">
                    Showing {{ $properties->firstItem() }}–{{ $properties->lastItem() }} of {{ number_format($properties->total()) }}
                </span>
                <div class="props-pagination-links">
                    {{ $properties->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('script/admin/property-status.js') }}"></script>
@endpush