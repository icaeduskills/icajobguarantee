@extends('administrator.layouts.admin')

@section('content')
<div class="col-12">
    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session()->get('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session()->get('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Summary Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold text-muted">Total Mappings</span>
                        <div class="avatar avatar-sm bg-label-primary rounded p-2">
                            <i class="bx bx-map-pin fs-4"></i>
                        </div>
                    </div>
                    <h3 class="card-title mb-1 text-primary fw-bold">{{ number_format($stats['total_records'] ?? 0) }}</h3>
                    <small class="text-muted">All pincode-center rows</small>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold text-muted">Unique Pincodes</span>
                        <div class="avatar avatar-sm bg-label-info rounded p-2">
                            <i class="bx bx-hash fs-4 text-info"></i>
                        </div>
                    </div>
                    <h3 class="card-title mb-1 text-info fw-bold">{{ number_format($stats['unique_pincodes'] ?? 0) }}</h3>
                    <small class="text-muted">Distinct postal codes</small>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold text-muted">Mapped Cities</span>
                        <div class="avatar avatar-sm bg-label-warning rounded p-2">
                            <i class="bx bx-buildings fs-4 text-warning"></i>
                        </div>
                    </div>
                    <h3 class="card-title mb-1 text-warning fw-bold">{{ number_format($stats['mapped_cities'] ?? 0) }}</h3>
                    <small class="text-muted">Cities covered</small>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold text-muted">Mapped Centers</span>
                        <div class="avatar avatar-sm bg-label-success rounded p-2">
                            <i class="bx bx-store fs-4 text-success"></i>
                        </div>
                    </div>
                    <h3 class="card-title mb-1 text-success fw-bold">{{ number_format($stats['mapped_centers'] ?? 0) }}</h3>
                    <small class="text-muted">Centers with pincodes</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Master List Card -->
    <div class="card">
        <form id="filterForm" method="GET" action="{{ route('admin-pincodes') }}">
            <input type="hidden" name="sort_by" value="{{ request('sort_by', 'id') }}">
            <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'desc') }}">

            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom pb-3 mb-2">
                <div class="card-title mb-0 me-1">
                    <h5 class="mb-0 text-primary fw-bold">
                        <i class="bx bx-map-pin me-1"></i> Pincode Master List
                        <span class="badge bg-label-primary ms-2">{{ number_format($pincodes->total()) }} Records</span>
                    </h5>
                </div>
                <div class="search-filter d-flex flex-wrap gap-2 align-items-center">
                    <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                        @foreach ([25, 50, 100, 250, 500] as $size)
                            <option value="{{ $size }}" {{ (int) request('per_page', 50) === $size ? 'selected' : '' }}>
                                {{ $size }} / page
                            </option>
                        @endforeach
                    </select>
                    <div class="input-group input-group-merge input-group-sm" style="min-width: 240px; max-width: 320px;">
                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search pincode, city, state, center..."
                            value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bx bx-filter-alt me-1"></i> Apply
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse"
                        data-bs-target="#advancedFilters" aria-expanded="false" aria-controls="advancedFilters">
                        <i class="bx bx-slider-alt me-1"></i> Filters
                    </button>
                    <a href="{{ route('admin-pincodes') }}" class="btn btn-outline-danger btn-sm">
                        <i class="bx bx-reset me-1"></i> Reset
                    </a>
                    <button type="button" onclick="exportCsv()" class="btn btn-success btn-sm">
                        <i class="bx bx-download me-1"></i> Export CSV
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#importPincodeModal">
                        <i class="bx bx-upload me-1"></i> Import CSV
                    </button>
                    <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addPincodeModal">
                        <i class="bx bx-plus me-1"></i> Add Pincode
                    </button>
                </div>
            </div>

            @php
                $normalizeFilter = static function (string $key): array {
                    $raw = request($key);
                    if (is_null($raw) || $raw === '') {
                        return [];
                    }
                    $items = is_array($raw) ? $raw : explode(',', (string) $raw);
                    return array_values(array_unique(array_filter(
                        array_map(static fn ($v) => trim((string) $v), $items),
                        static fn ($v) => $v !== ''
                    )));
                };

                $selectedStates = $normalizeFilter('state_id');
                $selectedCities = $normalizeFilter('city_id');
                $selectedCenters = $normalizeFilter('center_id');

                $hasFilters = request()->filled('pincode')
                    || !empty($selectedStates)
                    || !empty($selectedCities)
                    || !empty($selectedCenters)
                    || request()->filled('center_status')
                    || request()->filled('region')
                    || request()->filled('created_from')
                    || request()->filled('created_to');
            @endphp

            <div class="card-body pt-2 pb-0">
                <div class="collapse {{ $hasFilters ? 'show' : '' }}" id="advancedFilters">
                    <div class="p-3 rounded border mb-3 shadow-sm bg-light bg-opacity-50">
                        <h6 class="mb-3 fw-semibold text-secondary">
                            <i class="bx bx-filter me-1"></i> Filter Pincode Master
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label small fw-medium text-muted mb-1">Pincode(s)</label>
                                <input type="text" name="pincode" value="{{ request('pincode') }}"
                                    class="form-control form-control-sm" placeholder="e.g. 560062 or 560062, 380058">
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label small fw-medium text-muted mb-1">State (Multi-select)</label>
                                <div class="dropdown ms-dropdown" id="ms_state" data-placeholder="All States" data-unit="States">
                                    <button type="button"
                                        class="form-select form-select-sm text-start text-truncate ms-toggle"
                                        data-bs-toggle="dropdown"
                                        data-bs-auto-close="outside"
                                        aria-expanded="false">
                                        All States
                                    </button>
                                    <div class="dropdown-menu w-100 p-2 shadow-sm" style="min-width: 260px;">
                                        <div class="input-group input-group-sm mb-2">
                                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                                            <input type="text" class="form-control ms-search" placeholder="Search state...">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none ms-select-all">Select All</button>
                                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-danger ms-clear">Clear</button>
                                            </div>
                                            <small class="text-muted ms-count">0 selected</small>
                                        </div>
                                        <div class="ms-options" style="max-height: 200px; overflow-y: auto;">
                                            @foreach ($states as $state)
                                                <label class="dropdown-item rounded px-2 py-1 d-flex align-items-center gap-2 mb-0 ms-option"
                                                    data-label="{{ strtolower($state->name) }}">
                                                    <input type="checkbox"
                                                        class="form-check-input mt-0 flex-shrink-0 ms-checkbox"
                                                        name="state_id[]"
                                                        value="{{ $state->id }}"
                                                        data-text="{{ $state->name }}"
                                                        {{ in_array((string) $state->id, $selectedStates, true) ? 'checked' : '' }}>
                                                    <span class="text-truncate">{{ $state->name }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label small fw-medium text-muted mb-1">City (Multi-select)</label>
                                <div class="dropdown ms-dropdown" id="ms_city" data-placeholder="All Cities" data-unit="Cities">
                                    <button type="button"
                                        class="form-select form-select-sm text-start text-truncate ms-toggle"
                                        data-bs-toggle="dropdown"
                                        data-bs-auto-close="outside"
                                        aria-expanded="false">
                                        All Cities
                                    </button>
                                    <div class="dropdown-menu w-100 p-2 shadow-sm" style="min-width: 260px;">
                                        <div class="input-group input-group-sm mb-2">
                                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                                            <input type="text" class="form-control ms-search" placeholder="Search city...">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none ms-select-all">Select All</button>
                                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-danger ms-clear">Clear</button>
                                            </div>
                                            <small class="text-muted ms-count">0 selected</small>
                                        </div>
                                        <div class="ms-options" style="max-height: 200px; overflow-y: auto;">
                                            @foreach ($cities as $city)
                                                @php
                                                    $cityHidden = !empty($selectedStates) && !in_array((string) $city->state_id, $selectedStates, true);
                                                @endphp
                                                <label class="dropdown-item rounded px-2 py-1 d-flex align-items-center gap-2 mb-0 ms-option {{ $cityHidden ? 'd-none' : '' }}"
                                                    data-label="{{ strtolower($city->name) }}"
                                                    data-state-id="{{ $city->state_id }}"
                                                    data-state-hidden="{{ $cityHidden ? '1' : '0' }}">
                                                    <input type="checkbox"
                                                        class="form-check-input mt-0 flex-shrink-0 ms-checkbox"
                                                        name="city_id[]"
                                                        value="{{ $city->id }}"
                                                        data-text="{{ $city->name }}"
                                                        {{ in_array((string) $city->id, $selectedCities, true) ? 'checked' : '' }}>
                                                    <span class="text-truncate">{{ $city->name }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label small fw-medium text-muted mb-1">Center (Multi-select)</label>
                                <div class="dropdown ms-dropdown" id="ms_center" data-placeholder="All Centers" data-unit="Centers">
                                    <button type="button"
                                        class="form-select form-select-sm text-start text-truncate ms-toggle"
                                        data-bs-toggle="dropdown"
                                        data-bs-auto-close="outside"
                                        aria-expanded="false">
                                        All Centers
                                    </button>
                                    <div class="dropdown-menu w-100 p-2 shadow-sm" style="min-width: 280px;">
                                        <div class="input-group input-group-sm mb-2">
                                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                                            <input type="text" class="form-control ms-search" placeholder="Search center name or code...">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none ms-select-all">Select All</button>
                                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-danger ms-clear">Clear</button>
                                            </div>
                                            <small class="text-muted ms-count">0 selected</small>
                                        </div>
                                        <div class="ms-options" style="max-height: 200px; overflow-y: auto;">
                                            <label class="dropdown-item rounded px-2 py-1 d-flex align-items-center gap-2 mb-0 ms-option"
                                                data-label="unassigned no center">
                                                <input type="checkbox"
                                                    class="form-check-input mt-0 flex-shrink-0 ms-checkbox"
                                                    name="center_id[]"
                                                    value="unassigned"
                                                    data-text="Unassigned / No Center"
                                                    {{ in_array('unassigned', $selectedCenters, true) ? 'checked' : '' }}>
                                                <span class="text-truncate">Unassigned / No Center</span>
                                            </label>
                                            @foreach ($centers as $center)
                                                @php
                                                    $centerLabel = $center->name . ($center->code ? " ({$center->code})" : '');
                                                @endphp
                                                <label class="dropdown-item rounded px-2 py-1 d-flex align-items-center gap-2 mb-0 ms-option"
                                                    data-label="{{ strtolower($centerLabel) }}">
                                                    <input type="checkbox"
                                                        class="form-check-input mt-0 flex-shrink-0 ms-checkbox"
                                                        name="center_id[]"
                                                        value="{{ $center->id }}"
                                                        data-text="{{ $centerLabel }}"
                                                        {{ in_array((string) $center->id, $selectedCenters, true) ? 'checked' : '' }}>
                                                    <span class="text-truncate">{{ $centerLabel }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label small fw-medium text-muted mb-1">Center Status</label>
                                <select name="center_status" class="form-select form-select-sm">
                                    <option value="">All Statuses</option>
                                    <option value="1" {{ request('center_status') === '1' ? 'selected' : '' }}>Active (Publish)</option>
                                    <option value="0" {{ request('center_status') === '0' ? 'selected' : '' }}>Private</option>
                                    <option value="-1" {{ request('center_status') === '-1' ? 'selected' : '' }}>Closed</option>
                                    <option value="deleted" {{ request('center_status') === 'deleted' ? 'selected' : '' }}>Deleted</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label small fw-medium text-muted mb-1">Region</label>
                                <select name="region" class="form-select form-select-sm">
                                    <option value="">All Regions</option>
                                    @foreach ($regions as $region)
                                        <option value="{{ $region }}" {{ request('region') === $region ? 'selected' : '' }}>
                                            {{ $region }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label small fw-medium text-muted mb-1">Created From</label>
                                <input type="date" name="created_from" value="{{ request('created_from') }}"
                                    class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label small fw-medium text-muted mb-1">Created To</label>
                                <input type="date" name="created_to" value="{{ request('created_to') }}"
                                    class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        @php
            $currentSortBy = request('sort_by', 'id');
            $currentSortDir = strtolower((string) request('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $sortUrl = function (string $col) use ($currentSortBy, $currentSortDir) {
                $nextDir = ($currentSortBy === $col && $currentSortDir === 'asc') ? 'desc' : 'asc';
                return request()->fullUrlWithQuery(['sort_by' => $col, 'sort_dir' => $nextDir, 'page' => 1]);
            };
            $sortIcon = function (string $col) use ($currentSortBy, $currentSortDir) {
                if ($currentSortBy !== $col) {
                    return 'bx-sort-alt-2 text-muted opacity-50';
                }
                return $currentSortDir === 'asc' ? 'bx-up-arrow-alt text-primary' : 'bx-down-arrow-alt text-primary';
            };
        @endphp

        <div class="card-body pt-2">
            <div class="table-responsive mb-4">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>
                                <a href="{{ $sortUrl('id') }}" class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">
                                    ID <i class="bx {{ $sortIcon('id') }}"></i>
                                </a>
                            </th>
                            <th>
                                <a href="{{ $sortUrl('name') }}" class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">
                                    Pincode <i class="bx {{ $sortIcon('name') }}"></i>
                                </a>
                            </th>
                            <th>
                                <a href="{{ $sortUrl('city_name') }}" class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">
                                    City <i class="bx {{ $sortIcon('city_name') }}"></i>
                                </a>
                            </th>
                            <th>
                                <a href="{{ $sortUrl('state_name') }}" class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">
                                    State / Region <i class="bx {{ $sortIcon('state_name') }}"></i>
                                </a>
                            </th>
                            <th>
                                <a href="{{ $sortUrl('center_name') }}" class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">
                                    Center <i class="bx {{ $sortIcon('center_name') }}"></i>
                                </a>
                            </th>
                            <th>Center Status</th>
                            <th>
                                <a href="{{ $sortUrl('created_at') }}" class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">
                                    Created At <i class="bx {{ $sortIcon('created_at') }}"></i>
                                </a>
                            </th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pincodes as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    <span class="badge bg-label-primary fs-6 fw-semibold">{{ $item->name }}</span>
                                </td>
                                <td>{{ $item->city_name ?? '—' }}</td>
                                <td>
                                    <div>{{ $item->state_name ?? '—' }}</div>
                                    @if (!empty($item->state_region))
                                        <small class="text-muted">{{ $item->state_region }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if (!empty($item->center_name))
                                        <div class="fw-medium">
                                            @if (!empty($item->center_uuid) && empty($item->center_deleted_at))
                                                <a href="{{ route('admin-view-center', $item->center_uuid) }}" class="text-heading">
                                                    {{ $item->center_name }}
                                                </a>
                                            @else
                                                {{ $item->center_name }}
                                            @endif
                                        </div>
                                        @if (!empty($item->center_code))
                                            <small class="text-muted">Code: {{ $item->center_code }}</small>
                                        @endif
                                    @else
                                        <span class="text-muted">Unassigned</span>
                                    @endif
                                </td>
                                <td>
                                    @if (!empty($item->center_deleted_at))
                                        <span class="badge bg-label-danger">Deleted</span>
                                    @elseif ((string) $item->center_status === '1')
                                        <span class="badge bg-label-success">Active</span>
                                    @elseif ((string) $item->center_status === '0')
                                        <span class="badge bg-label-warning">Private</span>
                                    @elseif ((string) $item->center_status === '-1')
                                        <span class="badge bg-label-secondary">Closed</span>
                                    @else
                                        <span class="badge bg-label-secondary">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $item->created_at ? date('d M, Y', strtotime($item->created_at)) : '—' }}
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button"
                                        class="btn btn-sm btn-icon btn-outline-primary edit-pincode-btn"
                                        title="Edit Pincode"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-state-id="{{ $item->state_id }}"
                                        data-city-id="{{ $item->city_id }}"
                                        data-center-id="{{ $item->center_id }}">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button type="button"
                                        class="btn btn-sm btn-icon btn-outline-danger"
                                        title="Delete Pincode"
                                        onclick="confirmDeletePincode({{ $item->id }}, '{{ $item->name }}')">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="bx bx-map-pin fs-3 d-block mb-1"></i>
                                    No pincode records found matching your filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 pt-2 border-top">
                <div class="text-muted small">
                    @if ($pincodes->total() > 0)
                        Showing {{ number_format($pincodes->firstItem()) }} to {{ number_format($pincodes->lastItem()) }} of {{ number_format($pincodes->total()) }} entries
                    @else
                        Showing 0 entries
                    @endif
                </div>
                <div class="pagination mb-0">
                    {{ $pincodes->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Delete Form (avoids nested forms) -->
<form id="deletePincodeForm" method="POST" action="{{ route('admin-delete-pincode') }}" style="display: none;">
    @csrf
    @method('DELETE')
    <input type="hidden" name="id" id="delete_pincode_id">
</form>

<!-- Add Pincode Modal -->
<div class="modal fade" id="addPincodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin-create-pincode') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bx bx-plus-circle me-1 text-primary"></i> Add New Pincode
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="add_pincode_name">Pincode <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="add_pincode_name" class="form-control"
                            maxlength="6" pattern="\d{6}" placeholder="Enter 6-digit pincode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="add_center_id">Center <span class="text-danger">*</span></label>
                        <select name="center_id" id="add_center_id" class="form-select" required>
                            <option value="">Select Center</option>
                            @foreach ($centers as $center)
                                <option value="{{ $center->id }}"
                                    data-city-id="{{ $center->city_id }}"
                                    data-state-id="{{ $center->state_id }}">
                                    {{ $center->name }}{{ $center->code ? " ({$center->code})" : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="add_state_id">State</label>
                        <select id="add_state_id" class="form-select">
                            <option value="">All States</option>
                            @foreach ($states as $state)
                                <option value="{{ $state->id }}">{{ $state->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="add_city_id">City <span class="text-danger">*</span></label>
                        <select name="city_id" id="add_city_id" class="form-select" required>
                            <option value="">Select City</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Pincode</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Pincode Modal -->
<div class="modal fade" id="editPincodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin-update-pincode') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="edit_pincode_id">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bx bx-edit me-1 text-primary"></i> Edit Pincode
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="edit_pincode_name">Pincode <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_pincode_name" class="form-control"
                            maxlength="6" pattern="\d{6}" placeholder="Enter 6-digit pincode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="edit_center_id">Center <span class="text-danger">*</span></label>
                        <select name="center_id" id="edit_center_id" class="form-select" required>
                            <option value="">Select Center</option>
                            @foreach ($centers as $center)
                                <option value="{{ $center->id }}"
                                    data-city-id="{{ $center->city_id }}"
                                    data-state-id="{{ $center->state_id }}">
                                    {{ $center->name }}{{ $center->code ? " ({$center->code})" : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="edit_state_id">State</label>
                        <select id="edit_state_id" class="form-select">
                            <option value="">All States</option>
                            @foreach ($states as $state)
                                <option value="{{ $state->id }}">{{ $state->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="edit_city_id">City <span class="text-danger">*</span></label>
                        <select name="city_id" id="edit_city_id" class="form-select" required>
                            <option value="">Select City</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Pincode</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Import Pincodes CSV Modal -->
<div class="modal fade" id="importPincodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin-import-pincodes') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bx bx-upload me-1 text-primary"></i> Import Pincodes (CSV)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="import_center_id">Center <span class="text-danger">*</span></label>
                        <select name="center_id" id="import_center_id" class="form-select" required>
                            <option value="">Select Center</option>
                            @foreach ($centers as $center)
                                <option value="{{ $center->id }}"
                                    data-city-id="{{ $center->city_id }}"
                                    data-state-id="{{ $center->state_id }}">
                                    {{ $center->name }}{{ $center->code ? " ({$center->code})" : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="import_city_id">City <span class="text-danger">*</span></label>
                        <select name="city_id" id="import_city_id" class="form-select" required>
                            <option value="">Select City</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="pincode_file">CSV File <span class="text-danger">*</span></label>
                        <input type="file" name="pincode_file" id="pincode_file" class="form-control" accept=".csv,.txt" required>
                        <div class="form-text">
                            First column must contain 6-digit pincodes.
                            <a href="{{ url('/assets/administrator/files/pincode.csv') }}" target="_blank">Download sample CSV</a>
                        </div>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="replace_existing" value="1" id="replace_existing">
                        <label class="form-check-label" for="replace_existing">
                            Replace existing pincodes mapped to this center
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload & Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    const allCities = @json($cities);

    function populateCitySelect(citySelect, stateId, selectedCityId, placeholderText) {
        if (!citySelect) return;
        const currentVal = selectedCityId !== undefined ? String(selectedCityId) : String(citySelect.value || '');
        citySelect.innerHTML = '';

        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = placeholderText;
        citySelect.appendChild(defaultOpt);

        allCities.forEach(function (city) {
            if (!stateId || String(city.state_id) === String(stateId)) {
                const opt = document.createElement('option');
                opt.value = city.id;
                opt.textContent = city.name;
                if (currentVal && String(city.id) === currentVal) {
                    opt.selected = true;
                }
                citySelect.appendChild(opt);
            }
        });
    }

    function bindCenterAndStateSync(centerSelectId, stateSelectId, citySelectId, cityPlaceholder) {
        const centerSelect = document.getElementById(centerSelectId);
        const stateSelect = stateSelectId ? document.getElementById(stateSelectId) : null;
        const citySelect = document.getElementById(citySelectId);

        if (stateSelect && citySelect) {
            stateSelect.addEventListener('change', function () {
                populateCitySelect(citySelect, this.value, '', cityPlaceholder);
            });
        }

        if (centerSelect && citySelect) {
            centerSelect.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                if (!selectedOption) return;
                const centerStateId = selectedOption.getAttribute('data-state-id') || '';
                const centerCityId = selectedOption.getAttribute('data-city-id') || '';
                if (stateSelect) {
                    stateSelect.value = centerStateId;
                }
                populateCitySelect(citySelect, centerStateId, centerCityId, cityPlaceholder);
            });
        }
    }

    function exportCsv() {
        const form = document.getElementById('filterForm');
        const existing = document.getElementById('export_field');
        if (existing) existing.remove();

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'export';
        input.value = 'csv';
        input.id = 'export_field';
        form.appendChild(input);
        form.submit();

        setTimeout(function () {
            const el = document.getElementById('export_field');
            if (el) el.remove();
        }, 1000);
    }

    function confirmDeletePincode(id, pincode) {
        if (!confirm('Are you sure you want to delete pincode "' + pincode + '"?')) {
            return;
        }
        document.getElementById('delete_pincode_id').value = id;
        document.getElementById('deletePincodeForm').submit();
    }

    function refreshMultiSelect(container) {
        if (!container) return;
        const toggleBtn = container.querySelector('.ms-toggle');
        const countEl = container.querySelector('.ms-count');
        const placeholder = container.getAttribute('data-placeholder') || 'All';
        const unit = container.getAttribute('data-unit') || 'items';
        const checked = Array.from(container.querySelectorAll('.ms-checkbox:checked'));
        const labels = checked.map(cb => cb.getAttribute('data-text') || cb.value);

        if (countEl) {
            countEl.textContent = checked.length + ' selected';
        }
        if (toggleBtn) {
            if (labels.length === 0) {
                toggleBtn.textContent = placeholder;
                toggleBtn.title = '';
                toggleBtn.classList.remove('border-primary', 'text-primary', 'fw-medium');
            } else if (labels.length <= 2) {
                toggleBtn.textContent = labels.join(', ');
                toggleBtn.title = labels.join(', ');
                toggleBtn.classList.add('border-primary', 'text-primary', 'fw-medium');
            } else {
                toggleBtn.textContent = labels.length + ' ' + unit + ' selected';
                toggleBtn.title = labels.join(', ');
                toggleBtn.classList.add('border-primary', 'text-primary', 'fw-medium');
            }
        }
    }

    function applyOptionSearch(container) {
        if (!container) return;
        const searchInput = container.querySelector('.ms-search');
        const term = searchInput ? searchInput.value.trim().toLowerCase() : '';
        container.querySelectorAll('.ms-option').forEach(function (opt) {
            const stateHidden = opt.getAttribute('data-state-hidden') === '1';
            const label = opt.getAttribute('data-label') || '';
            const matchesSearch = term === '' || label.indexOf(term) !== -1;
            opt.classList.toggle('d-none', stateHidden || !matchesSearch);
        });
    }

    function syncCityFilterWithStates() {
        const stateContainer = document.getElementById('ms_state');
        const cityContainer = document.getElementById('ms_city');
        if (!stateContainer || !cityContainer) return;

        const selectedStateIds = Array.from(stateContainer.querySelectorAll('.ms-checkbox:checked'))
            .map(cb => String(cb.value));

        cityContainer.querySelectorAll('.ms-option').forEach(function (opt) {
            const cityStateId = String(opt.getAttribute('data-state-id') || '');
            const allowed = selectedStateIds.length === 0 || selectedStateIds.includes(cityStateId);
            opt.setAttribute('data-state-hidden', allowed ? '0' : '1');
            if (!allowed) {
                const cb = opt.querySelector('.ms-checkbox');
                if (cb) cb.checked = false;
            }
        });

        applyOptionSearch(cityContainer);
        refreshMultiSelect(cityContainer);
    }

    function initMultiSelect(container, onChangeCallback) {
        if (!container) return;
        const searchInput = container.querySelector('.ms-search');
        const selectAllBtn = container.querySelector('.ms-select-all');
        const clearBtn = container.querySelector('.ms-clear');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                applyOptionSearch(container);
            });
        }

        container.querySelectorAll('.ms-checkbox').forEach(function (cb) {
            cb.addEventListener('change', function () {
                refreshMultiSelect(container);
                if (onChangeCallback) onChangeCallback();
            });
        });

        if (selectAllBtn) {
            selectAllBtn.addEventListener('click', function () {
                container.querySelectorAll('.ms-option:not(.d-none) .ms-checkbox').forEach(function (cb) {
                    cb.checked = true;
                });
                refreshMultiSelect(container);
                if (onChangeCallback) onChangeCallback();
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                container.querySelectorAll('.ms-checkbox').forEach(function (cb) {
                    cb.checked = false;
                });
                refreshMultiSelect(container);
                if (onChangeCallback) onChangeCallback();
            });
        }

        refreshMultiSelect(container);
    }

    document.addEventListener('DOMContentLoaded', function () {
        initMultiSelect(document.getElementById('ms_state'), syncCityFilterWithStates);
        initMultiSelect(document.getElementById('ms_city'));
        initMultiSelect(document.getElementById('ms_center'));
        syncCityFilterWithStates();

        bindCenterAndStateSync('add_center_id', 'add_state_id', 'add_city_id', 'Select City');
        bindCenterAndStateSync('edit_center_id', 'edit_state_id', 'edit_city_id', 'Select City');
        bindCenterAndStateSync('import_center_id', null, 'import_city_id', 'Select City');

        const editModalEl = document.getElementById('editPincodeModal');
        const editModal = editModalEl ? new bootstrap.Modal(editModalEl) : null;

        document.querySelectorAll('.edit-pincode-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const stateId = this.getAttribute('data-state-id') || '';
                const cityId = this.getAttribute('data-city-id') || '';
                const centerId = this.getAttribute('data-center-id') || '';

                document.getElementById('edit_pincode_id').value = id;
                document.getElementById('edit_pincode_name').value = name;
                document.getElementById('edit_center_id').value = centerId;
                document.getElementById('edit_state_id').value = stateId;
                populateCitySelect(document.getElementById('edit_city_id'), stateId, cityId, 'Select City');

                if (editModal) {
                    editModal.show();
                }
            });
        });
    });
</script>
@endsection
