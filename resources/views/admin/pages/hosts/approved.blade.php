@extends('layouts.admin')
@section('title', 'Approved Hosts')
@section('content')
@include('components.sweetAlert')
<div class="">
    @include('admin.pages.hosts.table', [
    'pageTitle' => 'Approved Hosts',
    'hosts' => $hosts
])
</div>
@endsection
