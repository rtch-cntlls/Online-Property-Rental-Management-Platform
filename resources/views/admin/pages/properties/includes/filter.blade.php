<div class="py-3">
    <form method="GET" action="{{ route('admin.properties.index') }}" class="d-flex align-items-center justify-content-end gap-2">
        @php $currentType = request('type'); @endphp

        <div class="position-relative flex-grow-1">
            <div class="input-group shadow-sm rounded-3 overflow-hidden border app-search-box">
                <span class="input-group-text bg-white border-0 ps-3 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       class="form-control border-0 ps-2 py-2 shadow-none app-search-input" 
                       placeholder="Search listings or host name...">
                
                @if(request('search'))
                    <a href="{{ route('admin.properties.index', request()->only('type')) }}" 
                       class="btn bg-white border-0 text-muted pe-3 d-flex align-items-center" 
                       title="Clear search">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
        </div>

        <div class="dropdown">
            {{-- Mobile Dropdown Trigger --}}
            <button class="btn btn-white bg-white border shadow-sm rounded-3 d-sm-none d-flex align-items-center justify-content-center position-relative app-filter-btn" 
                    type="button" 
                    id="typeFilterDropdownMobile" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false"
                    title="Filter by Category">
                <i class="bi bi-funnel text-dark"></i>
                @if($currentType)
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-primary border border-light rounded-circle">
                        <span class="visually-hidden">Filter applied</span>
                    </span>
                @endif
            </button>

            {{-- Desktop Dropdown Trigger --}}
            <button class="btn btn-white bg-white border shadow-sm px-3 d-none d-sm-flex align-items-center justify-content-between gap-2 app-filter-btn" 
                    type="button" 
                    id="typeFilterDropdown" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false">
                <span class="d-flex align-items-center gap-2 text-secondary fw-medium">
                    <i class="bi bi-funnel text-dark"></i>
                    <span class="select-text">
                        {{ $currentType ? ucfirst($currentType) : 'All Categories' }}
                    </span>
                </span>
                <i class="bi bi-chevron-down small text-muted"></i>
            </button>

            {{-- Filter Options Menu (Scrollable) --}}
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-1 py-2 app-filter-menu overflow-y-auto" 
                style="max-height: 280px;" 
                aria-labelledby="typeFilterDropdown">
                <li>
                    <h6 class="dropdown-header text-uppercase fs-xs fw-bold text-muted tracking-wider select-text">Filter by Category</h6>
                </li>
                <li>
                    <a class="dropdown-item select-text d-flex align-items-center gap-2 py-2 px-3 {{ !$currentType ? 'active fw-semibold' : '' }}" 
                       href="{{ route('admin.properties.index', array_merge(request()->except('type', 'page'))) }}">
                        <i class="bi bi-grid-fill small text-muted"></i>
                        All Categories
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1 opacity-50"></li>
                @foreach($allTypes as $type)
                    <li>
                        <a class="dropdown-item select-text d-flex align-items-center gap-2 py-2 px-3 {{ $currentType == $type ? 'active fw-semibold' : '' }}" 
                           href="{{ route('admin.properties.index', array_merge(request()->except('type', 'page'), ['type' => $type])) }}">
                            <span class="d-inline-block rounded-circle p-1 bg-secondary"></span>
                            {{ ucfirst($type) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </form>
</div>