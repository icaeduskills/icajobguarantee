@extends('administrator.layouts.admin')

@section('title', 'Social Post Performance Analysis')

@section('style')
<style>
    .analysis-kpi-card {
        border: 1px solid #e7eaf0;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .analysis-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(34, 48, 62, 0.08);
    }
    .platform-pill-icon {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        color: #fff;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .metric-subtext {
        font-size: 0.78rem;
        color: #697a8d;
    }
    .table-metrics th {
        white-space: nowrap;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .table-metrics td {
        vertical-align: middle;
    }
</style>
@endsection

@section('content')
@php
    $activePlatformKey = $filters['platform'] ?? 'instagram';
    $activePlatformName = $availablePlatforms[$activePlatformKey] ?? ucfirst($activePlatformKey);
    $exportParams = array_merge(request()->query(), ['platform' => $activePlatformKey, 'export' => 'csv']);
    $perPage = (int) request('per_page', 25);
    $statusBadges = [
        'published' => 'bg-label-success',
        'scheduled' => 'bg-label-info',
        'pending' => 'bg-label-warning',
        'failed' => 'bg-label-danger',
    ];
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header & Quick Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bx bx-bar-chart-alt-2 text-primary me-1"></i>
                Social Media Post Performance Analysis
                <span class="badge bg-label-primary ms-1 align-middle">{{ $activePlatformName }}</span>
            </h4>
            <p class="text-muted mb-0">
                Showing performance analytics for <strong>{{ $activePlatformName }}</strong> — use the Platform dropdown below to switch channels.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('admin-post-scheduler-sync') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bx bx-refresh me-1"></i> Sync Live Metrics
                </button>
            </form>

            <a href="{{ route('admin-add-post-analysis', $exportParams) }}" class="btn btn-outline-success">
                <i class="bx bx-download me-1"></i> Export CSV
            </a>

            <a href="{{ route('admin-post-scheduler-settings') }}" class="btn btn-outline-secondary">
                <i class="bx bx-cog me-1"></i> Social Accounts
            </a>

            <a href="{{ route('admin-post-schedulers') }}" class="btn btn-primary">
                <i class="bx bx-calendar me-1"></i> All Schedules
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session()->has('message') || session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('message') ?? session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please check your input:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form id="filterForm" method="GET" action="{{ route('admin-add-post-analysis') }}">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="btn-group btn-group-sm" role="group" aria-label="Quick Date Range">
                        @foreach(['all' => 'All Time', '7d' => 'Last 7 Days', '30d' => 'Last 30 Days', '90d' => 'Last 90 Days'] as $rangeKey => $rangeLabel)
                            @php
                                $presetQuery = array_merge(request()->except(['page', 'date_from', 'date_to']), ['platform' => $activePlatformKey, 'range' => $rangeKey]);
                            @endphp
                            <a href="{{ route('admin-add-post-analysis', $presetQuery) }}"
                               class="btn {{ ($filters['range'] ?? 'all') === $rangeKey && empty($filters['date_from']) && empty($filters['date_to']) ? 'btn-primary' : 'btn-outline-primary' }}">
                                {{ $rangeLabel }}
                            </a>
                        @endforeach
                    </div>

                    <div class="d-flex flex-wrap gap-2 small">
                        <span class="badge bg-label-success">Published: {{ number_format($kpis['published_posts']) }}</span>
                        <span class="badge bg-label-info">Scheduled: {{ number_format($kpis['scheduled_posts']) }}</span>
                        <span class="badge bg-label-warning">Pending: {{ number_format($kpis['pending_posts']) }}</span>
                        <span class="badge bg-label-danger">Failed: {{ number_format($kpis['failed_posts']) }}</span>
                    </div>
                </div>

                <input type="hidden" name="range" value="{{ $filters['range'] ?? 'all' }}">

                <div class="row g-3 align-items-end">
                    <div class="col-md-2 col-sm-6">
                        <label for="date_from" class="form-label mb-1">From Date</label>
                        <input type="date" id="date_from" name="date_from" class="form-control form-control-sm"
                               value="{{ $filters['date_from'] ?? '' }}">
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label for="date_to" class="form-label mb-1">To Date</label>
                        <input type="date" id="date_to" name="date_to" class="form-control form-control-sm"
                               value="{{ $filters['date_to'] ?? '' }}">
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label for="platform" class="form-label mb-1">Platform</label>
                        <select id="platform" name="platform" class="form-select form-select-sm border-primary">
                            @foreach($availablePlatforms as $pKey => $pLabel)
                                <option value="{{ $pKey }}" {{ $activePlatformKey === $pKey ? 'selected' : '' }}>
                                    {{ $pLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label for="category" class="form-label mb-1">Category</label>
                        <select id="category" name="category" class="form-select form-select-sm">
                            <option value="all" {{ empty($filters['category']) ? 'selected' : '' }}>All Categories</option>
                            @foreach($availableCategories as $catName)
                                <option value="{{ $catName }}" {{ ($filters['category'] ?? '') === $catName ? 'selected' : '' }}>
                                    {{ $catName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label for="status" class="form-label mb-1">Status</label>
                        <select id="status" name="status" class="form-select form-select-sm">
                            @foreach(['all' => 'All Statuses', 'published' => 'Published', 'scheduled' => 'Scheduled', 'pending' => 'Pending', 'failed' => 'Failed'] as $sKey => $sLabel)
                                <option value="{{ $sKey }}" {{ ($filters['status'] ?? 'all') === $sKey ? 'selected' : '' }}>
                                    {{ $sLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label for="source" class="form-label mb-1">Source</label>
                        <select id="source" name="source" class="form-select form-select-sm">
                            <option value="all" {{ ($filters['source'] ?? 'all') === 'all' ? 'selected' : '' }}>All Sources</option>
                            <option value="scheduler" {{ ($filters['source'] ?? 'all') === 'scheduler' ? 'selected' : '' }}>Post Scheduler</option>
                            <option value="gmb" {{ ($filters['source'] ?? 'all') === 'gmb' ? 'selected' : '' }}>GMB Feed Posts</option>
                        </select>
                    </div>

                    <div class="col-md-4 col-sm-12">
                        <label for="search" class="form-label mb-1">Search Topic / Keyword / Hashtag</label>
                        <input type="text" id="search" name="search" class="form-control form-control-sm"
                               placeholder="Search topic, primary keyword, hashtags..."
                               value="{{ $filters['search'] ?? '' }}">
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label for="sort_by" class="form-label mb-1">Sort By</label>
                        <select id="sort_by" name="sort_by" class="form-select form-select-sm">
                            @foreach([
                                'post_date' => 'Post Date',
                                'impressions' => 'Impressions',
                                'reach' => 'Reach',
                                'engagements' => 'Engagements',
                                'engagement_rate' => 'Engagement Rate (%)',
                                'clicks' => 'Link Clicks',
                                'ctr' => 'CTR (%)',
                            ] as $sortKey => $sortLabel)
                                <option value="{{ $sortKey }}" {{ ($filters['sort_by'] ?? 'post_date') === $sortKey ? 'selected' : '' }}>
                                    {{ $sortLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label for="sort_dir" class="form-label mb-1">Order</label>
                        <select id="sort_dir" name="sort_dir" class="form-select form-select-sm">
                            <option value="desc" {{ ($filters['sort_dir'] ?? 'desc') === 'desc' ? 'selected' : '' }}>Highest / Newest First</option>
                            <option value="asc" {{ ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'selected' : '' }}>Lowest / Oldest First</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label for="per_page" class="form-label mb-1">Rows Per Page</label>
                        <select id="per_page" name="per_page" class="form-select form-select-sm">
                            @foreach([15, 25, 50, 100] as $pageSize)
                                <option value="{{ $pageSize }}" {{ $perPage === $pageSize ? 'selected' : '' }}>
                                    {{ $pageSize }} rows
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bx bx-filter-alt me-1"></i> Apply
                        </button>
                        <a href="{{ route('admin-add-post-analysis') }}" class="btn btn-outline-secondary btn-sm w-100">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl col-md-4 col-sm-6">
            <div class="card analysis-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-label-primary p-2"><i class="bx bx-file fs-4"></i></span>
                        <span class="badge bg-label-success">{{ number_format($kpis['success_rate'], 1) }}% Success</span>
                    </div>
                    <h4 class="fw-bold mb-1">{{ number_format($kpis['total_posts']) }}</h4>
                    <div class="fw-semibold small">Total Tracked Posts</div>
                    <div class="metric-subtext mt-1">
                        {{ number_format($kpis['published_posts']) }} published &middot; {{ number_format($kpis['failed_posts']) }} failed
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-sm-6">
            <div class="card analysis-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-label-info p-2"><i class="bx bx-show fs-4"></i></span>
                        <span class="badge bg-label-info">Visibility</span>
                    </div>
                    <h4 class="fw-bold mb-1">{{ number_format($kpis['total_impressions']) }}</h4>
                    <div class="fw-semibold small">Total Impressions</div>
                    <div class="metric-subtext mt-1">
                        Unique Reach: {{ number_format($kpis['total_reach']) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-sm-6">
            <div class="card analysis-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-label-warning p-2"><i class="bx bx-like fs-4"></i></span>
                        <span class="badge bg-label-warning">{{ number_format($kpis['avg_engagement_rate'], 2) }}% ER</span>
                    </div>
                    <h4 class="fw-bold mb-1">{{ number_format($kpis['total_engagements']) }}</h4>
                    <div class="fw-semibold small">Total Engagements</div>
                    <div class="metric-subtext mt-1">
                        {{ number_format($kpis['total_likes']) }} likes &middot; {{ number_format($kpis['total_comments']) }} comments &middot; {{ number_format($kpis['total_shares']) }} shares &middot; {{ number_format($kpis['total_saves']) }} saves
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-6 col-sm-6">
            <div class="card analysis-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-label-success p-2"><i class="bx bx-pointer fs-4"></i></span>
                        <span class="badge bg-label-success">{{ number_format($kpis['avg_ctr'], 2) }}% CTR</span>
                    </div>
                    <h4 class="fw-bold mb-1">{{ number_format($kpis['total_clicks']) }}</h4>
                    <div class="fw-semibold small">Total Link Clicks</div>
                    <div class="metric-subtext mt-1">
                        Average click-through rate across impressions
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-6 col-sm-12">
            <div class="card analysis-kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-label-danger p-2"><i class="bx bx-video fs-4"></i></span>
                        <a href="{{ route('admin-post-scheduler-settings') }}" class="badge bg-label-secondary text-decoration-none">
                            {{ $kpis['connected_accounts'] }}/{{ $kpis['total_platforms'] }} Connected
                        </a>
                    </div>
                    <h4 class="fw-bold mb-1">{{ number_format($kpis['total_video_views']) }}</h4>
                    <div class="fw-semibold small">Total Video Views</div>
                    <div class="metric-subtext mt-1">
                        {{ $kpis['connected_accounts'] }} active social integrations configured
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Publishing &amp; Engagement Trend</h5>
                        <small class="text-muted">Monthly post volume vs impressions, engagements, and clicks</small>
                    </div>
                </div>
                <div class="card-body">
                    @if(!empty($trendSeries['labels']))
                        <div id="trendChart" style="min-height: 310px;"></div>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bx bx-line-chart fs-1 mb-2 d-block"></i>
                            No dated post activity found for the selected filters.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Status &amp; Channel Split</h5>
                    <small class="text-muted">Distribution across lifecycle &amp; platforms</small>
                </div>
                <div class="card-body">
                    @if($kpis['total_posts'] > 0)
                        <div id="statusChart" style="min-height: 220px;"></div>
                        <hr class="my-3">
                        <div id="platformComparisonChart" style="min-height: 190px;"></div>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bx bx-pie-chart-alt-2 fs-1 mb-2 d-block"></i>
                            No posts match the current filters.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Selected Platform Breakdown -->
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="card-title mb-0">{{ $activePlatformName }} Channel Summary</h5>
                <small class="text-muted">Connection health, publishing output, audience reach, engagements &amp; click performance</small>
            </div>
            <a href="{{ route('admin-post-scheduler-settings') }}" class="btn btn-sm btn-outline-primary">
                <i class="bx bx-link me-1"></i> Manage Connections
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-metrics mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Platform</th>
                        <th>Account</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Published</th>
                        <th class="text-end">Scheduled / Pending</th>
                        <th class="text-end">Failed</th>
                        <th class="text-end">Impressions</th>
                        <th class="text-end">Reach</th>
                        <th class="text-end">Engagements</th>
                        <th class="text-end">Clicks</th>
                        <th class="text-end">ER %</th>
                        <th class="text-end">CTR %</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($platformBreakdown as $row)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="platform-pill-icon" style="background-color: {{ $row['color'] }};">
                                        <i class="{{ $row['icon'] }}"></i>
                                    </span>
                                    <div>
                                        <div class="fw-semibold">{{ $row['name'] }}</div>
                                        <small class="text-muted text-uppercase">{{ $row['key'] }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($row['is_connected'])
                                    <span class="badge bg-label-success mb-1">Connected</span>
                                    @if(!empty($row['account_name']))
                                        <div class="small text-muted">{{ $row['account_name'] }}</div>
                                    @endif
                                @else
                                    <span class="badge bg-label-secondary">Not Connected</span>
                                @endif
                            </td>
                            <td class="text-end fw-semibold">{{ number_format($row['total']) }}</td>
                            <td class="text-end text-success">{{ number_format($row['published']) }}</td>
                            <td class="text-end text-info">{{ number_format($row['scheduled'] + $row['pending']) }}</td>
                            <td class="text-end text-danger">{{ number_format($row['failed']) }}</td>
                            <td class="text-end">{{ number_format($row['impressions']) }}</td>
                            <td class="text-end">{{ number_format($row['reach']) }}</td>
                            <td class="text-end">
                                <div class="fw-semibold">{{ number_format($row['engagements']) }}</div>
                                <div class="metric-subtext">
                                    {{ number_format($row['likes']) }}L / {{ number_format($row['comments']) }}C / {{ number_format($row['shares']) }}S
                                </div>
                            </td>
                            <td class="text-end">{{ number_format($row['clicks']) }}</td>
                            <td class="text-end">
                                <span class="badge bg-label-warning">{{ number_format($row['engagement_rate'], 2) }}%</span>
                            </td>
                            <td class="text-end">
                                <span class="badge bg-label-primary">{{ number_format($row['ctr'], 2) }}%</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-4">No platform data available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Category Performance & Top Keywords -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Category / Topic Type Breakdown</h5>
                    <small class="text-muted">Performance grouped by post category</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-metrics mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Category</th>
                                <th class="text-end">Posts</th>
                                <th class="text-end">Published</th>
                                <th class="text-end">Impressions</th>
                                <th class="text-end">Engagements</th>
                                <th class="text-end">Clicks</th>
                                <th class="text-end">ER %</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categoryBreakdown as $catRow)
                                <tr>
                                    <td class="fw-semibold">{{ $catRow['category'] }}</td>
                                    <td class="text-end">{{ number_format($catRow['total']) }}</td>
                                    <td class="text-end">{{ number_format($catRow['published']) }}</td>
                                    <td class="text-end">{{ number_format($catRow['impressions']) }}</td>
                                    <td class="text-end">{{ number_format($catRow['engagements']) }}</td>
                                    <td class="text-end">{{ number_format($catRow['clicks']) }}</td>
                                    <td class="text-end">
                                        <span class="badge bg-label-info">{{ number_format($catRow['engagement_rate'], 2) }}%</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No category breakdown available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Top Keywords &amp; Hashtags</h5>
                    <small class="text-muted">Top 10 terms ranked by engagement &amp; post volume</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-metrics mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Keyword / Hashtag</th>
                                <th class="text-end">Posts</th>
                                <th class="text-end">Impressions</th>
                                <th class="text-end">Engagements</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($keywordStats as $kwRow)
                                <tr>
                                    <td><span class="badge bg-label-secondary">{{ $kwRow['keyword'] }}</span></td>
                                    <td class="text-end">{{ number_format($kwRow['posts']) }}</td>
                                    <td class="text-end">{{ number_format($kwRow['impressions']) }}</td>
                                    <td class="text-end fw-semibold">{{ number_format($kwRow['engagements']) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No keywords or hashtags tracked yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 5 Performing Posts -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Top 5 Performing Posts</h5>
            <small class="text-muted">Highest engagements &amp; impressions in the filtered dataset</small>
        </div>
        <div class="card-body">
            @if($topPosts->isNotEmpty())
                <div class="row g-3">
                    @foreach($topPosts as $idx => $top)
                        <div class="col-lg-4 col-md-6">
                            <div class="border rounded p-3 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-label-primary">#{{ $idx + 1 }} &middot; {{ $top->platform_label }}</span>
                                        <span class="badge {{ $statusBadges[$top->status] ?? 'bg-label-secondary' }}">
                                            {{ ucfirst($top->status) }}
                                        </span>
                                    </div>
                                    <h6 class="fw-bold mb-1 text-truncate" title="{{ $top->topic }}">
                                        {{ $top->topic }}
                                    </h6>
                                    <div class="metric-subtext mb-2">
                                        {{ $top->category }} &middot;
                                        {{ $top->post_date ? $top->post_date->format('d M Y, H:i') : 'Unscheduled' }}
                                    </div>
                                </div>

                                <div>
                                    <div class="d-flex justify-content-between small border-top pt-2 mb-2">
                                        <span>Impr: <strong>{{ number_format($top->impressions) }}</strong></span>
                                        <span>Eng: <strong>{{ number_format($top->engagements) }}</strong></span>
                                        <span>ER: <strong>{{ number_format($top->engagement_rate, 2) }}%</strong></span>
                                        <span>Clicks: <strong>{{ number_format($top->clicks) }}</strong></span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        @if(!empty($top->external_post_url))
                                            <a href="{{ $top->external_post_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-outline-primary">
                                                <i class="bx bx-link-external me-1"></i> Live Post
                                            </a>
                                        @endif
                                        @if(!empty($top->edit_url))
                                            <a href="{{ $top->edit_url }}" class="btn btn-xs btn-outline-secondary">
                                                <i class="bx bx-show me-1"></i> Details
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0 text-center py-3">No posts available to highlight.</p>
            @endif
        </div>
    </div>

    <!-- Detailed Per-Post Performance Table -->
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="card-title mb-0">Detailed Post Performance Log</h5>
                <small class="text-muted">
                    Showing {{ $postsPaginated->firstItem() ?? 0 }}–{{ $postsPaginated->lastItem() ?? 0 }} of {{ number_format($postsPaginated->total()) }} posts
                </small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-metrics mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Topic &amp; Keywords</th>
                        <th>Platform &amp; Source</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Impressions</th>
                        <th class="text-end">Reach</th>
                        <th class="text-end">Engagements</th>
                        <th class="text-end">Clicks</th>
                        <th class="text-end">Views</th>
                        <th class="text-end">ER / CTR</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($postsPaginated as $post)
                        <tr>
                            <td style="min-width: 230px;">
                                <div class="fw-semibold">{{ \Illuminate\Support\Str::limit($post->topic, 70) }}</div>
                                @if(!empty($post->primary_keyword) || !empty($post->hashtags))
                                    <div class="metric-subtext">
                                        @if(!empty($post->primary_keyword))
                                            <span class="me-1"><i class="bx bx-purchase-tag-alt"></i> {{ $post->primary_keyword }}</span>
                                        @endif
                                        @if(!empty($post->hashtags))
                                            <span>{{ \Illuminate\Support\Str::limit($post->hashtags, 40) }}</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $post->platform_label }}</div>
                                <span class="badge bg-label-secondary text-uppercase" style="font-size: 0.68rem;">
                                    {{ $post->source }}
                                </span>
                            </td>
                            <td>{{ $post->category }}</td>
                            <td>
                                <span class="badge {{ $statusBadges[$post->status] ?? 'bg-label-secondary' }}">
                                    {{ ucfirst($post->status) }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                @if($post->post_date)
                                    <div>{{ $post->post_date->format('d M Y') }}</div>
                                    <div class="metric-subtext">{{ $post->post_date->format('H:i') }}</div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end">{{ number_format($post->impressions) }}</td>
                            <td class="text-end">{{ number_format($post->reach) }}</td>
                            <td class="text-end">
                                <div class="fw-semibold">{{ number_format($post->engagements) }}</div>
                                <div class="metric-subtext">
                                    {{ $post->likes }}L &middot; {{ $post->comments }}C &middot; {{ $post->shares }}S &middot; {{ $post->saves }}Sv
                                </div>
                            </td>
                            <td class="text-end">{{ number_format($post->clicks) }}</td>
                            <td class="text-end">{{ number_format($post->video_views) }}</td>
                            <td class="text-end text-nowrap">
                                <div><span class="badge bg-label-warning">ER {{ number_format($post->engagement_rate, 2) }}%</span></div>
                                <div class="mt-1"><span class="badge bg-label-primary">CTR {{ number_format($post->ctr, 2) }}%</span></div>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    @if($post->source === 'scheduler' && !empty($post->uuid))
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary btn-edit-metrics"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editMetricsModal"
                                                data-uuid="{{ $post->uuid }}"
                                                data-topic="{{ $post->topic }}"
                                                data-platform="{{ $post->platform_label }}"
                                                data-impressions="{{ $post->impressions }}"
                                                data-reach="{{ $post->reach }}"
                                                data-likes="{{ $post->likes }}"
                                                data-comments="{{ $post->comments }}"
                                                data-shares="{{ $post->shares }}"
                                                data-saves="{{ $post->saves }}"
                                                data-clicks="{{ $post->clicks }}"
                                                data-video-views="{{ $post->video_views }}"
                                                data-external-post-id="{{ $post->external_post_id ?? '' }}"
                                                data-external-post-url="{{ $post->external_post_url ?? '' }}"
                                                title="Update Post Metrics">
                                            <i class="bx bx-edit-alt"></i> Metrics
                                        </button>
                                    @endif

                                    @if(!empty($post->external_post_url))
                                        <a href="{{ $post->external_post_url }}" target="_blank" rel="noopener noreferrer"
                                           class="btn btn-sm btn-outline-info" title="Open Live Post">
                                            <i class="bx bx-link-external"></i>
                                        </a>
                                    @endif

                                    @if(!empty($post->edit_url))
                                        <a href="{{ $post->edit_url }}" class="btn btn-sm btn-outline-secondary" title="View Post Details">
                                            <i class="bx bx-show"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-5">
                                <i class="bx bx-info-circle fs-3 d-block mb-2"></i>
                                No social media posts match the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($postsPaginated->hasPages())
            <div class="card-footer d-flex justify-content-end">
                {{ $postsPaginated->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Edit Post Metrics Modal (Separate from Filter Form) -->
<div class="modal fade" id="editMetricsModal" tabindex="-1" aria-labelledby="editMetricsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin-post-scheduler-metrics') }}">
                @csrf
                <input type="hidden" name="uuid" id="metrics_uuid">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-0" id="editMetricsModalLabel">Update Post Performance Metrics</h5>
                        <small class="text-muted" id="metrics_post_subtitle"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4 col-6">
                            <label for="metrics_impressions" class="form-label">Impressions</label>
                            <input type="number" min="0" class="form-control" id="metrics_impressions" name="impressions" value="0">
                        </div>
                        <div class="col-md-4 col-6">
                            <label for="metrics_reach" class="form-label">Unique Reach</label>
                            <input type="number" min="0" class="form-control" id="metrics_reach" name="reach" value="0">
                        </div>
                        <div class="col-md-4 col-6">
                            <label for="metrics_clicks" class="form-label">Link Clicks</label>
                            <input type="number" min="0" class="form-control" id="metrics_clicks" name="clicks" value="0">
                        </div>

                        <div class="col-md-3 col-6">
                            <label for="metrics_likes" class="form-label">Likes / Reactions</label>
                            <input type="number" min="0" class="form-control" id="metrics_likes" name="likes" value="0">
                        </div>
                        <div class="col-md-3 col-6">
                            <label for="metrics_comments" class="form-label">Comments</label>
                            <input type="number" min="0" class="form-control" id="metrics_comments" name="comments" value="0">
                        </div>
                        <div class="col-md-3 col-6">
                            <label for="metrics_shares" class="form-label">Shares / Reposts</label>
                            <input type="number" min="0" class="form-control" id="metrics_shares" name="shares" value="0">
                        </div>
                        <div class="col-md-3 col-6">
                            <label for="metrics_saves" class="form-label">Saves / Bookmarks</label>
                            <input type="number" min="0" class="form-control" id="metrics_saves" name="saves" value="0">
                        </div>

                        <div class="col-md-4 col-12">
                            <label for="metrics_video_views" class="form-label">Video Views</label>
                            <input type="number" min="0" class="form-control" id="metrics_video_views" name="video_views" value="0">
                        </div>
                        <div class="col-md-4 col-12">
                            <label for="metrics_external_post_id" class="form-label">External Platform Post ID</label>
                            <input type="text" class="form-control" id="metrics_external_post_id" name="external_post_id"
                                   placeholder="e.g. 1234567890_987654321">
                        </div>
                        <div class="col-md-4 col-12">
                            <label for="metrics_external_post_url" class="form-label">External Post URL</label>
                            <input type="url" class="form-control" id="metrics_external_post_url" name="external_post_url"
                                   placeholder="https://...">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Save Metrics
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Auto-submit when switching platform dropdown
    const platformSelect = document.getElementById('platform');
    const filterForm = document.getElementById('filterForm');
    if (platformSelect && filterForm) {
        platformSelect.addEventListener('change', function () {
            const categorySelect = document.getElementById('category');
            if (categorySelect) {
                categorySelect.value = 'all';
            }
            filterForm.submit();
        });
    }

    // Wire Edit Metrics Modal
    document.querySelectorAll('.btn-edit-metrics').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('metrics_uuid').value = btn.dataset.uuid || '';
            document.getElementById('metrics_post_subtitle').textContent = (btn.dataset.platform || '') + ' — ' + (btn.dataset.topic || '');
            document.getElementById('metrics_impressions').value = btn.dataset.impressions || 0;
            document.getElementById('metrics_reach').value = btn.dataset.reach || 0;
            document.getElementById('metrics_likes').value = btn.dataset.likes || 0;
            document.getElementById('metrics_comments').value = btn.dataset.comments || 0;
            document.getElementById('metrics_shares').value = btn.dataset.shares || 0;
            document.getElementById('metrics_saves').value = btn.dataset.saves || 0;
            document.getElementById('metrics_clicks').value = btn.dataset.clicks || 0;
            document.getElementById('metrics_video_views').value = btn.dataset.videoViews || 0;
            document.getElementById('metrics_external_post_id').value = btn.dataset.externalPostId || '';
            document.getElementById('metrics_external_post_url').value = btn.dataset.externalPostUrl || '';
        });
    });

    if (typeof ApexCharts === 'undefined') {
        return;
    }

    const trendData = @json($trendSeries);
    const trendEl = document.getElementById('trendChart');
    if (trendEl && Array.isArray(trendData.labels) && trendData.labels.length > 0) {
        new ApexCharts(trendEl, {
            chart: {
                height: 310,
                type: 'line',
                toolbar: { show: false }
            },
            series: [
                { name: 'Posts', type: 'column', data: trendData.posts || [] },
                { name: 'Impressions', type: 'line', data: trendData.impressions || [] },
                { name: 'Engagements', type: 'line', data: trendData.engagements || [] },
                { name: 'Clicks', type: 'line', data: trendData.clicks || [] }
            ],
            stroke: {
                width: [0, 3, 3, 2],
                curve: 'smooth'
            },
            plotOptions: {
                bar: { columnWidth: '38%', borderRadius: 4 }
            },
            colors: ['#696cff', '#03c3ec', '#ffab00', '#71dd37'],
            labels: trendData.labels,
            xaxis: { type: 'category' },
            yaxis: [
                {
                    title: { text: 'Posts' },
                    labels: { formatter: (v) => Math.round(v) }
                },
                {
                    opposite: true,
                    title: { text: 'Metrics' },
                    labels: { formatter: (v) => Math.round(v).toLocaleString() }
                }
            ],
            tooltip: { shared: true, intersect: false },
            legend: { position: 'top' }
        }).render();
    }

    const kpis = @json($kpis);
    const statusEl = document.getElementById('statusChart');
    const statusCounts = [
        Number(kpis.published_posts || 0),
        Number(kpis.scheduled_posts || 0),
        Number(kpis.pending_posts || 0),
        Number(kpis.failed_posts || 0)
    ];
    if (statusEl && statusCounts.some(v => v > 0)) {
        new ApexCharts(statusEl, {
            chart: { type: 'donut', height: 220 },
            series: statusCounts,
            labels: ['Published', 'Scheduled', 'Pending', 'Failed'],
            colors: ['#71dd37', '#03c3ec', '#ffab00', '#ff3e1d'],
            legend: { position: 'bottom' },
            dataLabels: { enabled: false }
        }).render();
    }

    const platformRows = @json($platformBreakdown);
    const platEl = document.getElementById('platformComparisonChart');
    const activePlats = Array.isArray(platformRows)
        ? platformRows.filter(p => Number(p.total || 0) > 0 || Number(p.impressions || 0) > 0)
        : [];
    if (platEl && activePlats.length > 0) {
        new ApexCharts(platEl, {
            chart: { type: 'bar', height: 200, toolbar: { show: false } },
            series: [
                { name: 'Engagements', data: activePlats.map(p => Number(p.engagements || 0)) },
                { name: 'Clicks', data: activePlats.map(p => Number(p.clicks || 0)) }
            ],
            xaxis: {
                categories: activePlats.map(p => p.name)
            },
            colors: ['#ffab00', '#696cff'],
            plotOptions: {
                bar: { borderRadius: 4, horizontal: false, columnWidth: '48%' }
            },
            dataLabels: { enabled: false },
            legend: { position: 'bottom' }
        }).render();
    }
});
</script>
@endsection
