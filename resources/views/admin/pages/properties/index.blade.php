@extends('layouts.admin')
@section('title', 'Properties')
@section('content')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 mb-3 border-bottom border-light-subtle">
    <div>
        <h5 class="fw-bold text-dark mb-0.5" style="letter-spacing: -0.01em; font-size: 1.15rem;">Property List</h5>
        <p class="text-muted mb-0" style="font-size: 0.78rem;">View and manage all host listings across the platform.</p>
    </div>
    
    <form method="GET" class="d-flex align-items-center gap-2">
        <div class="position-relative">
            <i class="bi bi-search position-absolute text-muted" style="left: 10px; top: 50%; transform: translateY(-50%); font-size: 0.75rem;"></i>
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="form-control form-control-sm border-light-subtle bg-light-subtle" 
                   style="border-radius: 6px; padding-left: 28px; font-size: 0.78rem; min-width: 220px; height: 32px;" 
                   placeholder="Search listings...">
        </div>
        
        <div>
            <select name="type" class="form-select form-select-sm border-light-subtle bg-light-subtle text-secondary" style="border-radius: 6px; font-size: 0.78rem; height: 32px;">
                <option value="">All Categories</option>
                @foreach($allTypes as $type)
                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="d-flex gap-1">
            <button class="btn btn-dark btn-sm px-2.5 d-inline-flex align-items-center" type="submit" style="border-radius: 6px; height: 32px; font-size: 0.78rem; font-weight: 500;">
                Apply
            </button>
            <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-secondary btn-sm px-2.5 d-inline-flex align-items-center" style="border-radius: 6px; height: 32px; font-size: 0.78rem;">
                Clear
            </a>
        </div>
    </form>
</div>

<div class="card border-light-subtle shadow-sm" style="border-radius: 8px; background: #ffffff;">
    <div class="card-body p-0">
        @if($properties->count())
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.78rem;">
                    <thead class="table-light text-secondary fw-semibold text-uppercase" style="background-color: #f8fafc; font-size: 0.68rem; letter-spacing: 0.03em;">
                        <tr>
                            <th class="ps-3 py-2.5" style="width: 35%;">Property Details</th>
                            <th class="py-2.5" style="width: 20%;">Host Account</th>
                            <th class="py-2.5" style="width: 12%;">Type</th>
                            <th class="py-2.5" style="width: 13%;">Price / Night</th>
                            <th class="py-2.5" style="width: 12%;">Status</th>
                            <th class="py-2.5" style="width: 13%;">Posted Date</th>
                            <th class="pe-3 py-2.5 text-end" style="width: 10%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody style="color: #334155;">
                        @foreach($properties as $property)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td class="ps-3 py-2" style="max-width: 240px;">
                                    <div class="fw-semibold text-dark text-truncate" title="{{ $property->title }}">
                                        {{ $property->title }}
                                    </div>
                                    <div class="text-muted text-truncate" style="font-size: 0.72rem;" title="{{ $property->full_address }}">
                                        {{ $property->full_address }}
                                    </div>
                                </td>
                                
                                <td class="py-2">
                                    <div class="fw-medium text-dark">{{ $property->user->name ?? 'System User' }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $property->user->email ?? '-' }}</div>
                                </td>
                                
                                <td class="py-2">
                                    <span class="text-secondary fw-medium px-2 py-0.5" style="background-color: #f1f5f9; border-radius: 4px; font-size: 0.72rem;">
                                        {{ ucfirst($property->type) }}
                                    </span>
                                </td>
                                
                                <td class="py-2 fw-medium text-dark">
                                    ₱{{ number_format($property->price_per_night, 2) }}
                                </td>
                                
                                <td class="py-2">
                                    @if($property->status === 'active')
                                        <span class="d-inline-flex align-items-center gap-1.5 fw-medium text-success">
                                            <span class="d-inline-block rounded-circle" style="width: 5px; height: 5px; background-color: #10b981;"></span>
                                            Active
                                        </span>
                                    @elseif($property->status === 'pending')
                                        <span class="d-inline-flex align-items-center gap-1.5 fw-medium text-warning">
                                            <span class="d-inline-block rounded-circle" style="width: 5px; height: 5px; background-color: #f59e0b;"></span>
                                            Reviewing
                                        </span>
                                    @else
                                        <span class="d-inline-flex align-items-center gap-1.5 fw-medium text-muted">
                                            <span class="d-inline-block rounded-circle" style="width: 5px; height: 5px; background-color: #94a3b8;"></span>
                                            Suspended
                                        </span>
                                    @endif
                                </td>
                                
                                <td class="py-2 text-muted" style="font-size: 0.75rem;">
                                    {{ $property->created_at->format('M d, Y') }}
                                </td>
                                
                                <td class="pe-3 py-2 text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="#" class="btn btn-sm btn-light border px-1.5 py-0.5" title="Inspect" style="font-size: 0.72rem; border-radius: 4px; background: #ffffff;">
                                            <i class="bi bi-eye text-secondary"></i>
                                        </a>
                                        @if($property->status !== 'active')
                                            <button type="button" class="btn btn-sm btn-light border px-1.5 py-0.5 text-success" title="Approve" style="font-size: 0.72rem; border-radius: 4px; background: #ffffff;">
                                                <i class="bi bi-check"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-light border px-1.5 py-0.5 text-danger" title="Suspend" style="font-size: 0.72rem; border-radius: 4px; background: #ffffff;">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-3 py-2 border-top border-light-subtle d-flex align-items-center justify-content-between" style="background-color: #fafafa;">
                <div class="text-muted" style="font-size: 0.72rem;">
                    Displaying {{ $properties->firstItem() }}-{{ $properties->lastItem() }} of {{ $properties->total() }} records
                </div>
                <div class="pagination-sm-override" style="font-size: 0.72rem;">
                    {{ $properties->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            <div class="text-center py-5 px-3">
                <i class="bi bi-building-dash text-muted mb-2 d-block" style="font-size: 1.5rem;"></i>
                <div class="fw-medium text-dark" style="font-size: 0.85rem;">No properties found</div>
                <p class="text-muted mx-auto mb-2.5" style="max-width: 280px; font-size: 0.72rem;">No items match your search strings or category filter flags.</p>
                <a href="{{ route('admin.properties.index') }}" class="btn btn-xs btn-outline-secondary px-2.5 py-1" style="border-radius: 4px; font-size: 0.72rem;">Reset Filters</a>
            </div>
        @endif
    </div>
</div>

<style>
    .pagination-sm-override .pagination { margin-bottom: 0 !important; gap: 2px; }
    .pagination-sm-override .page-link { padding: 0.25rem 0.5rem !important; font-size: 0.72rem !important; border-radius: 4px !important; }
</style>

@endsection