@extends('layouts.guest')

@section('content')
<div class="container p-4 p-lg-0 px-lg-5 mt-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold">Available Properties</h5>
            <p class="text-muted">Showing {{ $properties->total() }} results for your search</p>
        </div>
    </div>
    @if($properties->isEmpty())
        <div class="text-center py-5">
            <h5>No results found</h5>
            <p>Try adjusting your filters to find what you're looking for.</p>
            <a href="{{ url('/') }}">Clear All Filters</a>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($properties as $property)
                <div class="col">
                    @include('components.property-card', ['property' => $property])
                </div>
            @endforeach
        </div>
        <div class="mt-5 d-flex justify-content-center">
            {{ $properties->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection