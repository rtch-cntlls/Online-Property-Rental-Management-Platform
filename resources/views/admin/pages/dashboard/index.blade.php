@extends('layouts.admin')

@section('title', 'Admin Dashboard Workspace')

@section('content')
<div class="px-md-3 px-0">
    
    <div class="mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h5 class="fw-bold m-0 text-dark text-uppercase">
                        Platform Overview
                    </h5>
                </div>
                 <p class="m-0 text-secondary small">
                    Real-time liquidity, asset density, and volumetric growth analytics across real estate vectors.
                </p>
            </div>
        </div>
    </div><hr>

    <div class="row g-4 mb-4">
        <div class="col-md-4 d-flex">
            @include('admin.pages.dashboard.includes.cards')
        </div>
        
        <div class="col-md-8 d-flex">
            <div class="card border rounded-4 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4">
                    @include('admin.pages.dashboard.includes.recent-hosts')
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-12">
            <div class="card border rounded-4 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4">
                    @include('admin.pages.dashboard.includes.recent-property')
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card border rounded-4 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4">
                    @include('admin.pages.dashboard.chart.growth')
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-6 d-flex">
            <div class="card border rounded-4 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4">
                    @include('admin.pages.dashboard.includes.property-distribution')
                </div>
            </div>
        </div>

        <div class="col-md-6 d-flex">
            <div class="card border rounded-4 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4">
                    @include('admin.pages.dashboard.chart.propertyTypes')
                </div>
            </div>
        </div>
    </div>

</div>
@endsection