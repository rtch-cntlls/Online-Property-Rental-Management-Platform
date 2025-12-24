@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="container-fluid py-4 px-5">
    <h3 class="mb-3 fw-bold">Overview Dashboard</h3>
    @include('admin.pages.dashboard.includes.cards')
    @include('admin.pages.dashboard.includes.recent-property')
    @include('admin.pages.dashboard.includes.table')
    @include('admin.pages.dashboard.chart.propertyTypes')
    @include('admin.pages.dashboard.chart.growth')
</div>
@endsection
