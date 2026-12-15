@extends('layouts.admin')

@section('title', 'Admin Dashboard Workspace')
@section('page_heading', 'Platform Overview')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endpush

@section('content')
@include('components.sweetAlert')

<div class="dash-page">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 pb-3 mb-4 border-0-shadow-sm bottom dash-header">
        <div>
            <span class="dash-eyebrow text-uppercase fw-semibold d-block mb-1">
                Operations Telemetry
            </span>
            <h2 class="dash-heading fw-bold mb-1">
                Platform Overview
            </h2>
            <p class="dash-subtitle mb-0">
                Real-time liquidity, listing density, and host activity across the rental marketplace.
            </p>
        </div>

        <div class="dash-timestamp d-inline-flex align-items-center gap-2 rounded-pill px-3 py-1">
            <i class="bi bi-clock-history"></i>
            <span>Updated {{ now()->format('M d, Y · h:i A') }}</span>
        </div>
    </div>

    <!-- Top Row: KPI Stack + Recent Hosts -->
    <div class="row g-4 mb-4 align-items-stretch">
        <div class="col-lg-4 d-flex">
            @include('admin.pages.dashboard.includes.cards')
        </div>

        <div class="col-lg-8 d-flex">
            <div class="dash-panel rounded-3 bg-white border border-light shadow-sm w-100 p-4 overflow-hidden">
                @include('admin.pages.dashboard.includes.recent-hosts')
            </div>
        </div>
    </div>

    <!-- Middle Row: Recent Properties + Growth Trend -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="dash-panel rounded-3 bg-white border border-light shadow-sm w-100 p-4 overflow-hidden">
                @include('admin.pages.dashboard.includes.recent-property')
            </div>
        </div>

        <div class="col-12">
            <div class="dash-panel rounded-3 bg-white border border-light shadow-sm w-100 p-4 overflow-hidden">
                @include('admin.pages.dashboard.chart.growth')
            </div>
        </div>
    </div>

    <!-- Bottom Row: Distribution & Property Types -->
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-6 d-flex">
            <div class="dash-panel rounded-3 bg-white border border-light shadow-sm w-100 p-4 overflow-hidden">
                @include('admin.pages.dashboard.includes.property-distribution')
            </div>
        </div>

        <div class="col-lg-6 d-flex">
            <div class="dash-panel rounded-3 bg-white border border-light shadow-sm w-100 p-4 overflow-hidden">
                @include('admin.pages.dashboard.chart.propertyTypes')
            </div>
        </div>
    </div>

</div>
@endsection