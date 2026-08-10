@extends('layouts.host')

@section('title', 'Host Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="bg-light mb-4 border-0 rounded-0 shadow-xs p-2">
                <h5 class="fw-bold text-dark tracking-tight mb-1">
                    @php
                        $hour = date('H');
                        if ($hour < 12) {
                            $greeting = 'Good morning';
                        } elseif ($hour < 18) {
                            $greeting = 'Good afternoon';
                        } else {
                            $greeting = 'Good evening';
                        }
                    @endphp
                    {{ $greeting }}, {{ Auth::user()->name ?? 'Host' }}
                </h5>
                <p class="text-muted mb-0" style="font-size: 0.825rem;">
                    Here is a summary of your property performance and active operations.
                </p>
            </div>
            @include('host.pages.dashboard.includes.cards')
        </div>
        
        <div class="col-12 col-lg-4">
            @include('host.pages.dashboard.analytics.propertyPerformance')
        </div>
    </div>
    
    <hr class="my-4">
    
    <div class="row g-4">
        <div class="col-12">
            @include('host.pages.dashboard.includes.recent')
        </div>
        
        <hr class="my-4">
        
        <div class="col-12">
            @include('host.pages.dashboard.analytics.revenue')
        </div>
        
        <hr class="my-4">
        
        <div class="col-12 col-lg-6">
            @include('host.pages.dashboard.analytics.status')
        </div>
        <div class="col-12 col-lg-6">
            @include('host.pages.dashboard.analytics.propertyOccupancy')
        </div>
    </div>
    
</div>
@endsection