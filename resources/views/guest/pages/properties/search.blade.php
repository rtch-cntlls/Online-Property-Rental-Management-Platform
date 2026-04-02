@extends('layouts.guest')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Available Properties</h2>
            <p class="text-muted">Showing {{ $properties->total() }} results for your search</p>
        </div>
    </div>
    @if($properties->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-search-location fa-4x text-muted mb-3"></i>
            <h3>No results found</h3>
            <p>Try adjusting your filters to find what you're looking for.</p>
            <a href="{{ url('/') }}" class="btn btn-primary rounded-pill">Clear All Filters</a>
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