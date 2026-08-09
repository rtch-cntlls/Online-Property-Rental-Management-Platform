@extends('layouts.admin')

@section('title', 'Hosts Analytics')

@section('content')
<div class="container-fluid px-0">
    <div>
        <div class="row align-items-center g-3 mb-3">
            <div class="col-12 col-md-7">
                <h3 class="fw-bold text-dark mb-1" style="font-size: 1.5rem; letter-spacing: -0.02em; font-family: Inter, system-ui, sans-serif;">
                    Host Analytics & Compliance
                </h3>
                <p class="text-dark-50 mb-0" style="font-size: 0.82rem; font-family: Inter, system-ui, sans-serif; max-width: 620px;">
                    Monitor host acquisition velocity, identity compliance ratios, and provider distribution vectors in real-time.
                </p>
            </div>

            <div class="col-12 col-md-5">
                <div class="d-flex align-items-center justify-content-md-end gap-3 pt-2 pt-md-0">
                    <div class="px-3 py-2 rounded-3 text-center" style="background-color: rgba(255, 255, 255, 0.05); border: 1px solid rgba(106, 101, 101, 0.473); min-width: 120px;">
                        <span class="d-block text-dark-50 text-uppercase fw-semibold" style="font-size: 0.6rem; letter-spacing: 0.05em;">Total Hosts</span>
                        <span class="fw-bold text-dark" style="font-size: 1.15rem; font-variant-numeric: tabular-nums;">
                            {{ number_format($verified + $unverified) }}
                        </span>
                    </div>

                    <div class="px-3 py-2 rounded-3 text-center" style="background-color: rgba(140, 188, 251, 0.508); min-width: 120px;">
                        <span class="d-block text-uppercase fw-semibold" style="font-size: 0.6rem; letter-spacing: 0.05em;">Compliance</span>
                        <span class="fw-bold" style="font-size: 1.15rem; font-variant-numeric: tabular-nums;">
                            {{ ($verified + $unverified) > 0 ? round(($verified / ($verified + $unverified)) * 100, 1) : 0 }}%
                        </span>
                    </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-12 d-flex">
            <div class="w-100 card border-0 shadow-sm">
                @include('admin.pages.dashboard.chart.verification')
            </div>
        </div>
        <div class="col-md-12 d-flex">
            <div class="w-100 card border-0 shadow-sm">
                @include('admin.pages.dashboard.chart.host-trends')
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm overflow-hidden">
                @include('admin.pages.dashboard.chart.host-activity')
            </div>
        </div>
    </div>

</div>
@endsection