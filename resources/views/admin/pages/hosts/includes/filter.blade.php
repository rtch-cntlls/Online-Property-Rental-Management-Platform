<div class="mb-4 mt-3 mt-md-0">
    <form method="GET" action="{{ route('admin.hosts.index') }}" class="d-flex align-items-center justify-content-end gap-2">
        @php $currentStatus = request('status'); @endphp

        <div class="position-relative flex-grow-1">
            <div class="input-group shadow-sm rounded-3 overflow-hidden border app-search-box ">
                <span class="input-group-text bg-white border-0 ps-3 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       class="form-control form-control-sm border-0 ps-2 py-2 shadow-none" 
                       placeholder="Search name, email, or ID...">
                
                @if(request('search'))
                    <a href="{{ route('admin.hosts.index', request()->only('status')) }}" 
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
                    id="statusFilterDropdownMobile" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false"
                    title="Filter by Status">
                <i class="bi bi-funnel text-dark"></i>
                @if($currentStatus)
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-primary border border-light rounded-circle">
                        <span class="visually-hidden">Filter applied</span>
                    </span>
                @endif
            </button>

            <button class="btn btn-white bg-white border shadow-sm  px-3 d-none d-sm-flex align-items-center justify-content-between gap-2 app-filter-btn" 
                    type="button" 
                    id="statusFilterDropdown" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false">
                <span class="d-flex align-items-center gap-2 text-secondary fw-medium">
                    <i class="bi bi-funnel text-dark"></i>
                    <span class="select-text">
                        @switch($currentStatus)
                            @case('pending') Pending @break
                            @case('approved') Approved @break
                            @case('rejected') Rejected @break
                            @default All Statuses
                        @endswitch
                    </span>
                </span>
                <i class="bi bi-chevron-down small text-muted"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0  mt-1 py-2 app-filter-menu" aria-labelledby="statusFilterDropdown">
                <li>
                    <h6 class="dropdown-header text-uppercase fs-xs fw-bold text-muted tracking-wider select-text">Filter by Status</h6>
                </li>
                <li>
                    <a class="dropdown-item select-text d-flex align-items-center gap-2 py-2 px-3 {{ !$currentStatus ? 'active fw-semibold' : '' }}" 
                       href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'))) }}">
                        <i class="bi bi-grid-fill small text-muted"></i>
                        All Statuses
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1 opacity-50"></li>
                <li>
                    <a class="dropdown-item select-text d-flex align-items-center gap-2 py-2 px-3 {{ $currentStatus === 'pending' ? 'active fw-semibold' : '' }}" 
                       href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'), ['status' => 'pending'])) }}">
                        <span class="d-inline-block rounded-circle p-1 bg-warning"></span>
                        Pending
                    </a>
                </li>
                <li>
                    <a class="dropdown-item select-text d-flex align-items-center gap-2 py-2 px-3 {{ $currentStatus === 'approved' ? 'active fw-semibold' : '' }}" 
                       href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'), ['status' => 'approved'])) }}">
                        <span class="d-inline-block rounded-circle p-1 bg-success"></span>
                        Approved
                    </a>
                </li>
                <li>
                    <a class="dropdown-item select-text d-flex align-items-center gap-2 py-2 px-3 {{ $currentStatus === 'rejected' ? 'active fw-semibold' : '' }}" 
                       href="{{ route('admin.hosts.index', array_merge(request()->except('status', 'page'), ['status' => 'rejected'])) }}">
                        <span class="d-inline-block rounded-circle p-1 bg-danger"></span>
                        Rejected
                    </a>
                </li>
            </ul>
        </div>
    </form>
</div>