@extends('layouts.admin')

@section('title', ($host->name ?? 'Host') . ' - Host Profile')
@section('page_heading', 'Host Profile')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/host-profile.css') }}">
@endpush

@section('content')
@include('components.sweetAlert')

@php
    $profile = $host->hostProfile;
    $displayName = trim((string) ($profile->full_name ?? $host->name ?? 'Host'));
    $initial = mb_strtoupper(mb_substr($displayName !== '' ? $displayName : 'H', 0, 1));

    $avatarRaw = $host->avatar ?? null;
    $avatarUrl = !empty($avatarRaw)
        ? (\Illuminate\Support\Str::startsWith($avatarRaw, ['http://', 'https://', '/'])
            ? $avatarRaw
            : asset('storage/' . ltrim($avatarRaw, '/')))
        : null;

    $hostStatus = strtolower((string) ($profile->status ?? 'pending'));
    $statusClass = match ($hostStatus) {
        'approved' => 'is-approved',
        'rejected' => 'is-rejected',
        default    => 'is-pending',
    };
    $statusLabel = match ($hostStatus) {
        'approved' => 'Approved Host',
        'rejected' => 'Rejected',
        default    => 'Pending Review',
    };

    $propertiesCount = (int) ($host->properties_count ?? (isset($properties) && method_exists($properties, 'total') ? $properties->total() : (isset($properties) ? $properties->count() : 0)));
    $portfolioCollection = isset($properties) ? collect($properties->items() ?? $properties) : collect();
    $availablePortfolioCount = $portfolioCollection->where('status', 'available')->count();
    $occupiedPortfolioCount = $portfolioCollection->where('status', 'occupied')->count();
    $suspendedPortfolioCount = $portfolioCollection->where('status', 'suspended')->count();
    $avgNightlyRate = $portfolioCollection->count() > 0
        ? (float) $portfolioCollection->avg('price_per_night')
        : 0.0;

    $idDocRaw = $profile->id_document ?? null;
    $idDocUrl = !empty($idDocRaw)
        ? (\Illuminate\Support\Str::startsWith($idDocRaw, ['http://', 'https://', '/'])
            ? $idDocRaw
            : asset($idDocRaw))
        : null;

    $selfieRaw = $profile->selfie_with_id ?? null;
    $selfieDocUrl = !empty($selfieRaw)
        ? (\Illuminate\Support\Str::startsWith($selfieRaw, ['http://', 'https://', '/'])
            ? $selfieRaw
            : asset($selfieRaw))
        : null;

    $payoutMethod = strtolower((string) ($profile->payout_method ?? ''));
    $hasIdDoc = !empty($idDocUrl);
    $hasSelfieDoc = !empty($selfieDocUrl);
    $hasPayout = in_array($payoutMethod, ['bank', 'gcash'], true);
    $readinessScore = (int) $hasIdDoc + (int) $hasSelfieDoc + (int) $hasPayout;
@endphp

