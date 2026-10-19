@extends('layouts.admin')

@section('title', 'Hosts Analytics')

@section('content')
<div class="px-md-3 px-0">
    <div>
        <div class="row align-items-center g-3 mb-3">
            <div class="col-12 col-md-7">
                <h5 class="fw-bold m-0 text-dark text-uppercase">
                    Host Analytics & Compliance
                </h5>
                <p class="m-0 text-secondary small">
                    Monitor host acquisition velocity, identity compliance ratios, and provider distribution vectors in real-time.
                </p>
            </div>

            <div class="col-12 col-md-5">
                <div class="d-flex align-items-center justify-content-md-end gap-3 pt-2 pt-md-0">
                    <div class="px-3 py-2 rounded-3 text-center" style="background-color: rgba(255, 255, 255, 0.05); border: 1px solid rgba(106, 101, 101, 0.473); min-width: 120px;">
                        <span class="d-block text-dark text-uppercase fw-semibold" style="font-size: 0.6rem; letter-spacing: 0.05em;">Total Hosts</span>
                        <span class="fw-bold text-dark" style="font-size: 1.15rem; font-variant-numeric: tabular-nums;">
                            {{ number_format($verified + $unverified) }}
                        </span>
                    </div>

                    <div class="px-3 py-2 rounded-3 text-center" style="background-color: rgba(74, 42, 29, 0.508); min-width: 120px;">
                        <span class="d-block text-uppercase fw-semibold text-white" style="font-size: 0.6rem; letter-spacing: 0.05em;">Compliance</span>
                        <span class="fw-bold text-white" style="font-size: 1.15rem; font-variant-numeric: tabular-nums;">
                            {{ ($verified + $unverified) > 0 ? round(($verified / ($verified + $unverified)) * 100, 1) : 0 }}%
                        </span>
                    </div>
            </div>
        </div>
    </div><hr>
    <div class="row g-4 mb-4">
        <div class="col-md-12 d-flex">
            <div class="w-100 card border rounded-4 shadow-sm">
                @include('admin.pages.dashboard.chart.verification')
            </div>
        </div>
        <div class="col-md-12 d-flex">
            <div class="w-100 card border rounded-4 shadow-sm">
                @include('admin.pages.dashboard.chart.host-trends')
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-12">
           <div class="w-100 card border rounded-4 shadow-sm">
                @include('admin.pages.dashboard.chart.host-activity')
            </div>
        </div>
    </div>

</div>
@endsection