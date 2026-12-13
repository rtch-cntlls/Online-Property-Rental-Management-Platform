@extends('layouts.admin')

@section('title', 'Hosts Analytics')
@section('page_heading', 'Hosts Analytics & Compliance')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endpush

@section('content')
@include('components.sweetAlert')

@php
    $verifiedCount = (int) ($verified ?? 0);
    $unverifiedCount = (int) ($unverified ?? 0);
    $totalTrackedHosts = $verifiedCount + $unverifiedCount;
    $complianceRate = $totalTrackedHosts > 0 ? round(($verifiedCount / $totalTrackedHosts) * 100, 1) : 0.0;
@endphp

<div class="host-analytics-page">

    <!-- Page Header & Summary KPIs -->
    <div class="row align-items-end g-3 pb-3 mb-4 border-bottom dash-header">
        <div class="col-12 col-lg-7">
            <span class="dash-eyebrow text-uppercase fw-semibold d-block mb-1">
                Host Governance
            </span>
            <h2 class="dash-heading fw-bold mb-1">
                Host Analytics &amp; Compliance
            </h2>
            <p class="dash-subtitle mb-0">
                Monitor host onboarding velocity, verification compliance ratios, and active growth trends.
            </p>
        </div>

        <div class="col-12 col-lg-5">
            <div class="d-flex align-items-stretch justify-content-lg-end gap-3">
                <div class="host-kpi-pill rounded-3 border-0 shadow-sm bg-white border px-3 py-2 flex-fill flex-lg-grow-0">
                    <span class="host-kpi-pill-label text-uppercase fw-bold d-block">
                        Tracked Hosts
                    </span>
                    <span class="host-kpi-pill-value fw-bold">
                        {{ number_format($totalTrackedHosts) }}
                    </span>
                    <span class="host-kpi-pill-meta d-block">
                        {{ number_format($verifiedCount) }} verified · {{ number_format($unverifiedCount) }} pending
                    </span>
                </div>

                <div class="host-kpi-pill is-accent rounded-3 border-0 shadow-sm px-3 py-2 flex-fill flex-lg-grow-0">
                    <span class="host-kpi-pill-label text-uppercase fw-bold d-block">
                        Compliance Rate
                    </span>
                    <span class="host-kpi-pill-value fw-bold">
                        {{ number_format($complianceRate, 1) }}%
                    </span>
                    <span class="host-kpi-pill-meta d-block">
                        Approved host ratio
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Verification & Trend Panels -->
    <div class="row g-4 mb-4">
        <div class="col-12 d-flex">
            <div class="dash-panel rounded-4 bg-white border-0 shadow-sm w-100 p-4 overflow-hidden">
                @include('admin.pages.dashboard.chart.verification')
            </div>
        </div>

        <div class="col-12 d-flex">
            <div class="dash-panel rounded-4 bg-white border-0 shadow-sm w-100 p-4 overflow-hidden">
                @include('admin.pages.dashboard.chart.host-trends')
            </div>
        </div>
    </div>

    <!-- Monthly Host Growth Activity -->
    <div class="row g-4">
        <div class="col-12">
            <div class="dash-panel rounded-4 bg-white border-0 shadow-sm w-100 p-4 overflow-hidden">
                @include('admin.pages.dashboard.chart.host-activity')
            </div>
        </div>
    </div>

</div>
@endsection