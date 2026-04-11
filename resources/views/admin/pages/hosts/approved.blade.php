@extends('layouts.admin')
@section('title', 'Approved Hosts')
@section('content')
@include('components.sweetAlert')
<div class="container-fluid px-5 py-4">
    @include('admin.pages.hosts.table', [
    'pageTitle' => 'Approved Hosts',
    'hosts' => $hosts
])
</div>
@endsection
