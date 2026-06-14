@extends('layouts.admin')

@section('title', 'Admin Dashboard Workspace')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex align-items-center justify-content-between mb-4 pb-2">
        <div>
            <h4 class="fw-bold text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.02em; font-family: sans-serif;">
                Overview Dashboard
            </h4>
            <p class="text-muted mb-0" style="font-size: 0.8rem; font-family: sans-serif;">
                Real-time operational metrics, list monitoring, and system growth trajectories.
            </p>
        </div>
        
        <div>
            <button type="button" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-2" 
                    style="border: 1px solid #e5e7eb; background-color: #ffffff; color: #374151; font-size: 0.75rem; padding: 0.5rem 0.75rem; border-radius: 6px;">
                <i class="bi bi-download"></i> Export Data
            </button>
        </div>
    </div>

   
    <div class="row g-4">
        <div class="col-4 mb-2">
            @include('admin.pages.dashboard.includes.cards')
        </div>
        <div class="col-8 mb-2">
            @include('admin.pages.dashboard.includes.recent-property')
        </div>
        
    </div>
    <div class="row g-4 mb-4">
        <div class="col-12">
            @include('admin.pages.dashboard.chart.growth')
        </div>
    </div>
    <div class="row g-4 mb-4">
        
        
        <div class="col-6">
            @include('admin.pages.dashboard.includes.property-distribution')
        </div>
        <div class="col-6">
            @include('admin.pages.dashboard.chart.propertyTypes')
        </div>
        <div class="col-12">
            @include('admin.pages.dashboard.includes.recent-hosts')
        </div>
    </div>

</div>
@endsection