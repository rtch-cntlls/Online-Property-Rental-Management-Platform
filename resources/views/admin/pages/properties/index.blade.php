@extends('layouts.admin')
@section('title', 'Properties')
@section('content')
<div class="container-fluid px-5 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Properties</h3>
            <p class="text-muted small mb-0">All listed properties on the platform</p>
        </div>
        <form method="GET" class="g-3 d-flex align-items-center gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search title or host">
            </div>
            <div>
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    @foreach($allTypes as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </div>            
            <div>
                <button class="btn btn-primary btn-sm rounded-pill px-4" type="submit"><i class="bi bi-search me-1"></i> Filter</button>
                <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Reset</a>
            </div>
        </form>
    </div>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            @if($properties->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Property</th>
                                <th>Host</th>
                                <th>Type</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Posted At</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @foreach($properties as $property)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $property->title }}</div>
                                        <div class="text-muted small">{{ $property->full_address }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $property->user->name ?? '-' }}</div>
                                        <div class="text-muted small">{{ $property->user->email ?? '' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark rounded-pill px-3">
                                            {{ ucfirst($property->type) }}
                                        </span>
                                    </td>
                                    <td class="fw-semibold">
                                        ₱{{ number_format($property->price_per_night, 2) }}
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill px-3
                                            {{ $property->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($property->status ?? 'inactive') }}
                                        </span>
                                    </td>
                                    <td>{{ $property->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3">
                    {{ $properties->links('pagination::bootstrap-5') }}
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <img src="{{ asset('images/empty.png') }}" width="220" class="mb-3">
                    <p class="mb-0">No properties found</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
