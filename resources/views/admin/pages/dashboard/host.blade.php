@extends('layouts.admin')
@section('title', 'Hosts Analytics')
@section('content')
<div class="container-fluid py-4 px-5">
    <h3 class="fw-bold mb-3">Hosts Analytics</h3>
    <div class="row g-4">
        @include('admin.pages.dashboard.chart.verification')
        @include('admin.pages.dashboard.chart.host-trends')
        @include('admin.pages.dashboard.chart.host-activity')
    </div>
</div>
@endsection
