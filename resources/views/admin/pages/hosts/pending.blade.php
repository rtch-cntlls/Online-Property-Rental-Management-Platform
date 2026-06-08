@extends('layouts.admin')
@section('title', 'Pending Hosts')
@section('content')
@include('components.sweetAlert')
<div class="">
    @include('admin.pages.hosts.table', [
    'pageTitle' => 'Pending Hosts',
    'hosts' => $hosts
])
</div>
@endsection
