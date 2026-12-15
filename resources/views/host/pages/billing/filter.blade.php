@php
    $currentKeyword = trim((string) request('keyword', ''));
    $currentStatus = (string) request('status', 'all');
    $currentRange = (string) request('date_range', '');

    $statusOptions = [
        'all'       => 'All Settlements',
        'confirmed' => 'Paid',
        'approved'  => 'Pending',
    ];

    $rangeOptions = [
        ''             => 'Any Timestamp',
        'today'        => 'Today',
        'this_week'    => 'This week',
        'this_month'   => 'This month',
        'last_30_days' => 'Past 30 days',
    ];

    if (!array_key_exists($currentStatus, $statusOptions)) {
        $currentStatus = 'all';
    }

    if (!array_key_exists($currentRange, $rangeOptions)) {
        $currentRange = '';
    }

    $activeStatusLabel = $statusOptions[$currentStatus];
    $activeRangeLabel = $rangeOptions[$currentRange];

    $hasActiveFilter = $currentKeyword !== ''
        || $currentStatus !== 'all'
        || $currentRange !== '';
@endphp

<div class="py-2 mb-3">
    <form action="{{ route('host.billing.index') }}"
          method="GET"
          id="filterForm"
          class="d-flex flex-wrap align-items-center gap-2 m-0">

        <input type="hidden" name="status" id="filterStatusInput" value="{{ $currentStatus }}">
        <input type="hidden" name="date_range" id="filterRangeInput" value="{{ $currentRange }}">

        <!-- Keyword Search -->
        <div class="host-filter-search position-relative flex-grow-1 flex-sm-grow-0">
            <label for="billingKeywordInput" class="visually-hidden">
                Search guest profile, email, or unit
            </label>
            <i class="bi bi-search host-filter-search-icon"></i>
            <input id="billingKeywordInput"
                   type="text"
                   name="keyword"
                   value="{{ $currentKeyword }}"
                   class="form-control form-control-sm host-filter-input rounded-3 bg-white border"
                   placeholder="Search guest profile, email, or unit...">
        </div>

        <!-- Settlement Dropdown -->
        <div class="host-dd position-relative">
            <input type="checkbox" id="billingStatusDdToggle" class="host-dd-state" aria-hidden="true">

            <label for="billingStatusDdToggle"
                   class="host-dd-trigger rounded-3 border bg-white d-inline-flex align-items-center justify-content-between gap-3">
                <span class="d-inline-flex align-items-center gap-2">
                    <i class="bi bi-funnel host-dd-icon"></i>
                    <span class="host-dd-label fw-semibold">{{ $activeStatusLabel }}</span>
                </span>
                <i class="bi bi-chevron-down host-dd-chevron"></i>
            </label>

            <label for="billingStatusDdToggle" class="host-dd-backdrop" aria-hidden="true"></label>

            <div class="host-dd-menu rounded-3 border bg-white p-1" role="menu">
                @foreach($statusOptions as $val => $label)
                    @php
                        $isSelected = $currentStatus === (string) $val;
                    @endphp
                    <button type="button"
                            data-filter-target="filterStatusInput"
                            data-filter-toggle="billingStatusDdToggle"
                            data-filter-value="{{ $val }}"
                            role="menuitemradio"
                            aria-checked="{{ $isSelected ? 'true' : 'false' }}"
                            class="host-dd-option rounded-2 w-100 d-flex align-items-center justify-content-between gap-2 text-start {{ $isSelected ? 'is-selected' : '' }}">
                        <span>{{ $label }}</span>
                        @if($isSelected)
                            <i class="bi bi-check2 host-dd-check"></i>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Timestamp Dropdown -->
        <div class="host-dd position-relative">
            <input type="checkbox" id="billingRangeDdToggle" class="host-dd-state" aria-hidden="true">

            <label for="billingRangeDdToggle"
                   class="host-dd-trigger rounded-3 border bg-white d-inline-flex align-items-center justify-content-between gap-3">
                <span class="d-inline-flex align-items-center gap-2">
                    <i class="bi bi-calendar3 host-dd-icon"></i>
                    <span class="host-dd-label fw-semibold">{{ $activeRangeLabel }}</span>
                </span>
                <i class="bi bi-chevron-down host-dd-chevron"></i>
            </label>

            <label for="billingRangeDdToggle" class="host-dd-backdrop" aria-hidden="true"></label>

            <div class="host-dd-menu rounded-3 border bg-white p-1" role="menu">
                @foreach($rangeOptions as $val => $label)
                    @php
                        $isSelected = $currentRange === (string) $val;
                    @endphp
                    <button type="button"
                            data-filter-target="filterRangeInput"
                            data-filter-toggle="billingRangeDdToggle"
                            data-filter-value="{{ $val }}"
                            role="menuitemradio"
                            aria-checked="{{ $isSelected ? 'true' : 'false' }}"
                            class="host-dd-option rounded-2 w-100 d-flex align-items-center justify-content-between gap-2 text-start {{ $isSelected ? 'is-selected' : '' }}">
                        <span>{{ $label }}</span>
                        @if($isSelected)
                            <i class="bi bi-check2 host-dd-check"></i>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <button type="submit"
                class="btn btn-sm host-filter-submit-btn rounded-3 px-3 py-2 fw-semibold">
            Search
        </button>

        @if($hasActiveFilter)
            <a href="{{ route('host.billing.index') }}"
               class="btn btn-sm host-filter-clear-btn rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-1">
                <i class="bi bi-x-circle"></i>
                <span>Clear filters</span>
            </a>
        @endif
    </form>
</div>