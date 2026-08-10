<div class="py-4">
    <div class="">
        <form method="GET" action="{{ route('admin.properties.index') }}" class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <select name="type" class="form-select border-light-subtle bg-light-subtle text-secondary">
                    <option value="">All Categories</option>
                    @foreach($allTypes as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>

                <button class="btn btn-dark btn-sm px-3 d-inline-flex align-items-center" type="submit">
                    Apply
                </button>
                @if(request('search') || request('type'))
                    <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-secondary btn-sm px-2 d-inline-flex align-items-center" style="border-radius: 6px; height: 32px; font-size: 0.78rem;">
                        Clear
                    </a>
                @endif
            </div>

            <div class="input-group app-search-box">
                <span class="input-group-text bg-white border-end-0 ps-2 app-search-icon">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       class="form-control border-start-0 ps-1 shadow-none app-search-input" 
                       placeholder="Search listings or host name...">
            </div>
        </form>
    </div>
</div>