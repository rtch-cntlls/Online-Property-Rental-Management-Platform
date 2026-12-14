@php
    $currentStatus = $status ?? request('status', '');
    $currentSearch = $search ?? request('search', '');
    $currentSort = $sort ?? request('sort', 'newest');

    $allowedSorts = ['newest', 'oldest', 'name_asc', 'name_desc', 'most_properties'];
    if (!in_array($currentSort, $allowedSorts, true)) {
        $currentSort = 'newest';
    }

    $statusOptions = [
        ''         => 'All Statuses',
        'pending'  => 'Pending Review',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    $sortOptions = [
        'newest'          => 'Newest First',
        'oldest'          => 'Oldest First',
        'name_asc'        => 'Name (A–Z)',
        'name_desc'       => 'Name (Z–A)',
        'most_properties' => 'Most Properties',
    ];

    $statusLabel = $statusOptions[$currentStatus] ?? 'All Statuses';
    $sortLabel = $sortOptions[$currentSort] ?? 'Newest First';
    $hasActiveFilters = ($currentStatus !== '') || ($currentSearch !== '') || ($currentSort !== 'newest');
@endphp

<div class="hosts-filter-bar mb-4">
    <form method="GET"
          action="{{ route('admin.hosts.index') }}"
          class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center justify-content-between gap-2">

        @if($currentStatus !== '')
            <input type="hidden" name="status" value="{{ $currentStatus }}">
        @endif

        @if($currentSort !== 'newest')
            <input type="hidden" name="sort" value="{{ $currentSort }}">
        @endif

        <!-- Search Box -->
        <div class="hosts-search-wrap position-relative flex-grow-1">
            <i class="bi bi-search hosts-search-icon" aria-hidden="true"></i>
            <input type="text"
                   name="search"
                   value="{{ $currentSearch }}"
                   class="form-control hosts-search-input rounded-3 py-2 ps-5 pe-4"
                   placeholder="Search host name, email, or ID..."
                   aria-label="Search hosts">

            @if($currentSearch !== '')
                <a href="{{ route('admin.hosts.index', array_filter([
                    'status' => $currentStatus !== '' ? $currentStatus : null,
                    'sort'   => $currentSort !== 'newest' ? $currentSort : null,
                ])) }}"
                   class="hosts-clear-btn text-decoration-none"
                   title="Clear search"
                   aria-label="Clear search">
                    <i class="bi bi-x-circle-fill"></i>
                </a>
            @endif
        </div>

        <!-- Status, Sort & Reset Controls -->
        <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">

            <!-- Status Filter Dropdown -->
            <div class="dropdown">
                <button type="button"
                        id="statusFilterDropdown"
                        class="btn hosts-filter-btn rounded-3 px-3 py-2 d-inline-flex align-items-center justify-content-between gap-2"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="bi bi-funnel hosts-filter-icon" aria-hidden="true"></i>
                        <span class="fw-semibold">{{ $statusLabel }}</span>
                        @if($currentStatus !== '')
                            <span class="hosts-active-dot" aria-hidden="true"></span>
                        @endif
                    </span>
                    <i class="bi bi-chevron-down small"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end hosts-dropdown-menu border rounded-3 py-1 mt-1"
                    aria-labelledby="statusFilterDropdown">
                    <li>
                        <span class="dropdown-header hosts-dropdown-header text-uppercase fw-bold">
                            Filter by Status
                        </span>
                    </li>
                    @foreach($statusOptions as $statusKey => $statusText)
                        @if($statusKey === 'pending')
                            <li><hr class="dropdown-divider my-1"></li>
                        @endif
                        <li>
                            <a href="{{ route('admin.hosts.index', array_filter([
                                'search' => $currentSearch !== '' ? $currentSearch : null,
                                'status' => $statusKey !== '' ? $statusKey : null,
                                'sort'   => $currentSort !== 'newest' ? $currentSort : null,
                            ])) }}"
                               class="dropdown-item hosts-dropdown-item d-flex align-items-center justify-content-between py-2 px-3 {{ $currentStatus === $statusKey ? 'is-selected' : '' }}">
                                <span class="d-inline-flex align-items-center gap-2">
                                    @if($statusKey !== '')
                                        <span class="hosts-dot is-{{ $statusKey }}"></span>
                                    @endif
                                    <span>{{ $statusText }}</span>
                                </span>
                                @if($currentStatus === $statusKey)
                                    <i class="bi bi-check2"></i>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Sort Filter Dropdown -->
            <div class="dropdown">
                <button type="button"
                        id="sortFilterDropdown"
                        class="btn hosts-filter-btn rounded-3 px-3 py-2 d-inline-flex align-items-center justify-content-between gap-2"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="bi bi-sort-down hosts-filter-icon" aria-hidden="true"></i>
                        <span class="fw-semibold">{{ $sortLabel }}</span>
                        @if($currentSort !== 'newest')
                            <span class="hosts-active-dot" aria-hidden="true"></span>
                        @endif
                    </span>
                    <i class="bi bi-chevron-down small"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end hosts-dropdown-menu border rounded-3 py-1 mt-1"
                    aria-labelledby="sortFilterDropdown">
                    <li>
                        <span class="dropdown-header hosts-dropdown-header text-uppercase fw-bold">
                            Sort Hosts By
                        </span>
                    </li>
                    @foreach($sortOptions as $sortKey => $sortText)
                        <li>
                            <a href="{{ route('admin.hosts.index', array_filter([
                                'search' => $currentSearch !== '' ? $currentSearch : null,
                                'status' => $currentStatus !== '' ? $currentStatus : null,
                                'sort'   => $sortKey !== 'newest' ? $sortKey : null,
                            ])) }}"
                               class="dropdown-item hosts-dropdown-item d-flex align-items-center justify-content-between py-2 px-3 {{ $currentSort === $sortKey ? 'is-selected' : '' }}">
                                <span>{{ $sortText }}</span>
                                @if($currentSort === $sortKey)
                                    <i class="bi bi-check2"></i>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if($hasActiveFilters)
                <a href="{{ route('admin.hosts.index') }}"
                   class="btn hosts-reset-btn rounded-3 px-3 py-2 fw-semibold text-decoration-none">
                    Reset
                </a>
            @endif

        </div>
    </form>
</div>