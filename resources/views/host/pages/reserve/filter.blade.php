<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 mb-2 border-bottom border-dark-subtle">
    <form action="{{ url()->current() }}" method="GET" id="filterForm" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1 m-0">
        
        <div class="position-relative" style="min-width: 280px; max-width: 100%;">
            <span class="position-absolute top-50 start-0 translate-middle-y ps-2 text-muted pointer-events-none" style="font-size: 0.85rem;">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" 
                   name="keyword" 
                   value="{{ request('keyword') }}" 
                   class="form-control form-control-sm bg-light-subtle border border-light-subtle shadow-none text-dark" 
                   placeholder="Search guests, properties..." 
                   style="font-size: 0.8rem; padding-left: 2.2rem; padding-right: 0.75rem; height: 36px; border-radius: 6px; font-weight: 500;">
        </div>

        <div class="position-relative">
            <select name="status" 
                    onchange="document.getElementById('filterForm').submit();"
                    class="form-select form-select-sm bg-white border border-light-subtle shadow-none text-secondary" 
                    style="font-size: 0.8rem; height: 36px; border-radius: 6px; font-weight: 500; padding-left: 0.75rem; padding-right: 2rem; cursor: pointer;">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Needs Review</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Declined</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <div class="position-relative">
            <select name="date_range" 
                    onchange="document.getElementById('filterForm').submit();"
                    class="form-select form-select-sm bg-white border border-light-subtle shadow-none text-secondary" 
                    style="font-size: 0.8rem; height: 36px; border-radius: 6px; font-weight: 500; padding-left: 0.75rem; padding-right: 2rem; cursor: pointer;">
                <option value="" {{ request('date_range') == '' ? 'selected' : '' }}>All time</option>
                <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Today</option>
                <option value="this_week" {{ request('date_range') == 'this_week' ? 'selected' : '' }}>This week</option>
                <option value="this_month" {{ request('date_range') == 'this_month' ? 'selected' : '' }}>This month</option>
                <option value="last_30_days" {{ request('date_range') == 'last_30_days' ? 'selected' : '' }}>Past 30 days</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-sm btn-dark d-md-none px-3 shadow-none" style="font-size: 0.8rem; height: 36px; border-radius: 6px; font-weight: 600;">
            Apply Filters
        </button>

        @if(request()->hasAny(['keyword', 'status', 'date_range']) && (request('keyword') != '' || (request('status') != '' && request('status') != 'all') || request('date_range') != ''))
            <a href="{{ url()->current() }}" 
               class="btn btn-sm btn-link text-decoration-none text-muted fw-medium d-inline-flex align-items-center justify-content-center gap-1 px-2" 
               style="font-size: 0.78rem; height: 36px;">
                <i class="bi bi-x-circle" style="font-size: 0.85rem;"></i> Clear filters
            </a>
        @endif

    </form>
</div>