@extends('layouts.admin')

@section('title', 'Admin Dashboard Workspace')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="fw-bold text-dark mb-0" style="font-size: 1.35rem; letter-spacing: -0.02em;">
                        Platform Overview
                    </h4>
                    <span class="badge rounded-pill" style="background-color: rgba(34, 197, 94, 0.1); color: #16a34a; font-size: 0.68rem; font-weight: 600; padding: 4px 10px;">
                        ● System Live
                    </span>
                </div>
                <p class="mb-0" style="color: #64748b; font-size: 0.8rem;">
                    Real-time liquidity, asset density, and volumetric growth analytics across real estate vectors.
                </p>
            </div>
            
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-dark btn-sm fw-semibold d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white border-0 shadow-xs hover-opacity" 
                        style="font-size: 0.75rem;">
                    <i class="bi bi-download" style="font-size: 0.8rem;"></i> Export Snapshot
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-4 d-flex">
            <div class="card border-0 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    @include('admin.pages.dashboard.includes.cards')
                </div>
            </div>
        </div>
        
        <div class="col-xl-8 d-flex">
            <div class="card border-0 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4">
                    @include('admin.pages.dashboard.chart.growth')
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-6 d-flex">
            <div class="card border-0 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4">
                    @include('admin.pages.dashboard.includes.property-distribution')
                </div>
            </div>
        </div>

        <div class="col-xl-6 d-flex">
            <div class="card border-0 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4">
                    @include('admin.pages.dashboard.chart.propertyTypes')
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-12">
            <div class="card border-0 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4">
                    @include('admin.pages.dashboard.includes.recent-property')
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card border-0 shadow-sm w-100 overflow-hidden">
                <div class="card-body p-4">
                    @include('admin.pages.dashboard.includes.recent-hosts')
                </div>
            </div>
        </div>
    </div>

</div>
@endsection