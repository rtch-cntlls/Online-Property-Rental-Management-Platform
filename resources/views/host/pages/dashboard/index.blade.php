@extends('layouts.host')

@section('title', 'Host Dashboard')
@section('page_heading', 'Host Dashboard Overview')

@section('content')
@include('components.sweetAlert')

@php
    $hour = (int) now()->format('H');
    if ($hour < 12) {
        $greeting = 'Good morning';
    } elseif ($hour < 18) {
        $greeting = 'Good afternoon';
    } else {
        $greeting = 'Good evening';
    }
    $hostFirstName = trim((string) (Auth::user()->name ?? 'Host'));
@endphp

<div class="host-dashboard-page">
    <div class="row g-4 mb-4">

        <!-- Primary Summary, KPI Cards & Recent Reservations -->
        <div class="col-12 col-lg-8">
            <div class="d-flex flex-column gap-4">

                <!-- Greeting Banner -->
                <section class="host-banner-card rounded-3 bg-white border p-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                    <div>
                        <span class="host-eyebrow text-uppercase fw-bold d-block mb-1">
                            Host Summary
                        </span>
                        <h2 class="host-greeting-title fw-bold mb-1">
                            {{ $greeting }}, {{ $hostFirstName }}
                        </h2>
                        <p class="host-greeting-subtitle mb-0">
                            Overview of your property listings, active bookings, and earnings for {{ now()->format('F Y') }}.
                        </p>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <a href="{{ route('host.properties') }}"
                           class="btn host-outline-btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2">
                            <span>Properties</span>
                        </a>
                        <a href="{{ route('host.reservations') }}"
                           class="btn host-primary-btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2">
                            <span>Reservations</span>
                        </a>
                    </div>
                </section>

                <!-- KPI Cards -->
                @include('host.pages.dashboard.includes.cards')

                <!-- Recent Activity Table -->
                @include('host.pages.dashboard.includes.recent')

            </div>
        </div>

        <!-- Right Column: Top Property Performance -->
        <div class="col-12 col-lg-4">
            @include('host.pages.dashboard.analytics.propertyPerformance')
        </div>

    </div>

    <!-- Full-Width Analytics Sections -->
    <div class="row g-4">
        <div class="col-12">
            @include('host.pages.dashboard.analytics.revenue')
        </div>

        <div class="col-12">
            @include('host.pages.dashboard.analytics.status')
        </div>

        <div class="col-12">
            @include('host.pages.dashboard.analytics.propertyOccupancy')
        </div>
    </div>
</div>
@endsection