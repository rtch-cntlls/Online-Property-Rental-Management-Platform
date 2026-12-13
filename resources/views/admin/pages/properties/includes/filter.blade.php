@php
    $currentSearch = $searchQuery ?? request('search', '');
    $currentType = $activeType ?? request('type', '');
    $currentStatus = $activeStatus ?? request('status', '');

    $statusOptions = [
        ''          => 'All Statuses',
        'available' => 'Available',
        'occupied'  => 'Occupied',
        'suspended' => 'Suspended',
    ];

    $statusLabel = $statusOptions[$currentStatus] ?? 'All Statuses';
    $typeLabel = $currentType !== '' ? ucfirst((string) $currentType) : 'All Categories';

    $hasActiveFilters = ($currentSearch !== '') || ($currentType !== '') || ($currentStatus !== '');
@endphp

<div class="props-filter-bar mb-4">
    <form method="GET"
          action="{{ route('admin.properties.index') }}"
          class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center justify-content-between gap-2">

        @if($currentType !== '')
            <input type="hidden" name="type" value="{{ $currentType }}">
        @endif

        @if($currentStatus !== '')
            <input type="hidden" name="status" value="{{ $currentStatus }}">
        @endif

        <!-- Search Box -->
        <div class="props-search-wrap position-relative flex-grow-1">
            <i class="bi bi-search props-search-icon" aria-hidden="true"></i>
            <input type="text"
                   name="search"
                   value="{{ $currentSearch }}"
                   class="form-control props-search-input rounded-3 py-2 ps-5 pe-4"
                   placeholder="Search by title, address, host name, or ID..."
                   aria-label="Search properties">

            @if($currentSearch !== '')
                <a href="{{ route('admin.properties.index', array_filter([
                    'type'   => $currentType !== '' ? $currentType : null,
                    'status' => $currentStatus !== '' ? $currentStatus : null,
                ])) }}"
                   class="props-clear-btn text-decoration-none"
                   title="Clear search"
                   aria-label="Clear search">
                    <i class="bi bi-x-circle-fill"></i>
                </a>
            @endif
        </div>

        <!-- Category, Status & Reset Controls -->
        <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">

            <!-- Category Filter Dropdown -->
            <div class="dropdown">
                <button type="button"
                        id="typeFilterDropdown"
                        class="btn props-filter-btn rounded-3 px-3 py-2 d-inline-flex align-items-center justify-content-between gap-2"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="bi bi-grid props-filter-icon" aria-hidden="true"></i>
                        <span class="fw-semibold">{{ $typeLabel }}</span>
                        @if($currentType !== '')
                            <span class="props-active-dot" aria-hidden="true"></span>
                        @endif
                    </span>
                    <i class="bi bi-chevron-down small"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end props-dropdown-menu border rounded-3 py-1 mt-1"
                    aria-labelledby="typeFilterDropdown">
                    <li>
                        <span class="dropdown-header props-dropdown-header text-uppercase fw-bold">
                            Filter by Category
                        </span>
                    </li>
                    <li>
                        <a href="{{ route('admin.properties.index', array_filter([
                            'search' => $currentSearch !== '' ? $currentSearch : null,
                            'status' => $currentStatus !== '' ? $currentStatus : null,
                        ])) }}"
                           class="dropdown-item props-dropdown-item d-flex align-items-center justify-content-between py-2 px-3 {{ $currentType === '' ? 'is-selected' : '' }}">
                            <span>All Categories</span>
                            @if($currentType === '')
                                <i class="bi bi-check2"></i>
                            @endif
                        </a>
                    </li>
                    @if(!empty($allTypes))
                        <li><hr class="dropdown-divider my-1"></li>
                        @foreach($allTypes as $typeOption)
                            <li>
                                <a href="{{ route('admin.properties.index', array_filter([
                                    'search' => $currentSearch !== '' ? $currentSearch : null,
                                    'type'   => $typeOption,
                                    'status' => $currentStatus !== '' ? $currentStatus : null,
                                ])) }}"
                                   class="dropdown-item props-dropdown-item d-flex align-items-center justify-content-between py-2 px-3 {{ $currentType === $typeOption ? 'is-selected' : '' }}">
                                    <span>{{ ucfirst((string) $typeOption) }}</span>
                                    @if($currentType === $typeOption)
                                        <i class="bi bi-check2"></i>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    @endif
                </ul>
            </div>

            <!-- Status Filter Dropdown -->
            <div class="dropdown">
                <button type="button"
                        id="statusFilterDropdown"
                        class="btn props-filter-btn rounded-3 px-3 py-2 d-inline-flex align-items-center justify-content-between gap-2"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="bi bi-funnel props-filter-icon" aria-hidden="true"></i>
                        <span class="fw-semibold">{{ $statusLabel }}</span>
                        @if($currentStatus !== '')
                            <span class="props-active-dot" aria-hidden="true"></span>
                        @endif
                    </span>
                    <i class="bi bi-chevron-down small"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end props-dropdown-menu border rounded-3 py-1 mt-1"
                    aria-labelledby="statusFilterDropdown">
                    <li>
                        <span class="dropdown-header props-dropdown-header text-uppercase fw-bold">
                            Filter by Status
                        </span>
                    </li>
                    @foreach($statusOptions as $statusKey => $statusText)
                        <li>
                            <a href="{{ route('admin.properties.index', array_filter([
                                'search' => $currentSearch !== '' ? $currentSearch : null,
                                'type'   => $currentType !== '' ? $currentType : null,
                                'status' => $statusKey !== '' ? $statusKey : null,
                            ])) }}"
                               class="dropdown-item props-dropdown-item d-flex align-items-center justify-content-between py-2 px-3 {{ $currentStatus === $statusKey ? 'is-selected' : '' }}">
                                <span>{{ $statusText }}</span>
                                @if($currentStatus === $statusKey)
                                    <i class="bi bi-check2"></i>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if($hasActiveFilters)
                <a href="{{ route('admin.properties.index') }}"
                   class="btn props-reset-btn rounded-3 px-3 py-2 fw-semibold text-decoration-none">
                    Reset
                </a>
            @endif

        </div>
    </form>
</div>