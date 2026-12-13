@php
    $currentRole = $activeRole ?? request('role');
    $currentSort = $activeSort ?? request('sort', 'newest');
    $currentSearch = $searchQuery ?? request('search', '');

    $allowedSorts = ['newest', 'oldest', 'name_asc', 'name_desc', 'verified_first'];
    if (!in_array($currentSort, $allowedSorts, true)) {
        $currentSort = 'newest';
    }

    $roleLabel = match ($currentRole) {
        'user' => 'Standard Users',
        'host' => 'Hosts',
        default => 'All Roles',
    };

    $sortLabel = match ($currentSort) {
        'oldest'         => 'Oldest First',
        'name_asc'       => 'Name (A–Z)',
        'name_desc'      => 'Name (Z–A)',
        'verified_first' => 'Verified First',
        default          => 'Newest First',
    };

    $baseQuery = array_filter([
        'search' => $currentSearch !== '' ? $currentSearch : null,
        'role'   => $currentRole ?: null,
        'sort'   => $currentSort !== 'newest' ? $currentSort : null,
    ]);

    $sortOptions = [
        'newest'         => 'Newest First',
        'oldest'         => 'Oldest First',
        'name_asc'       => 'Name (A–Z)',
        'name_desc'      => 'Name (Z–A)',
        'verified_first' => 'Verified First',
    ];

    $exportParams = array_filter([
        'search' => $currentSearch !== '' ? $currentSearch : null,
        'role'   => $currentRole ?: null,
        'sort'   => ($currentSort ?? 'newest') !== 'newest' ? $currentSort : null,
    ])
@endphp

<div class="users-filter-bar mb-4">
    <form method="GET"
          action="{{ route('admin.users.index') }}"
          class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center justify-content-between gap-2">

        @if($currentRole)
            <input type="hidden" name="role" value="{{ $currentRole }}">
        @endif

        @if($currentSort !== 'newest')
            <input type="hidden" name="sort" value="{{ $currentSort }}">
        @endif

        <!-- Search Input -->
        <div class="users-search-wrap position-relative flex-grow-1">
            <i class="bi bi-search users-search-icon" aria-hidden="true"></i>
            <input type="text"
                   name="search"
                   value="{{ $currentSearch }}"
                   class="form-control users-search-input rounded-3 py-2 ps-5 pe-5"
                   placeholder="Search by name, email, or ID..."
                   aria-label="Search users">

            @if($currentSearch !== '')
                <a href="{{ route('admin.users.index', array_filter(['role' => $currentRole ?: null, 'sort' => $currentSort !== 'newest' ? $currentSort : null])) }}"
                   class="users-clear-btn text-decoration-none"
                   title="Clear search"
                   aria-label="Clear search">
                    <i class="bi bi-x-circle-fill"></i>
                </a>
            @endif
        </div>

        <!-- Role & Sort Controls -->
        <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">

            <!-- Role Filter Dropdown -->
            <div class="dropdown">
                <button type="button"
                        id="roleFilterDropdown"
                        class="btn users-filter-btn border rounded-3 px-3 py-2 d-inline-flex align-items-center justify-content-between gap-2"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="bi bi-funnel users-filter-icon"></i>
                        <span class="fw-semibold small">{{ $roleLabel }}</span>
                        @if($currentRole)
                            <span class="users-active-dot" aria-hidden="true"></span>
                        @endif
                    </span>
                    <i class="bi bi-chevron-down small"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end users-dropdown-menu border rounded-3 py-1 mt-1"
                    aria-labelledby="roleFilterDropdown">
                    <li>
                        <span class="dropdown-header users-dropdown-header text-uppercase fw-bold">
                            Filter by Role
                        </span>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index', array_filter(['search' => $currentSearch !== '' ? $currentSearch : null, 'sort' => $currentSort !== 'newest' ? $currentSort : null])) }}"
                           class="dropdown-item users-dropdown-item d-flex align-items-center justify-content-between py-2 px-3 {{ !$currentRole ? 'is-selected' : '' }}">
                            <span>All Roles</span>
                            @if(!$currentRole)
                                <i class="bi bi-check2"></i>
                            @endif
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a href="{{ route('admin.users.index', array_filter(['search' => $currentSearch !== '' ? $currentSearch : null, 'role' => 'user', 'sort' => $currentSort !== 'newest' ? $currentSort : null])) }}"
                           class="dropdown-item users-dropdown-item d-flex align-items-center justify-content-between py-2 px-3 {{ $currentRole === 'user' ? 'is-selected' : '' }}">
                            <span>Standard Users</span>
                            @if($currentRole === 'user')
                                <i class="bi bi-check2"></i>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index', array_filter(['search' => $currentSearch !== '' ? $currentSearch : null, 'role' => 'host', 'sort' => $currentSort !== 'newest' ? $currentSort : null])) }}"
                           class="dropdown-item users-dropdown-item d-flex align-items-center justify-content-between py-2 px-3 {{ $currentRole === 'host' ? 'is-selected' : '' }}">
                            <span>Hosts</span>
                            @if($currentRole === 'host')
                                <i class="bi bi-check2"></i>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Sort Filter Dropdown -->
            <div class="dropdown">
                <button type="button"
                        id="sortFilterDropdown"
                        class="btn users-filter-btn border rounded-3 px-3 py-2 d-inline-flex align-items-center justify-content-between gap-2"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="bi bi-sort-down users-filter-icon"></i>
                        <span class="fw-semibold small">{{ $sortLabel }}</span>
                        @if($currentSort !== 'newest')
                            <span class="users-active-dot" aria-hidden="true"></span>
                        @endif
                    </span>
                    <i class="bi bi-chevron-down small"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end users-dropdown-menu border rounded-3 py-1 mt-1"
                    aria-labelledby="sortFilterDropdown">
                    <li>
                        <span class="dropdown-header users-dropdown-header text-uppercase fw-bold">
                            Sort Directory By
                        </span>
                    </li>
                    @foreach($sortOptions as $sortKey => $sortText)
                        @php
                            $sortUrlParams = array_filter([
                                'search' => $currentSearch !== '' ? $currentSearch : null,
                                'role'   => $currentRole ?: null,
                                'sort'   => $sortKey !== 'newest' ? $sortKey : null,
                            ]);
                        @endphp
                        <li>
                            <a href="{{ route('admin.users.index', $sortUrlParams) }}"
                               class="dropdown-item users-dropdown-item d-flex align-items-center justify-content-between py-2 px-3 {{ $currentSort === $sortKey ? 'is-selected' : '' }}">
                                <span>{{ $sortText }}</span>
                                @if($currentSort === $sortKey)
                                    <i class="bi bi-check2"></i>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if($currentSearch !== '' || $currentRole || $currentSort !== 'newest')
                <a href="{{ route('admin.users.index') }}"
                   class="btn users-reset-btn rounded-3 px-3 py-2 fw-semibold text-decoration-none">
                    Reset
                </a>
            @endif

        </div>
    </form>
</div>