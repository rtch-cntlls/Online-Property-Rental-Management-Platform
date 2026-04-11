@extends('layouts.admin')
@section('title', 'Rejected Hosts')
@section('content')
@include('components.sweetAlert')
<div class="container-fluid px-5 py-4">
    @include('admin.pages.hosts.table', [
    'pageTitle' => 'Rejected Hosts',
    'hosts' => $hosts
])
</div>
@endsection