<div class="host-profile-page">

    <!-- Top Navigation & Quick Actions -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
        <a href="{{ route('admin.hosts.index') }}"
           class="btn host-back-btn btn-sm rounded-3 px-3 py-2 border-0 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 align-self-start">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Hosts Directory</span>
        </a>

        @if($hostStatus === 'pending')
            <div class="d-flex align-items-center gap-2">
                <form action="{{ route('admin.hosts.reject', $host->id) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                            class="btn host-btn-reject btn-sm rounded-3 px-3 py-2 fw-semibold">
                        Reject Host
                    </button>
                </form>

                <form action="{{ route('admin.hosts.approve', $host->id) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                            class="btn host-btn-approve btn-sm rounded-3 px-4 py-2 fw-semibold">
                        Approve Host
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Hero Identity Banner -->
    <section class="host-hero-card rounded-4 bg-white border overflow-hidden mb-4">
        <div class="host-hero-banner"></div>

        <div class="px-4 pb-4 host-hero-body">
            <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 pt-1">
                <div class="d-flex flex-column flex-sm-row align-items-sm-end gap-3">
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}"
                             alt="{{ $displayName }}"
                             width="88"
                             height="88"
                             class="host-hero-avatar shadow-sm rounded-circle object-fit-cover flex-shrink-0">
                    @else
                        <span class="host-hero-avatar-fallback shadow-sm rounded-circle fw-bold flex-shrink-0"
                              aria-hidden="true">
                            {{ $initial }}
                        </span>
                    @endif

                    <div class="lh-sm">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h2 class="host-hero-name fw-bold mb-0">
                                {{ $displayName }}
                            </h2>
                            <span class="host-status-badge rounded-pill fw-semibold {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                            <span class="host-role-badge rounded-pill fw-semibold">
                                {{ ucfirst($host->role ?? 'user') }} Account
                            </span>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-3 host-hero-meta">
                            <span><i class="bi bi-envelope me-1"></i>{{ $host->email }}</span>
                            <span>Verification Readiness: <strong>{{ $readinessScore }}/3</strong></span>
                        </div>
                    </div>
                </div>

                <!-- Summary Telemetry Strip -->
                <div class="host-hero-metrics rounded-3 border px-3 py-2 d-flex align-items-center gap-4 flex-shrink-0">
                    <div>
                        <span class="host-metric-eyebrow text-uppercase fw-bold d-block">Portfolio</span>
                        <span class="host-metric-val fw-bold">{{ number_format($propertiesCount) }}</span>
                    </div>

                    <div class="host-metric-divider"></div>

                    <div>
                        <span class="host-metric-eyebrow text-uppercase fw-bold d-block">Avg. Rate</span>
                        <span class="host-metric-val fw-bold">
                            {{ $avgNightlyRate > 0 ? '₱' . number_format($avgNightlyRate, 0) : '—' }}
                        </span>
                    </div>

                    <div class="host-metric-divider"></div>

                    <div>
                        <span class="host-metric-eyebrow text-uppercase fw-bold d-block">Joined</span>
                        <span class="host-metric-val fw-bold">
                            {{ optional($host->created_at)->format('M Y') ?? '—' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Grid -->
    <div class="row g-4 mb-4">

        <!-- Personal Bio & Account Metadata -->
        <div class="col-12 col-xl-8 d-flex">
            <div class="host-panel rounded-4 bg-white border p-4 w-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between gap-2 pb-3 mb-4 border-bottom host-panel-header">
                        <div>
                            <span class="host-panel-eyebrow text-uppercase fw-bold d-block">Identity Record</span>
                            <h3 class="host-panel-title fw-bold mb-0">Personal Bio &amp; Profile Details</h3>
                        </div>
                        <span class="host-verified-chip rounded-pill fw-semibold">
                            {{ $host->is_verified ? 'Email / Account Verified' : 'Unverified Account' }}
                        </span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <span class="host-field-label text-uppercase fw-bold d-block mb-1">Full Legal Name</span>
                            <span class="host-field-value fw-semibold d-block">{{ $profile->full_name ?? $host->name }}</span>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <span class="host-field-label text-uppercase fw-bold d-block mb-1">Contact Phone</span>
                            <span class="host-field-value fw-semibold d-block">{{ $profile->phone ?? 'Not provided' }}</span>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <span class="host-field-label text-uppercase fw-bold d-block mb-1">Nationality</span>
                            <span class="host-field-value fw-semibold d-block">{{ $profile->nationality ?? 'Not specified' }}</span>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <span class="host-field-label text-uppercase fw-bold d-block mb-1">Date of Birth</span>
                            <span class="host-field-value fw-semibold d-block">
                                {{ !empty($profile->birthday) ? \Carbon\Carbon::parse($profile->birthday)->format('M d, Y') : 'Not provided' }}
                            </span>
                        </div>

                        <div class="col-12 col-sm-6">
                            <span class="host-field-label text-uppercase fw-bold d-block mb-1">Permanent Address</span>
                            <span class="host-field-value fw-semibold d-block">{{ $profile->address ?? 'Not provided' }}</span>
                        </div>

                        <div class="col-12 col-sm-6">
                            <span class="host-field-label text-uppercase fw-bold d-block mb-1">Government ID Number</span>
                            <span class="host-field-value fw-semibold d-block">{{ $profile->id_number ?? 'Not provided' }}</span>
                        </div>
                    </div>
                </div>

                <div class="host-bio-box rounded-3 border p-3">
                    <span class="host-field-label text-uppercase fw-bold d-block mb-1">Public Host Biography</span>
                    <p class="host-bio-text mb-0">
                        {{ !empty($profile->host_bio) ? $profile->host_bio : 'No public host biography has been added for this profile.' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Verification Documents & Payout Settings -->
        <div class="col-12 col-xl-4">
            <div class="d-flex flex-column gap-4">

                <!-- Verification Documents -->
                <div class="host-panel rounded-4 bg-white border p-4">
                    <div class="d-flex align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom host-panel-header">
                        <div>
                            <span class="host-panel-eyebrow text-uppercase fw-bold d-block">Compliance</span>
                            <h3 class="host-panel-title fw-bold mb-0">Verification Files</h3>
                        </div>
                        <span class="host-count-badge rounded-pill fw-semibold">
                            {{ $readinessScore }}/3 Ready
                        </span>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @if($idDocUrl)
                            <a href="{{ $idDocUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="host-doc-link rounded-3 border px-3 py-2 text-decoration-none d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2 fw-semibold">
                                    <i class="bi bi-file-earmark-person"></i>
                                    <span>Government ID Card</span>
                                </span>
                                <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                        @else
                            <div class="host-doc-empty rounded-3 border px-3 py-2 d-flex align-items-center justify-content-between">
                                <span>Government ID Card</span>
                                <span>Missing</span>
                            </div>
                        @endif

                        @if($selfieDocUrl)
                            <a href="{{ $selfieDocUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="host-doc-link rounded-3 border px-3 py-2 text-decoration-none d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2 fw-semibold">
                                    <i class="bi bi-person-bounding-box"></i>
                                    <span>Selfie with ID</span>
                                </span>
                                <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                        @else
                            <div class="host-doc-empty rounded-3 border px-3 py-2 d-flex align-items-center justify-content-between">
                                <span>Selfie with ID</span>
                                <span>Missing</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Payout Settings -->
                <div class="host-panel rounded-4 bg-white border p-4">
                    <div class="pb-3 mb-3 border-bottom host-panel-header">
                        <span class="host-panel-eyebrow text-uppercase fw-bold d-block">Settlements</span>
                        <h3 class="host-panel-title fw-bold mb-0">Payout Configuration</h3>
                    </div>

                    @if($payoutMethod === 'bank')
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom host-payout-row">
                                <span class="host-payout-key">Method</span>
                                <span class="host-payout-tag rounded-2 fw-semibold">Bank Transfer</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom host-payout-row">
                                <span class="host-payout-key">Institution</span>
                                <span class="host-payout-val fw-semibold">{{ $profile->bank_name ?? '—' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 host-payout-row">
                                <span class="host-payout-key">Account Number</span>
                                <span class="host-payout-val fw-bold">{{ $profile->bank_account_number ?? '—' }}</span>
                            </div>
                        </div>
                    @elseif($payoutMethod === 'gcash')
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom host-payout-row">
                                <span class="host-payout-key">Method</span>
                                <span class="host-payout-tag rounded-2 fw-semibold">GCash</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 host-payout-row">
                                <span class="host-payout-key">Mobile Number</span>
                                <span class="host-payout-val fw-bold">{{ $profile->gcash_number ?? '—' }}</span>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <span class="host-payout-key d-block">No payout channel linked to this host account.</span>
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>

    <!-- Host Property Portfolio -->
    <section class="host-panel rounded-4 bg-white border overflow-hidden">
        <div class="p-4 border-bottom host-panel-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="host-panel-eyebrow text-uppercase fw-bold d-block">Inventory</span>
                <h3 class="host-panel-title fw-bold mb-0">Host Property Portfolio</h3>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="host-mini-stat rounded-pill fw-semibold">
                    Available: {{ number_format($availablePortfolioCount) }}
                </span>
                <span class="host-mini-stat rounded-pill fw-semibold">
                    Occupied: {{ number_format($occupiedPortfolioCount) }}
                </span>
                @if($suspendedPortfolioCount > 0)
                    <span class="host-mini-stat is-alert rounded-pill fw-semibold">
                        Suspended: {{ number_format($suspendedPortfolioCount) }}
                    </span>
                @endif
                <span class="host-count-badge rounded-pill fw-semibold">
                    {{ number_format($propertiesCount) }} Total
                </span>
            </div>
        </div>

        @if(isset($properties) && $properties->count())
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0 host-portfolio-table">
                    <thead>
                        <tr>
                            <th class="ps-3 ps-md-4 py-3 text-uppercase">Property Title</th>
                            <th class="py-3 text-uppercase d-none d-md-table-cell">Location</th>
                            <th class="py-3 text-uppercase">Category</th>
                            <th class="py-3 text-uppercase">Nightly Rate</th>
                            <th class="pe-3 pe-md-4 py-3 text-end text-uppercase">Listed Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($properties as $property)
                            <tr class="host-portfolio-row">
                                <td class="ps-3 ps-md-4 py-2">
                                    <span class="host-prop-title fw-semibold text-truncate d-block" title="{{ $property->title }}">
                                        {{ $property->title }}
                                    </span>
                                </td>

                                <td class="py-2 d-none d-md-table-cell">
                                    <span class="host-prop-loc text-truncate d-block" title="{{ $property->full_address ?? '' }}">
                                        {{ $property->full_address ?? ($property->address ?? '—') }}
                                    </span>
                                </td>

                                <td class="py-2">
                                    <span class="host-prop-type rounded-2 fw-semibold text-uppercase">
                                        {{ $property->type ?? 'Listing' }}
                                    </span>
                                </td>

                                <td class="py-2">
                                    <span class="host-prop-rate fw-bold">
                                        ₱{{ number_format((float) ($property->price_per_night ?? 0), 2) }}
                                    </span>
                                </td>

                                <td class="pe-3 pe-md-4 py-2 text-end">
                                    <span class="host-prop-date">
                                        {{ optional($property->created_at)->format('M d, Y') ?? '—' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(method_exists($properties, 'hasPages') && $properties->hasPages())
                <div class="px-4 py-3 border-top host-portfolio-footer">
                    {{ $properties->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            <div class="text-center py-5 px-4">
                <span class="host-panel-title fw-bold d-block mb-1">No properties listed yet</span>
                <p class="host-payout-key mb-0">This host has not published any rental properties.</p>
            </div>
        @endif
    </section>

</div>
@endsection