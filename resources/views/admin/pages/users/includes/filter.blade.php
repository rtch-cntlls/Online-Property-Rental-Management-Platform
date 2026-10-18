<div class="mb-4 mt-3 mt-md-4">
    <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex align-items-center justify-content-end gap-2">
        @php $currentRole = request('role'); @endphp

        <div class="position-relative flex-grow-1">
            <div class="input-group shadow-sm rounded-3 overflow-hidden border app-search-box">
                <span class="input-group-text bg-white border-0 ps-3 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       class="form-control form-control-sm  border-0 ps-2 py-2 shadow-none" 
                       placeholder="Filter by name, email or ID...">
                
                @if(request('search'))
                    <a href="{{ route('admin.users.index', request()->only('role')) }}" 
                       class="btn bg-white border-0 text-muted pe-3 d-flex align-items-center" 
                       title="Clear search">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
        </div>

        <div class="dropdown">
            <button class="btn btn-white bg-white border shadow-sm rounded-3 d-sm-none d-flex align-items-center justify-content-center position-relative app-filter-btn" 
                    type="button" 
                    id="roleFilterDropdownMobile" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false"
                    title="Filter by Role">
                <i class="bi bi-funnel text-dark"></i>
                @if($currentRole)
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-primary border border-light rounded-circle">
                        <span class="visually-hidden">Filter applied</span>
                    </span>
                @endif
            </button>

            <button class="btn btn-white bg-white border shadow-sm px-3 d-none d-sm-flex align-items-center justify-content-between gap-2 app-filter-btn" 
                    type="button" 
                    id="roleFilterDropdown" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false">
                <span class="d-flex align-items-center gap-2 text-secondary fw-medium">
                    <i class="bi bi-funnel text-dark"></i>
                    <span class="select-text">
                        @switch($currentRole)
                            @case('user') Standard Users @break
                            @case('host') Hosts @break
                            @default All Roles
                        @endswitch
                    </span>
                </span>
                <i class="bi bi-chevron-down small text-muted"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-1 py-2 app-filter-menu" aria-labelledby="roleFilterDropdown">
                <li>
                    <h6 class="dropdown-header text-uppercase fs-xs fw-bold text-muted tracking-wider select-text">Filter by Role</h6>
                </li>
                <li>
                    <a class="dropdown-item select-text d-flex align-items-center gap-2 py-2 px-3 {{ !$currentRole ? 'active fw-semibold' : '' }}" 
                       href="{{ route('admin.users.index', array_merge(request()->except('role', 'page'))) }}">
                        <i class="bi bi-grid-fill small text-muted"></i>
                        All Roles
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1 opacity-50"></li>
                <li>
                    <a class="dropdown-item select-text d-flex align-items-center gap-2 py-2 px-3 {{ $currentRole === 'user' ? 'active fw-semibold' : '' }}" 
                       href="{{ route('admin.users.index', array_merge(request()->except('role', 'page'), ['role' => 'user'])) }}">
                        <span class="d-inline-block rounded-circle p-1 bg-secondary"></span>
                        Standard Users
                    </a>
                </li>
                <li>
                    <a class="dropdown-item select-text d-flex align-items-center gap-2 py-2 px-3 {{ $currentRole === 'host' ? 'active fw-semibold' : '' }}" 
                       href="{{ route('admin.users.index', array_merge(request()->except('role', 'page'), ['role' => 'host'])) }}">
                        <span class="d-inline-block rounded-circle p-1 bg-success"></span>
                        Hosts
                    </a>
                </li>
            </ul>
        </div>
    </form>
</div>