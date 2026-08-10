<div>
    <div class="py-4">
        <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center justify-content-between gap-3">
    
            <div class="d-flex align-items-center p-1 rounded-2 gap-1 overflow-x-auto app-tab-bar">
                @php $currentStatus = request('status'); @endphp
                <a href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'))) }}" 
                   class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 app-tab-item {{ !$currentStatus ? 'app-tab-active' : '' }}">
                    All Statuses
                </a>
                <a href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'), ['status' => 'pending'])) }}" 
                   class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 app-tab-item {{ $currentStatus === 'pending' ? 'app-tab-active app-text-pending' : '' }}">
                    <span class="d-inline-block rounded-circle me-1 app-dot app-dot-pending"></span>
                    Pending
                </a>
                <a href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'), ['status' => 'approved'])) }}" 
                   class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 app-tab-item {{ $currentStatus === 'approved' ? 'app-tab-active app-text-approved' : '' }}">
                    <span class="d-inline-block rounded-circle me-1 app-dot app-dot-approved"></span>
                    Approved
                </a>
                <a href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'), ['status' => 'rejected'])) }}" 
                   class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 app-tab-item {{ $currentStatus === 'rejected' ? 'app-tab-active app-text-rejected' : '' }}">
                    <span class="d-inline-block rounded-circle me-1 app-dot app-dot-rejected"></span>
                    Rejected
                </a>
            </div>
            <form method="GET" action="{{ route('admin.hosts.index') }}" class="d-flex align-items-center gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif

                <div class="input-group app-search-box">
                    <span class="input-group-text bg-white border-end-0 ps-2 app-search-icon">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           class="form-control border-start-0 ps-1 shadow-none app-search-input" 
                           placeholder="Filter by name, email or ID...">
                </div>

                @if(request('search'))
                    <a href="{{ route('admin.hosts.index', request()->only('status')) }}" class="btn btn-sm bg-white app-btn-icon" title="Clear search">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </form>

        </div>
    </div>
</div>