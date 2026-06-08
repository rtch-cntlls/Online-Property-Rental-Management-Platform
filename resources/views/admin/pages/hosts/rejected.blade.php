@extends('layouts.admin')
@section('title', 'Rejected Hosts')
@section('content')
@include('components.sweetAlert')
<div class="">
    @include('admin.pages.hosts.table', [
    'pageTitle' => 'Rejected Hosts',
    'hosts' => $hosts
])
</div>
@endsection
