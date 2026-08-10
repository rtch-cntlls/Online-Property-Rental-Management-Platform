<div>
    <div class="mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center justify-content-between gap-3">
    
            <div class="d-flex align-items-center p-1 rounded-2 gap-1 overflow-x-auto app-tab-bar">
                @php $currentRole = request('role'); @endphp
                <a href="{{ route('admin.users.index', array_merge(request()->except('role', 'page'))) }}" 
                   class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 app-tab-item {{ !$currentRole ? 'app-tab-active' : '' }}">
                    All Users
                </a>
                <a href="{{ route('admin.users.index', array_merge(request()->except('role', 'page'), ['role' => 'user'])) }}" 
                   class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 app-tab-item {{ $currentRole === 'user' ? 'app-tab-active app-text-default' : '' }}">
                    <span class="d-inline-block rounded-circle me-1 app-dot app-dot-default"></span>
                    Standard Users
                </a>
                <a href="{{ route('admin.users.index', array_merge(request()->except('role', 'page'), ['role' => 'host'])) }}" 
                   class="btn btn-sm text-nowrap fw-semibold border-0 px-3 py-1 rounded-2 app-tab-item {{ $currentRole === 'host' ? 'app-tab-active app-text-success' : '' }}">
                    <span class="d-inline-block rounded-circle me-1 app-dot app-dot-success"></span>
                    Hosts
                </a>
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex align-items-center gap-2">
                @if(request('role'))
                    <input type="hidden" name="role" value="{{ request('role') }}">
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
                    <a href="{{ route('admin.users.index', request()->only('role')) }}" class="btn btn-sm bg-white app-btn-icon" title="Clear search">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </form>

        </div>
    </div>
</div>