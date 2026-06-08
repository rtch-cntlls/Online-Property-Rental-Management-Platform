@extends('layouts.admin')

@section('title', 'Hosts Analytics')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between mb-4 pb-1 gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.02em; font-family: sans-serif;">
                Hosts Analytics
            </h4>
            <p class="text-muted mb-0" style="font-size: 0.8rem; font-family: sans-serif;">
                Audit identification parameters, verification cycles, and account lifecycle interactions.
            </p>
        </div>

        <div class="text-start text-sm-end">
            <span class="text-muted" style="font-family: sans-serif; font-size: 0.75rem; background-color: #f3f4f6; padding: 0.4rem 0.75rem; border-radius: 6px; display: inline-block;">
                <i class="bi bi-arrow-clockwise me-1"></i> Sync Complete: Just now
            </span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-md-5 col-xl-4 d-flex">
            <div class="w-100 h-100">
                @include('admin.pages.dashboard.chart.verification')
            </div>
        </div>

        <div class="col-12 col-md-7 col-xl-8 d-flex">
            <div class="w-100 h-100">
                @include('admin.pages.dashboard.chart.host-trends')
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="w-100">
                @include('admin.pages.dashboard.chart.host-activity')
            </div>
        </div>
    </div>

</div>
@endsection