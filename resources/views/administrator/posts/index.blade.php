@extends('administrator.layouts.admin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumbs & Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold py-1 mb-1">
                <span class="text-muted fw-light">Administrator /</span> Google My Business (GMB) Posts
            </h4>
            <p class="text-muted mb-0">Create bulk posts as drafts across business places, proofread, and publish live to Google Business Profile.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- Bulk Post Modal Trigger Button -->
            <a href="#bulk-post-model" data-bs-toggle="modal" data-bs-target="#bulk-post-model" class="btn btn-primary shadow-sm" title="Create Bulk GMB Posts for Multiple Business Places">
                <i class="bx bx-plus-circle me-1"></i> Create Bulk Posts
            </a>

            @if($isConnected)
                <span class="badge bg-label-success py-2 px-3">
                    <i class="bx bx-check-circle me-1"></i> Google Connected
                </span>
                <a href="{{ route('admin-sync-posts') }}" class="btn btn-outline-primary" onclick="return confirm('Fetch and sync all live GMB posts across all locations?');">
                    <i class="bx bx-refresh me-1"></i> Sync Live Posts
                </a>
            @else
                <span class="badge bg-label-warning py-2 px-3">
                    <i class="bx bx-error-circle me-1"></i> Google Disconnected
                </span>
                <a href="{{ route('admin-google-auth') }}" class="btn btn-danger">
                    <i class="bx bxl-google me-1"></i> Connect Google Account
                </a>
            @endif

            <a href="{{ route('admin-reviews') }}" class="btn btn-outline-secondary" title="Go to Google Reviews Management">
                <i class="bx bxs-star me-1"></i> Google Reviews
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(!$isConnected)
        <div class="alert alert-warning alert-dismissible shadow-sm border-start border-warning border-4 mb-4" role="alert">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <i class="bx bxl-google fs-2 me-3 text-danger"></i>
                    <div>
                        <h6 class="alert-heading fw-bold mb-1">Google Business Profile Disconnected</h6>
                        <p class="mb-0 small">
                            Your Google account is not currently connected. Posts created or published now will be active on your <strong>website portal and center pages</strong> with Google Search fallback links, but <strong>will not appear on your Google Business Profile</strong> until you connect your Google Account.
                        </p>
                    </div>
                </div>
                <a href="{{ route('admin-google-auth') }}" class="btn btn-danger btn-sm text-nowrap">
                    <i class="bx bxl-google me-1"></i> Connect Google Account
                </a>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bx bx-error me-1"></i> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin-gmb-posts') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 {{ !request()->has('tab') && !request()->has('status') ? 'border-primary border-2' : '' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-semibold text-muted">Total GMB Posts</span>
                            <div class="avatar avatar-sm bg-label-primary rounded p-2">
                                <i class="bx bxl-google fs-4"></i>
                            </div>
                        </div>
                        <h3 class="card-title mb-1 text-primary fw-bold">{{ number_format($stats['total_posts'] ?? 0) }}</h3>
                        <small class="text-muted">All posts in system</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin-gmb-posts', ['tab' => 'drafts']) }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 {{ request('tab') === 'drafts' ? 'border-warning border-2' : '' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-semibold text-muted">Drafts (Proofreading)</span>
                            <div class="avatar avatar-sm bg-label-warning rounded p-2">
                                <i class="bx bx-edit-alt fs-4 text-warning"></i>
                            </div>
                        </div>
                        <h3 class="card-title mb-1 text-warning fw-bold">{{ number_format($stats['draft_posts'] ?? 0) }}</h3>
                        <small class="text-warning fw-semibold"><i class="bx bx-time-five"></i> Needs admin proofread &amp; publish</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin-gmb-posts', ['tab' => 'published']) }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 {{ request('tab') === 'published' ? 'border-success border-2' : '' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-semibold text-muted">Live / Published</span>
                            <div class="avatar avatar-sm bg-label-success rounded p-2">
                                <i class="bx bx-check-shield fs-4 text-success"></i>
                            </div>
                        </div>
                        <h3 class="card-title mb-1 text-success fw-bold">{{ number_format($stats['active_posts'] ?? 0) }}</h3>
                        <small class="text-success"><i class="bx bx-show"></i> Active on web portal</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold text-muted">GBP Coverage</span>
                        <div class="avatar avatar-sm bg-label-info rounded p-2">
                            <i class="bx bx-buildings fs-4 text-info"></i>
                        </div>
                    </div>
                    <h3 class="card-title mb-1 text-info fw-bold">{{ count($businessPlaces) }} Places</h3>
                    <small class="text-muted">Across {{ $stats['total_accounts'] ?? 5 }} Google accounts</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Tabs (All, Drafts, Scheduled, Published, Offers, Events) -->
    <div class="nav-align-top mb-4">
        <ul class="nav nav-pills flex-column flex-md-row gap-2">
            <li class="nav-item">
                <a class="nav-link {{ !request()->has('tab') || request('tab') == 'all' ? 'active' : '' }}" href="{{ route('admin-gmb-posts') }}">
                    <i class="bx bx-list-ul me-1"></i> All Posts ({{ $stats['total_posts'] ?? 0 }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') === 'drafts' ? 'active' : '' }} position-relative" href="{{ route('admin-gmb-posts', ['tab' => 'drafts']) }}">
                    <i class="bx bx-edit-alt me-1"></i> Drafts / Proofreading
                    @if(($stats['draft_posts'] ?? 0) > 0)
                        <span class="badge rounded-pill bg-danger ms-1">{{ $stats['draft_posts'] }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') === 'scheduled' ? 'active' : '' }} position-relative" href="{{ route('admin-gmb-posts', ['tab' => 'scheduled']) }}">
                    <i class="bx bx-time-five me-1"></i> Scheduled Queue
                    @if(($stats['scheduled_posts'] ?? 0) > 0)
                        <span class="badge rounded-pill bg-info ms-1">{{ $stats['scheduled_posts'] }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') === 'published' ? 'active' : '' }}" href="{{ route('admin-gmb-posts', ['tab' => 'published']) }}">
                    <i class="bx bx-check-circle me-1"></i> Live / Published ({{ $stats['active_posts'] ?? 0 }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') === 'offers' ? 'active' : '' }}" href="{{ route('admin-gmb-posts', ['tab' => 'offers']) }}">
                    <i class="bx bx-purchase-tag me-1"></i> Special Offers ({{ $stats['total_offers'] ?? 0 }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') === 'events' ? 'active' : '' }}" href="{{ route('admin-gmb-posts', ['tab' => 'events']) }}">
                    <i class="bx bx-calendar-event me-1"></i> Events / Workshops ({{ $stats['total_events'] ?? 0 }})
                </a>
            </li>
        </ul>
    </div>

    @if(($stats['scheduled_posts'] ?? 0) > 0)
        <div class="alert alert-info shadow-sm border-start border-info border-4 mb-4" id="scheduledQueueBanner" role="alert">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-start gap-2">
                    <i class="bx bx-time-five fs-2 text-info mt-1"></i>
                    <div>
                        <h6 class="alert-heading fw-bold mb-1">
                            Scheduled Bulk Publishing Queue ({{ $stats['scheduled_posts'] }} active {{ Str::plural('batch', $stats['scheduled_posts']) }})
                        </h6>
                        <p class="mb-0 small" id="scheduledQueueStatusText">
                            Large multi-place posts are processed in safe batches ({{ \App\Http\Controllers\Administrator\GmbPostController::SCHEDULE_BATCH_SIZE }} places per run) via the <code>gmb:process-scheduled-posts</code> scheduled task every minute to prevent 503 timeouts.
                        </p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <form method="POST" action="{{ route('admin-gmb-posts-process-scheduled') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-info btn-sm text-white fw-semibold shadow-sm">
                            <i class="bx bx-play-circle me-1"></i> Run Next Batch Now
                        </button>
                    </form>
                    <button type="button" id="autoRunBatchesBtn" class="btn btn-outline-primary btn-sm bg-white fw-semibold" onclick="toggleAutoRunScheduledBatches()">
                        <i class="bx bx-fast-forward me-1"></i> Auto-Process All in Browser
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Filter & Search Toolbar -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('admin-gmb-posts') }}" class="row g-3 align-items-end">
                @if(request()->has('tab'))
                    <input type="hidden" name="tab" value="{{ request('tab') }}">
                @endif
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Search Posts</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search by text, center name, post ID..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Filter by Center</label>
                    <select name="center_id" class="form-select">
                        <option value="">All Centers</option>
                        @foreach($centers as $c)
                            <option value="{{ $c->id }}" {{ request('center_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Topic Type</label>
                    <select name="topic_type" class="form-select">
                        <option value="">All Topics</option>
                        <option value="STANDARD" {{ strtoupper(request('topic_type')) == 'STANDARD' ? 'selected' : '' }}>What's New (Standard)</option>
                        <option value="OFFER" {{ strtoupper(request('topic_type')) == 'OFFER' ? 'selected' : '' }}>Special Offer</option>
                        <option value="EVENT" {{ strtoupper(request('topic_type')) == 'EVENT' ? 'selected' : '' }}>Event / Workshop</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Live</option>
                        <option value="0" {{ request('status') === '0' || request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bx bx-filter-alt me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'center_id', 'topic_type', 'status', 'tab']))
                        <a href="{{ route('admin-gmb-posts') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Sticky Bulk Actions Floating Bar (Visible when rows are selected) -->
    <div id="bulkActionsBar" class="card shadow border-primary border-2 mb-4 d-none">
        <div class="card-body py-2 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2 bg-label-primary rounded">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-check-square fs-4 text-primary"></i>
                <span class="fw-bold text-dark"><span id="selectedCountSpan">0</span> post(s) selected</span>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Bulk Publish (publist) Button -->
                <button type="button" class="btn btn-success btn-sm fw-bold shadow-sm" onclick="submitBulkAction('publish')">
                    <i class="bx bx-check-circle me-1"></i> Publish Selected (Publist)
                </button>
                <!-- Bulk Draft Button -->
                <button type="button" class="btn btn-warning btn-sm fw-bold shadow-sm" onclick="submitBulkAction('draft')">
                    <i class="bx bx-edit-alt me-1"></i> Move to Draft
                </button>
                <!-- Bulk Delete Button -->
                <button type="button" class="btn btn-outline-danger btn-sm shadow-sm" onclick="submitBulkAction('delete')">
                    <i class="bx bx-trash me-1"></i> Delete Selected
                </button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="clearAllSelections()">
                    Clear Selection
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden Bulk Action Form -->
    <form id="bulkActionForm" method="POST" action="{{ route('admin-gmb-posts-bulk-action') }}" class="d-none">
        @csrf
        <input type="hidden" name="action" id="bulkActionType" value="publish">
        <div id="bulkSelectedPostsContainer"></div>
    </form>

    <!-- GMB Posts Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center py-3 gap-2">
            <div class="d-flex align-items-center gap-3">
                <h5 class="card-title mb-0">
                    GMB Posts List <span class="badge bg-label-primary ms-1">{{ $posts->total() }}</span>
                </h5>
                @if(($stats['draft_posts'] ?? 0) > 0)
                    <form method="POST" action="{{ route('admin-gmb-posts-bulk-publish') }}" class="d-inline" onsubmit="return confirm('Are you sure you want to publish ALL {{ $stats['draft_posts'] }} draft posts live to the portal?');">
                        @csrf
                        <input type="hidden" name="all_drafts" value="1">
                        <button type="submit" class="btn btn-sm btn-outline-success">
                            <i class="bx bx-check-double me-1"></i> Publish All Drafts ({{ $stats['draft_posts'] }})
                        </button>
                    </form>
                @endif
            </div>
            <small class="text-muted">Showing {{ $posts->firstItem() ?? 0 }} - {{ $posts->lastItem() ?? 0 }} of {{ $posts->total() }}</small>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;" class="text-center">
                            <input type="checkbox" id="selectAllCheckbox" class="form-check-input" title="Select All Posts on this page">
                        </th>
                        <th style="width: 80px;">Media</th>
                        <th style="width: 140px;">Topic / Type</th>
                        <th>Summary &amp; Content (Proofread)</th>
                        <th style="width: 220px;">Center / Location</th>
                        <th style="width: 140px;">Call to Action</th>
                        <th style="width: 120px;">Date</th>
                        <th style="width: 130px;">State / Status</th>
                        <th style="width: 120px;" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        @php
                            $topic = strtoupper($post->topic_type ?? 'STANDARD');
                            $isOffer = ($topic === 'OFFER');
                            $isEvent = ($topic === 'EVENT');
                            $isScheduled = (strtoupper($post->state ?? '') === 'SCHEDULED');
                            $isDraft = !$isScheduled && (strtoupper($post->state ?? '') === 'DRAFT' || ($post->status ?? 1) == 0);
                            $isGroup = (!empty($post->is_group) && ($post->places_count ?? 1) > 1);
                            $rawData = is_array($post->raw ?? null) ? $post->raw : (is_string($post->raw ?? null) ? (json_decode($post->raw, true) ?: []) : []);
                            $schedTotal = (int) ($rawData['scheduled_total'] ?? ($post->places_count ?? 1));
                            $schedProcessed = (int) ($rawData['scheduled_processed'] ?? 0);
                            $schedGoogleCount = (int) ($rawData['scheduled_google_count'] ?? 0);
                            $schedFailedCount = (int) ($rawData['scheduled_failed_count'] ?? 0);
                            $schedPercent = $schedTotal > 0 ? min(100, (int) round(($schedProcessed / $schedTotal) * 100)) : 0;

                            $img = $post->featured_image ?: ($post->image_url ?? null);
                            $centerObj = $post->center ?? null;
                            $centerTitle = $centerObj ? $centerObj->name : ($post->centre_title ?? 'Global');
                            $centerSlug = $centerObj ? $centerObj->slug : null;

                            $eventData = is_array($post->event) ? $post->event : (is_string($post->event) ? json_decode($post->event, true) : null);
                            $offerData = is_array($post->offer) ? $post->offer : (is_string($post->offer) ? json_decode($post->offer, true) : null);

                            $ctaText = $post->cta_button_text ?? null;
                            $ctaUrl = $post->cta_button_url ?: ($post->cta_url ?? null);
                            if (!$ctaText && !empty($post->call_to_action)) {
                                $action = is_array($post->call_to_action) ? ($post->call_to_action['actionType'] ?? null) : null;
                                if ($action) {
                                    $labels = ['BOOK' => 'Book Now', 'ORDER' => 'Order Online', 'SHOP' => 'Shop Now', 'LEARN_MORE' => 'Learn More', 'SIGN_UP' => 'Sign Up', 'CALL' => 'Call Now'];
                                    $ctaText = $labels[$action] ?? ucwords(strtolower(str_replace('_', ' ', $action)));
                                }
                            }
                            if (!$ctaText) {
                                $ctaText = $isOffer ? 'Claim Offer' : ($isEvent ? 'Book Now' : 'Learn More');
                            }

                            $postDate = $post->create_time ?? null;
                            if ($postDate instanceof \Carbon\Carbon) {
                                $formattedDate = $postDate->format('d M, Y');
                                $humanDate = $postDate->diffForHumans();
                            } elseif ($postDate) {
                                try {
                                    $dt = \Carbon\Carbon::parse($postDate);
                                    $formattedDate = $dt->format('d M, Y');
                                    $humanDate = $dt->diffForHumans();
                                } catch (\Exception $e) {
                                    $formattedDate = 'Recently';
                                    $humanDate = '';
                                }
                            } else {
                                $formattedDate = 'Recently';
                                $humanDate = '';
                            }
                        @endphp
                        <tr class="{{ $isScheduled ? 'table-info bg-opacity-10' : ($isDraft ? 'table-warning bg-opacity-10' : '') }}" id="post-row-{{ $post->id }}">
                            <!-- Row Checkbox for Bulk Selection -->
                            <td class="text-center">
                                @if(!empty($post->id))
                                    <input type="checkbox" name="post_ids[]" value="{{ $post->id }}" class="form-check-input post-row-checkbox" onchange="onRowCheckboxChange()">
                                @endif
                            </td>

                            <!-- Media Thumbnail -->
                            <td>
                                @if($img)
                                    <img src="{{ $img }}" alt="Post Media" class="rounded border shadow-sm" style="width: 60px; height: 50px; object-fit: cover;" onerror="this.onerror=null; this.src='https://placehold.co/120x100?text=Post';">
                                @else
                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted" style="width: 60px; height: 50px;">
                                        <i class="bx bx-image fs-4"></i>
                                    </div>
                                @endif
                            </td>

                            <!-- Topic / Type -->
                            <td>
                                @if($isOffer)
                                    <span class="badge bg-label-warning px-2 py-1">
                                        <i class="bx bx-purchase-tag me-1"></i> Offer
                                    </span>
                                @elseif($isEvent)
                                    <span class="badge bg-label-info px-2 py-1">
                                        <i class="bx bx-calendar-event me-1"></i> Event
                                    </span>
                                @else
                                    <span class="badge bg-label-primary px-2 py-1">
                                        <i class="bx bx-news me-1"></i> What's New
                                    </span>
                                @endif
                                <div class="mt-1">
                                    <code class="small text-muted" style="font-size: 11px;">{{ Str::limit($post->post_id ?? 'N/A', 14) }}</code>
                                </div>
                            </td>

                            <!-- Summary & Content Details -->
                            <td>
                                <div style="max-width: 440px; white-space: normal;">
                                    <p class="mb-1 text-dark" style="font-size: 13px; line-height: 1.4;">
                                        {{ Str::limit($post->summary, 160) }}
                                    </p>
                                    @if($isOffer && !empty($offerData['couponCode']))
                                        <div class="badge bg-label-warning text-dark me-1 mt-1">
                                            <i class="bx bx-barcode me-1"></i> Code: <strong>{{ $offerData['couponCode'] }}</strong>
                                        </div>
                                    @endif
                                    @if($isEvent && !empty($eventData['title']))
                                        <div class="badge bg-label-info text-dark me-1 mt-1">
                                            <i class="bx bx-calendar me-1"></i> {{ Str::limit($eventData['title'], 35) }}
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Center / Location -->
                            <td>
                                <div style="max-width: 220px; white-space: normal;">
                                    @if($isGroup)
                                        <span class="badge bg-primary px-2 py-1 mb-1 shadow-sm d-inline-flex align-items-center">
                                            <i class="bx bx-buildings me-1"></i> {{ $post->places_count }} Places Selected
                                        </span>
                                        <div class="fw-semibold text-dark text-truncate" style="max-width: 210px;" title="{{ $post->centre_title }}">
                                            {{ $post->centre_title }}
                                        </div>
                                        <small class="text-muted d-block mt-1" style="font-size: 11px;">
                                            <i class="bx bx-layer text-primary"></i> 1 Draft &rarr; Multi-Profile Publish
                                        </small>
                                    @elseif($centerObj)
                                        <a href="{{ url('/centers/' . $centerObj->slug) }}" target="_blank" class="fw-semibold text-primary d-inline-flex align-items-center" title="View Center Page">
                                            <i class="bx bx-building me-1"></i> {{ $centerObj->name }}
                                        </a>
                                    @elseif(!empty($post->centre_title))
                                        <span class="fw-semibold text-dark">
                                            <i class="bx bx-map-pin text-danger me-1"></i> {{ $post->centre_title }}
                                        </span>
                                    @else
                                        <span class="text-muted small">Global Head Office</span>
                                    @endif

                                    @if(!$isGroup && !empty($post->place_id))
                                        <div class="small text-muted mt-1" style="font-size: 11px;">
                                            <i class="bx bxl-google text-muted"></i> {{ Str::limit($post->place_id, 16) }}
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- CTA Button & Google Search Link -->
                            <td>
                                @if(!empty($ctaUrl))
                                    <a href="{{ $ctaUrl }}" target="_blank" class="btn btn-xs btn-outline-primary text-truncate d-inline-block mb-1" style="max-width: 135px;" title="{{ $ctaUrl }}">
                                        {{ $ctaText }} <i class="bx bx-link-external small ms-1"></i>
                                    </a>
                                @endif
                                @if(!empty($post->search_url))
                                    <div>
                                        <a href="{{ $post->search_url }}" target="_blank" class="badge bg-label-info text-primary d-inline-flex align-items-center text-truncate" style="max-width: 135px;" title="View on Google Maps / Search: {{ $post->search_url }}">
                                            <i class="bx bxl-google me-1"></i> Google Search
                                        </a>
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>

                            <!-- Date -->
                            <td>
                                <small class="text-dark d-block fw-semibold">{{ $formattedDate }}</small>
                                @if($humanDate)
                                    <small class="text-muted" style="font-size: 11px;">{{ $humanDate }}</small>
                                    {{$post->created_at}}
                                @endif
                            </td>

                            <!-- State & Status Badge -->
                            <td>
                                @if($isScheduled)
                                    <span class="badge bg-info text-white px-2 py-1 shadow-sm d-inline-flex align-items-center mb-1">
                                        <i class="bx bx-time-five me-1"></i> Scheduled ({{ $schedProcessed }} / {{ $schedTotal }})
                                    </span>
                                    <div class="progress my-1" style="height: 6px; min-width: 110px;">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-info" role="progressbar" style="width: {{ $schedPercent }}%;" aria-valuenow="{{ $schedPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <small class="text-muted d-block" style="font-size: 10.5px;">
                                        {{ $schedGoogleCount }} synced
                                        @if($schedFailedCount > 0)
                                            &middot; <span class="text-danger">{{ $schedFailedCount }} errors</span>
                                        @endif
                                    </small>
                                    @if(!empty($rawData['last_error']))
                                        <small class="text-danger d-block text-truncate" style="max-width: 150px; font-size: 10px;" title="{{ $rawData['last_error'] }}">
                                            {{ $rawData['last_error'] }}
                                        </small>
                                    @endif
                                @elseif($isDraft)
                                    @if($isGroup)
                                        <span class="badge bg-warning text-dark px-2 py-1 shadow-sm d-inline-flex align-items-center mb-1">
                                            <i class="bx bx-layer me-1"></i> Group Draft ({{ $post->places_count }} Places)
                                        </span>
                                        <div>
                                            <span class="badge bg-label-primary py-0 px-2" style="font-size: 10px;" title="Proofread once, directly publishes across all {{ $post->places_count }} Google Profiles">
                                                <i class="bx bx-check-double me-1"></i> 1-Time Proofread
                                            </span>
                                        </div>
                                    @else
                                        <span class="badge bg-warning text-dark px-2 py-1 shadow-sm d-inline-flex align-items-center mb-1">
                                            <i class="bx bx-edit-alt me-1"></i> Draft (Proofreading)
                                        </span>
                                    @endif
                                @else
                                    <span class="badge bg-success px-2 py-1 shadow-sm d-inline-flex align-items-center mb-1">
                                        <i class="bx bx-check-circle me-1"></i> Live / Published
                                    </span>
                                @endif

                                @if(!$isScheduled)
                                    <div>
                                        @if(!empty($post->is_google_synced))
                                            <span class="badge bg-label-success py-0 px-2" style="font-size: 10px;" title="Confirmed published to Google Business Profile">
                                                <i class="bx bxl-google me-1"></i> Live on GBP
                                            </span>
                                        @elseif(!$isGroup)
                                            <span class="badge bg-label-secondary py-0 px-2" style="font-size: 10px;" title="Published locally on website portal. Click Google button in actions to sync to GBP.">
                                                <i class="bx bx-globe me-1"></i> Web Portal
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="text-center">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    @if($isScheduled && !empty($post->id))
                                        <!-- Run Next Batch Now -->
                                        <form method="POST" action="{{ route('admin-gmb-posts-process-scheduled') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                                            <button type="submit" class="btn btn-sm btn-icon btn-info text-white" title="Process Next Batch ({{ \App\Http\Controllers\Administrator\GmbPostController::SCHEDULE_BATCH_SIZE }} places)">
                                                <i class="bx bx-play"></i>
                                            </button>
                                        </form>

                                        <!-- Cancel Schedule & Return Remaining Places to Draft -->
                                        <form method="POST" action="{{ route('admin-gmb-posts-cancel-schedule', $post->id) }}" class="d-inline" onsubmit="return confirm('Cancel scheduled publishing and move remaining unpublished places back to Draft?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-warning" title="Cancel Schedule (Move Remaining to Draft)">
                                                <i class="bx bx-pause"></i>
                                            </button>
                                        </form>

                                        <!-- Delete Scheduled Post Form -->
                                        <form method="POST" action="{{ route('admin-delete-post', $post->id) }}" class="d-inline" onsubmit="return confirm('Delete this scheduled post batch? Already-published places will remain live.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Scheduled Batch">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <!-- Proofread / Edit Modal Button -->
                                        <button type="button" 
                                                class="btn btn-sm btn-icon {{ $isDraft ? 'btn-primary' : 'btn-outline-info' }}" 
                                                title="{{ $isDraft ? ($isGroup ? ('Proofread & Publish to ' . $post->places_count . ' Places') : 'Proofread & Publish') : 'View / Edit Post' }}"
                                                onclick='openProofreadModal(@json($post))'>
                                            <i class="bx {{ $isDraft ? 'bx-edit' : 'bx-show' }}"></i>
                                        </button>

                                        <!-- Push Directly to Google Business Profile Form -->
                                        @if(!empty($post->id))
                                            @php
                                                $isLargeBatch = $isGroup && (($post->places_count ?? 1) > \App\Http\Controllers\Administrator\GmbPostController::SCHEDULE_PLACE_THRESHOLD);
                                            @endphp
                                            <form method="POST" action="{{ route('admin-publish-post-to-google', $post->id) }}" class="d-inline" onsubmit="return confirm('{{ $isLargeBatch ? ('Schedule background publishing across all ' . $post->places_count . ' Google Business Profiles? This runs in batches via the scheduled task to prevent timeouts.') : ($isGroup ? ('Publish this post directly to all ' . $post->places_count . ' selected Google Business Profiles?') : 'Publish this post directly to your live Google Business Profile listing?') }}');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-icon {{ !empty($post->is_google_synced) ? 'btn-outline-success' : 'btn-outline-danger' }}" title="{{ $isLargeBatch ? ('Schedule Background Publish Across All ' . $post->places_count . ' Google Profiles') : ($isGroup ? ('Publish Directly Across All ' . $post->places_count . ' Google Profiles') : (!empty($post->is_google_synced) ? 'Re-sync live to Google Business Profile' : 'Publish Directly to Google Business Profile')) }}">
                                                    <i class="bx bxl-google"></i>
                                                </button>
                                            </form>

                                            <!-- Quick Toggle Status / Publish Form -->
                                            <form method="POST" action="{{ route('admin-toggle-post-status', $post->id) }}" class="d-inline" onsubmit="return confirm('{{ $isLargeBatch ? ('Schedule background publish across all ' . $post->places_count . ' selected places?') : ($isGroup ? ('Publish this group post to all ' . $post->places_count . ' selected places?') : 'Change status of this post?') }}');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-icon {{ $isDraft ? 'btn-outline-success' : 'btn-outline-warning' }}" title="{{ $isDraft ? ($isGroup ? ('Publish to All ' . $post->places_count . ' Places') : 'Publish Post (Live)') : 'Move to Draft' }}">
                                                    <i class="bx {{ $isDraft ? 'bx-check' : 'bx-hide' }}"></i>
                                                </button>
                                            </form>

                                            <!-- Delete Post Form -->
                                            <form method="POST" action="{{ route('admin-delete-post', $post->id) }}" class="d-inline" onsubmit="return confirm('Delete this post? If live, it will also be automatically removed from Google Business Profile.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Post (also deletes from Google)">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Link to Google Search -->
                                        @if(!empty($post->search_url))
                                            <a href="{{ $post->search_url }}" target="_blank" class="btn btn-sm btn-icon btn-outline-secondary" title="View on Google Search / Maps">
                                                <i class="bx bx-link-external"></i>
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bx bx-news fs-1 mb-2 d-block"></i>
                                    <h5>No Google Business Profile posts found</h5>
                                    <p class="mb-3">Create your first batch of bulk draft posts, or connect your Google account to sync live posts.</p>
                                    <a href="#bulk-post-model" data-bs-toggle="modal" data-bs-target="#bulk-post-model" class="btn btn-primary me-2">
                                        <i class="bx bx-plus-circle me-1"></i> Create Bulk Posts (Draft)
                                    </a>
                                    @if($isConnected)
                                        <a href="{{ route('admin-sync-posts') }}" class="btn btn-outline-primary" onclick="return confirm('Fetch and sync all live GMB posts across all locations?');">
                                            <i class="bx bx-refresh me-1"></i> Sync Live Posts
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($posts->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center py-3">
                <small class="text-muted">Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</small>
                <div>
                    {{ $posts->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- =========================================================================
     BULK GMB POSTS POPUP MODAL (#bulk-post-model)
     ========================================================================= -->
<div class="modal fade" id="bulk-post-model" tabindex="-1" aria-labelledby="bulkPostModelLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fw-bold text-white d-flex align-items-center" id="bulkPostModelLabel">
                    <i class="bx bx-layer-plus fs-4 me-2"></i> Create Bulk GMB Posts (Draft)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('admin-gmb-posts-bulk-draft') }}" enctype="multipart/form-data" id="bulkPostForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info py-2 px-3 mb-4 d-flex align-items-center gap-2 small">
                        <i class="bx bx-info-circle fs-5"></i>
                        <span>Select one or multiple business places below. Clicking <strong>"Make it Druft"</strong> creates <strong>one single grouped draft post</strong> for easy one-time proofreading. Once published, it will directly push across all selected Google Business Profiles simultaneously!</span>
                    </div>

                    <div class="row g-4">
                        <!-- LEFT COLUMN: Place Selection Options -->
                        <div class="col-lg-5 border-end">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold fs-6 text-dark mb-0">
                                    <i class="bx bx-map-pin text-primary me-1"></i> 1. Select Business Places
                                </label>
                                <span id="selectedPlacesBadge" class="badge bg-primary rounded-pill">0 selected</span>
                            </div>
                            <p class="text-muted small mb-3">Choose the training centers / business profiles to receive this post.</p>

                            <!-- Place Search & Zone Filters -->
                            <div class="mb-3">
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text"><i class="bx bx-search"></i></span>
                                    <input type="text" id="placeSearchInput" class="form-control" placeholder="Search center by name, city..." onkeyup="filterPlacesList()">
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-primary" onclick="selectAllPlaces(true)">Select All</button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="selectAllPlaces(false)">Deselect All</button>
                                    </div>
                                    <select id="placeZoneFilter" class="form-select form-select-sm w-auto" onchange="filterPlacesList()">
                                        <option value="">All Zones</option>
                                        @foreach($accounts as $accId => $zName)
                                            <option value="{{ strtolower($zName) }}">{{ $zName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Scrollable Places List -->
                            <div class="border rounded p-2 bg-light" style="max-height: 400px; overflow-y: auto;" id="placesCheckboxContainer">
                                @forelse($businessPlaces as $place)
                                    @php
                                        $placeVal = !empty($place['id']) ? $place['id'] : ($place['place_id'] ?? '');
                                    @endphp
                                    <div class="form-check p-2 rounded mb-1 bg-white border place-item-row" 
                                         data-name="{{ strtolower($place['name']) }}" 
                                         data-city="{{ strtolower($place['city'] ?? '') }}"
                                         data-zone="{{ strtolower($place['zone'] ?? '') }}">
                                        <input class="form-check-input place-checkbox" 
                                               type="checkbox" 
                                               name="places[]" 
                                               value="{{ $placeVal }}" 
                                               id="place_check_{{ $loop->index }}" 
                                               onchange="updateSelectedPlacesCount()">
                                        <label class="form-check-label w-100 cursor-pointer" for="place_check_{{ $loop->index }}">
                                            <div class="fw-semibold text-dark text-wrap text-break" style="font-size: 12px;" title="{{ $place['name'] }}">
                                                {{ $place['name'] }}
                                            </div>
                                            <div class="d-flex align-items-center gap-1 mt-1 small text-muted" style="font-size: 11px;">
                                                @if(!empty($place['city']))
                                                    <span><i class="bx bx-buildings"></i> {{ $place['city'] }}</span> &middot;
                                                @endif
                                                <span class="badge bg-label-info py-0 px-1">{{ $place['zone'] ?? 'ICA' }}</span>
                                            </div>
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-muted small p-3 text-center mb-0">No business places found.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- RIGHT COLUMN: Post Content & Related Fields -->
                        <div class="col-lg-7">
                            <h6 class="fw-bold fs-6 text-dark mb-3">
                                <i class="bx bx-detail text-primary me-1"></i> 2. Post Details &amp; Fields
                            </h6>

                            <!-- Topic Type Selector -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Topic Type <span class="text-danger">*</span></label>
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="p-2 border rounded w-100 cursor-pointer d-flex align-items-center gap-2 topic-radio-label active bg-label-primary">
                                            <input type="radio" name="topic_type" value="STANDARD" checked onchange="onTopicTypeChange(this.value)">
                                            <div>
                                                <div class="fw-bold small">What's New</div>
                                                <small class="text-muted" style="font-size: 10.5px;">Standard update</small>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="p-2 border rounded w-100 cursor-pointer d-flex align-items-center gap-2 topic-radio-label">
                                            <input type="radio" name="topic_type" value="OFFER" onchange="onTopicTypeChange(this.value)">
                                            <div>
                                                <div class="fw-bold small">Special Offer</div>
                                                <small class="text-muted" style="font-size: 10.5px;">Coupon &amp; discount</small>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="p-2 border rounded w-100 cursor-pointer d-flex align-items-center gap-2 topic-radio-label">
                                            <input type="radio" name="topic_type" value="EVENT" onchange="onTopicTypeChange(this.value)">
                                            <div>
                                                <div class="fw-bold small">Event / Workshop</div>
                                                <small class="text-muted" style="font-size: 10.5px;">Schedule &amp; dates</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Post Summary / Body -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-semibold text-dark mb-0">Summary / Body Text <span class="text-danger">*</span></label>
                                    <small class="text-muted"><span id="charCount">0</span> / 1500 chars</small>
                                </div>
                                <textarea name="summary" id="postSummaryInput" class="form-control" rows="5" placeholder="Share news, batch announcements, scholarships, placement updates with your prospective students..." maxlength="1500" required onkeyup="updateCharCount()"></textarea>
                            </div>

                            <!-- Featured Image / Media -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Featured Image / Creative</label>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <input type="file" name="featured_image_file" class="form-control" accept="image/*" onchange="previewUploadImage(this)">
                                        <small class="text-muted" style="font-size: 11px;">Upload PNG / JPG file</small>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="url" name="featured_image_url" id="featuredImageUrlInput" class="form-control" placeholder="Or paste image URL (https://...)" oninput="previewUrlImage(this.value)">
                                        <small class="text-muted" style="font-size: 11px;">Direct web link to image</small>
                                    </div>
                                </div>
                                <div id="imagePreviewContainer" class="mt-2 d-none">
                                    <img id="imagePreviewEl" src="" alt="Image Preview" class="rounded border" style="max-height: 120px; object-fit: cover;">
                                </div>
                            </div>

                            <!-- Conditional Offer Fields -->
                            <div id="offerFieldsSection" class="p-3 bg-light rounded border mb-3 d-none">
                                <h6 class="fw-bold text-warning mb-2"><i class="bx bx-purchase-tag me-1"></i> Special Offer Details</h6>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Coupon Code</label>
                                        <input type="text" name="coupon_code" class="form-control form-control-sm" placeholder="e.g. ICAFALL2026">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Valid From</label>
                                        <input type="date" name="offer_valid_from" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Valid To</label>
                                        <input type="date" name="offer_valid_to" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-12 mt-2">
                                        <label class="form-label small fw-semibold">Terms &amp; Conditions</label>
                                        <input type="text" name="terms_conditions" class="form-control form-control-sm" placeholder="e.g. Valid on spot registrations for CIA course.">
                                    </div>
                                </div>
                            </div>

                            <!-- Conditional Event Fields -->
                            <div id="eventFieldsSection" class="p-3 bg-light rounded border mb-3 d-none">
                                <h6 class="fw-bold text-info mb-2"><i class="bx bx-calendar-event me-1"></i> Event / Workshop Details</h6>
                                <div class="row g-2">
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Event Title</label>
                                        <input type="text" name="event_title" class="form-control form-control-sm" placeholder="e.g. Pan-India Finance &amp; Accounting Placement Drive">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Start Date &amp; Time</label>
                                        <input type="datetime-local" name="event_start_date" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">End Date &amp; Time</label>
                                        <input type="datetime-local" name="event_end_date" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>

                            <!-- Call to Action (CTA) -->
                            <div class="row g-2">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold text-dark">Call to Action (Button)</label>
                                    <select name="cta_action_type" class="form-select">
                                        <option value="LEARN_MORE" selected>Learn More</option>
                                        <option value="SIGN_UP">Sign Up</option>
                                        <option value="BOOK">Book Now</option>
                                        <option value="CALL">Call Now</option>
                                        <option value="ORDER">Order Online</option>
                                        <option value="SHOP">Shop Now</option>
                                        <option value="NONE">No Button</option>
                                    </select>
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label fw-semibold text-dark">Button Link URL</label>
                                    <input type="url" name="cta_url" class="form-control" placeholder="https://www.icajobguarantee.com/courses" value="https://www.icajobguarantee.com/courses">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer with the User-Requested Submit Button -->
                <div class="modal-footer bg-light py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Will generate draft records for proofreading before publish.</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm" id="btnMakeItDraft">
                            <i class="bx bx-file me-1"></i> Make it Druft
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================================
     PROOFREAD & EDIT POST MODAL (#proofreadPostModal)
     ========================================================================= -->
<div class="modal fade" id="proofreadPostModal" tabindex="-1" aria-labelledby="proofreadPostModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-label-primary py-3">
                <h5 class="modal-title fw-bold" id="proofreadPostModalLabel">
                    <i class="bx bx-edit text-primary me-1"></i> Proofread &amp; Edit Post
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" id="proofreadPostForm" action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="places_submitted" value="1">
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <!-- LEFT COLUMN: Editable Target Business Places -->
                        <div class="col-lg-5 border-end">
                            <div id="proofreadGroupPlacesSection" class="p-3 bg-label-primary rounded border border-primary border-opacity-25 h-100 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-1 gap-2 flex-wrap">
                                    <span class="fw-bold text-primary">
                                        <i class="bx bx-buildings me-1"></i> Target Business Places (<span id="proofreadPlacesCount">0</span>)
                                    </span>
                                    <span id="proofreadPlacesModeBadge" class="badge bg-primary">Single Place</span>
                                </div>
                                <p class="small text-muted mb-2" style="font-size: 11.5px;">
                                    Remove or add target Google Business Profiles below. Clicking <strong>"Publish Live Now"</strong> will push this post to all <strong id="proofreadPlacesCountText">0</strong> selected place(s):
                                </p>

                                <!-- Selected Places Removable Chips -->
                                <div id="proofreadPlacesBadgesContainer" class="d-flex flex-wrap gap-1 p-2 bg-white rounded border mb-2" style="max-height: 115px; overflow-y: auto;">
                                    <!-- Populated dynamically by JS -->
                                </div>
                                <div id="proofreadPlacesError" class="text-danger small fw-semibold mb-2 d-none">
                                    <i class="bx bx-error-circle me-1"></i> Please select at least one target business place.
                                </div>

                                <!-- Place Search & Zone Filters -->
                                <div class="mb-2">
                                    <div class="input-group input-group-sm mb-2">
                                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                                        <input type="text" id="proofreadPlaceSearchInput" class="form-control" placeholder="Search center by name, city..." onkeyup="filterProofreadPlacesList()">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-primary bg-white" onclick="selectAllProofreadPlaces(true)">Select All</button>
                                            <button type="button" class="btn btn-outline-secondary bg-white" onclick="selectAllProofreadPlaces(false)">Deselect All</button>
                                        </div>
                                        <select id="proofreadPlaceZoneFilter" class="form-select form-select-sm w-auto" onchange="filterProofreadPlacesList()">
                                            <option value="">All Zones</option>
                                            @foreach($accounts as $accId => $zName)
                                                <option value="{{ strtolower($zName) }}">{{ $zName }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Scrollable Business Places Checklist -->
                                <div class="border rounded p-2 bg-light flex-grow-1" style="max-height: 300px; overflow-y: auto;" id="proofreadPlacesCheckboxContainer">
                                    @forelse($businessPlaces as $place)
                                        @php
                                            $placeVal = !empty($place['id']) ? $place['id'] : ($place['place_id'] ?? '');
                                        @endphp
                                        <div class="form-check p-2 rounded mb-1 bg-white border proofread-place-item-row"
                                             data-name="{{ strtolower($place['name']) }}"
                                             data-city="{{ strtolower($place['city'] ?? '') }}"
                                             data-zone="{{ strtolower($place['zone'] ?? '') }}">
                                            <input class="form-check-input proofread-place-checkbox"
                                                   type="checkbox"
                                                   name="places[]"
                                                   value="{{ $placeVal }}"
                                                   data-center-id="{{ $place['id'] ?? '' }}"
                                                   data-place-id="{{ $place['place_id'] ?? '' }}"
                                                   data-location-id="{{ $place['location_id'] ?? '' }}"
                                                   data-place-name="{{ $place['name'] }}"
                                                   id="proofread_place_check_{{ $loop->index }}"
                                                   onchange="updateProofreadPlacesUI()">
                                            <label class="form-check-label w-100 cursor-pointer" for="proofread_place_check_{{ $loop->index }}">
                                                <div class="fw-semibold text-dark text-wrap text-break" title="{{ $place['name'] }}">
                                                    {{ $place['name'] }}
                                                </div>
                                                <div class="d-flex align-items-center gap-1 mt-1 small text-muted flex-wrap" style="font-size: 11px;">
                                                    @if(!empty($place['city']))
                                                        <span><i class="bx bx-buildings"></i> {{ $place['city'] }}</span> &middot;
                                                    @endif
                                                    <span class="badge bg-label-info py-0 px-1">{{ $place['zone'] ?? 'ICA' }}</span>
                                                </div>
                                            </label>
                                        </div>
                                    @empty
                                        <p class="text-muted small p-3 text-center mb-0">No business places found.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT COLUMN: Post Content, Media & Status -->
                        <div class="col-lg-7">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Center / Business Place</label>
                                        <input type="text" id="proofreadCenterTitle" class="form-control bg-light" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Topic Type</label>
                                        <select name="topic_type" id="proofreadTopicType" class="form-select">
                                            <option value="STANDARD">What's New (Standard)</option>
                                            <option value="OFFER">Special Offer</option>
                                            <option value="EVENT">Event / Workshop</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Summary / Body Text</label>
                                        <textarea name="summary" id="proofreadSummary" class="form-control" rows="6" required></textarea>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-5">
                                            <label class="form-label fw-semibold">CTA Button</label>
                                            <select name="cta_action_type" id="proofreadCtaType" class="form-select">
                                                <option value="LEARN_MORE">Learn More</option>
                                                <option value="SIGN_UP">Sign Up</option>
                                                <option value="BOOK">Book Now</option>
                                                <option value="CALL">Call Now</option>
                                                <option value="NONE">None</option>
                                            </select>
                                        </div>
                                        <div class="col-md-7">
                                            <label class="form-label fw-semibold">Button URL</label>
                                            <input type="url" name="cta_url" id="proofreadCtaUrl" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Featured Image</label>
                                        <div class="border rounded p-1 text-center bg-light mb-2">
                                            <img id="proofreadImagePreview" src="" alt="Post Image" class="img-fluid rounded" style="max-height: 140px; object-fit: cover;">
                                        </div>
                                        <input type="url" name="featured_image_url" id="proofreadImageUrl" class="form-control form-control-sm mb-2" placeholder="Image URL">
                                        <input type="file" name="featured_image_file" class="form-control form-control-sm" accept="image/*">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Google Search / Maps Link</label>
                                        <div class="input-group input-group-sm">
                                            <input type="text" id="proofreadSearchUrl" class="form-control bg-light" readonly>
                                            <a id="proofreadSearchUrlLink" href="#" target="_blank" class="btn btn-outline-primary" title="Open Google Search link">
                                                <i class="bx bx-link-external"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Current State</label>
                                        <div id="proofreadStateBadge"></div>
                                    </div>
                                    @if(!$isConnected)
                                        <div class="alert alert-warning py-2 px-2 small mb-0" style="font-size: 11px;">
                                            <i class="bx bx-info-circle me-1"></i> Google account is currently disconnected. "Publish Live Now" publishes on your website. Connect Google to sync directly to GBP.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="schedule_publish" value="1" id="proofreadScheduleToggle" onchange="updateProofreadPlacesUI()">
                            <label class="form-check-label small fw-semibold text-dark" for="proofreadScheduleToggle">
                                Run via Scheduled Background Task <span class="text-muted">(auto for &gt; {{ \App\Http\Controllers\Administrator\GmbPostController::SCHEDULE_PLACE_THRESHOLD }} places)</span>
                            </label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="status" value="0" class="btn btn-outline-warning">
                            <i class="bx bx-save me-1"></i> Save Draft
                        </button>
                        <button type="submit" name="publish_now" value="1" class="btn btn-success fw-bold shadow-sm" id="proofreadPublishBtn">
                            <i class="bx bx-check-circle me-1"></i> <span id="proofreadPublishBtnText">Publish Live Now</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================================
     JAVASCRIPT LOGIC
     ========================================================================= -->
<script>
    // Update char counter
    function updateCharCount() {
        var input = document.getElementById('postSummaryInput');
        var counter = document.getElementById('charCount');
        if (input && counter) {
            counter.textContent = input.value.length;
        }
    }

    // Toggle Offer/Event conditional fields in Bulk Modal
    function onTopicTypeChange(topic) {
        var offerSection = document.getElementById('offerFieldsSection');
        var eventSection = document.getElementById('eventFieldsSection');

        document.querySelectorAll('.topic-radio-label').forEach(function(el) {
            el.classList.remove('active', 'bg-label-primary');
        });

        var checkedRadio = document.querySelector('input[name="topic_type"]:checked');
        if (checkedRadio) {
            checkedRadio.closest('.topic-radio-label').classList.add('active', 'bg-label-primary');
        }

        if (topic === 'OFFER') {
            offerSection.classList.remove('d-none');
            eventSection.classList.add('d-none');
        } else if (topic === 'EVENT') {
            eventSection.classList.remove('d-none');
            offerSection.classList.add('d-none');
        } else {
            offerSection.classList.add('d-none');
            eventSection.classList.add('d-none');
        }
    }

    // Shared helper to filter place rows in Bulk or Proofread modal
    function filterPlaceItems(containerSelector, rowSelector, searchInputId, zoneFilterId) {
        var searchEl = document.getElementById(searchInputId);
        var zoneEl = document.getElementById(zoneFilterId);
        var search = (searchEl ? searchEl.value : '').toLowerCase().trim();
        var zone = (zoneEl ? zoneEl.value : '').toLowerCase().trim();
        var items = document.querySelectorAll(containerSelector + ' ' + rowSelector);

        items.forEach(function(row) {
            var name = row.getAttribute('data-name') || '';
            var city = row.getAttribute('data-city') || '';
            var rZone = row.getAttribute('data-zone') || '';

            var matchesSearch = (!search) || name.includes(search) || city.includes(search);
            var matchesZone = (!zone) || rZone.includes(zone);

            row.style.display = (matchesSearch && matchesZone) ? '' : 'none';
        });
    }

    // Shared helper to select/deselect visible place checkboxes
    function toggleVisiblePlaceCheckboxes(containerSelector, rowSelector, checkboxSelector, select, onUpdate) {
        var checkboxes = document.querySelectorAll(containerSelector + ' ' + rowSelector + ':not([style*="display: none"]) ' + checkboxSelector);
        checkboxes.forEach(function(cb) {
            cb.checked = select;
        });
        if (typeof onUpdate === 'function') {
            onUpdate();
        }
    }

    // Filter places in Bulk modal
    function filterPlacesList() {
        filterPlaceItems('#placesCheckboxContainer', '.place-item-row', 'placeSearchInput', 'placeZoneFilter');
    }

    // Select/Deselect all places in Bulk modal
    function selectAllPlaces(select) {
        toggleVisiblePlaceCheckboxes('#placesCheckboxContainer', '.place-item-row', '.place-checkbox', select, updateSelectedPlacesCount);
    }

    // Update places count badge in Bulk modal
    function updateSelectedPlacesCount() {
        var checked = document.querySelectorAll('#placesCheckboxContainer .place-checkbox:checked').length;
        var badge = document.getElementById('selectedPlacesBadge');
        if (badge) {
            badge.textContent = checked + ' selected';
            if (checked > 0) {
                badge.className = 'badge bg-success rounded-pill';
            } else {
                badge.className = 'badge bg-primary rounded-pill';
            }
        }
    }

    // Filter places in Proofread modal
    function filterProofreadPlacesList() {
        filterPlaceItems('#proofreadPlacesCheckboxContainer', '.proofread-place-item-row', 'proofreadPlaceSearchInput', 'proofreadPlaceZoneFilter');
    }

    // Select/Deselect all places in Proofread modal
    function selectAllProofreadPlaces(select) {
        toggleVisiblePlaceCheckboxes('#proofreadPlacesCheckboxContainer', '.proofread-place-item-row', '.proofread-place-checkbox', select, updateProofreadPlacesUI);
    }

    // Image previews
    function previewUploadImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById('imagePreviewEl');
                var container = document.getElementById('imagePreviewContainer');
                preview.src = e.target.result;
                container.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewUrlImage(url) {
        var preview = document.getElementById('imagePreviewEl');
        var container = document.getElementById('imagePreviewContainer');
        if (url && url.length > 5) {
            preview.src = url;
            container.classList.remove('d-none');
        } else {
            container.classList.add('d-none');
        }
    }

    // Table Row Checkboxes & Bulk Action Floating Bar
    document.addEventListener('DOMContentLoaded', function() {
        var selectAllCheckbox = document.getElementById('selectAllCheckbox');
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                var checked = this.checked;
                document.querySelectorAll('.post-row-checkbox').forEach(function(cb) {
                    cb.checked = checked;
                });
                onRowCheckboxChange();
            });
        }
    });

    function onRowCheckboxChange() {
        var checkedBoxes = document.querySelectorAll('.post-row-checkbox:checked');
        var count = checkedBoxes.length;
        var bulkBar = document.getElementById('bulkActionsBar');
        var countSpan = document.getElementById('selectedCountSpan');

        if (countSpan) countSpan.textContent = count;

        if (count > 0) {
            bulkBar.classList.remove('d-none');
        } else {
            bulkBar.classList.add('d-none');
        }
    }

    function clearAllSelections() {
        document.querySelectorAll('.post-row-checkbox').forEach(function(cb) {
            cb.checked = false;
        });
        var selectAllCheckbox = document.getElementById('selectAllCheckbox');
        if (selectAllCheckbox) selectAllCheckbox.checked = false;
        onRowCheckboxChange();
    }

    function submitBulkAction(actionType) {
        var checkedBoxes = document.querySelectorAll('.post-row-checkbox:checked');
        if (checkedBoxes.length === 0) {
            alert('Please select at least one post.');
            return;
        }

        if (actionType === 'delete' && !confirm('Are you sure you want to delete ' + checkedBoxes.length + ' selected post(s)? Any live posts will also be automatically removed from Google Business Profile.')) {
            return;
        }

        var form = document.getElementById('bulkActionForm');
        var container = document.getElementById('bulkSelectedPostsContainer');
        document.getElementById('bulkActionType').value = actionType;

        container.innerHTML = '';
        checkedBoxes.forEach(function(cb) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_posts[]';
            input.value = cb.value;
            container.appendChild(input);
        });

        form.submit();
    }

    // Match a post's target place descriptor to an existing checkbox in #proofreadPlacesCheckboxContainer
    function findMatchingProofreadCheckbox(target) {
        var checkboxes = Array.prototype.slice.call(
            document.querySelectorAll('#proofreadPlacesCheckboxContainer .proofread-place-checkbox')
        );
        var identifier = target.identifier !== undefined && target.identifier !== null ? String(target.identifier).trim() : '';
        var centerId = target.center_id !== undefined && target.center_id !== null ? String(target.center_id).trim() : '';
        var placeId = target.place_id !== undefined && target.place_id !== null ? String(target.place_id).trim() : '';
        var locationId = target.location_id !== undefined && target.location_id !== null ? String(target.location_id).trim() : '';
        var title = target.centre_title ? String(target.centre_title).trim().toLowerCase() : '';

        var match = checkboxes.find(function(cb) {
            return identifier && cb.value && String(cb.value).trim() === identifier;
        });
        if (match) return match;

        if (centerId) {
            match = checkboxes.find(function(cb) {
                return cb.dataset.centerId && String(cb.dataset.centerId).trim() === centerId;
            });
            if (match) return match;
        }

        if (placeId) {
            match = checkboxes.find(function(cb) {
                return cb.dataset.placeId && String(cb.dataset.placeId).trim() === placeId;
            });
            if (match) return match;
        }

        if (locationId) {
            match = checkboxes.find(function(cb) {
                return cb.dataset.locationId && String(cb.dataset.locationId).trim() === locationId;
            });
            if (match) return match;
        }

        if (title && !centerId && !placeId && !locationId) {
            match = checkboxes.find(function(cb) {
                return cb.dataset.placeName && cb.dataset.placeName.trim().toLowerCase() === title;
            });
            if (match) return match;
        }

        return null;
    }

    // Add a temporary fallback row when a post targets a place not in the static businessPlaces list
    function appendCustomProofreadPlaceRow(target, index) {
        var container = document.getElementById('proofreadPlacesCheckboxContainer');
        if (!container) return null;

        var val = target.identifier || target.center_id || target.place_id || (target.location_id ? ('loc:' + target.location_id) : '');
        if (!val) return null;

        var displayName = target.centre_title || target.place_id || ('Place #' + val);
        var inputId = 'proofread_custom_place_check_' + index;

        var row = document.createElement('div');
        row.className = 'form-check p-2 rounded mb-1 bg-white border proofread-place-item-row proofread-custom-place-row';
        row.setAttribute('data-name', displayName.toLowerCase());
        row.setAttribute('data-city', '');
        row.setAttribute('data-zone', '');

        var input = document.createElement('input');
        input.className = 'form-check-input proofread-place-checkbox';
        input.type = 'checkbox';
        input.name = 'places[]';
        input.value = String(val);
        input.id = inputId;
        input.checked = true;
        input.dataset.centerId = target.center_id ? String(target.center_id) : '';
        input.dataset.placeId = target.place_id ? String(target.place_id) : '';
        input.dataset.locationId = target.location_id ? String(target.location_id) : '';
        input.dataset.placeName = displayName;
        input.addEventListener('change', updateProofreadPlacesUI);

        var label = document.createElement('label');
        label.className = 'form-check-label w-100 cursor-pointer';
        label.setAttribute('for', inputId);

        var titleDiv = document.createElement('div');
        titleDiv.className = 'fw-semibold text-dark text-wrap text-break';
        titleDiv.title = displayName;
        titleDiv.textContent = displayName;

        var metaDiv = document.createElement('div');
        metaDiv.className = 'd-flex align-items-center gap-1 mt-1 small text-muted flex-wrap';
        metaDiv.style.fontSize = '11px';

        var badge = document.createElement('span');
        badge.className = 'badge bg-label-secondary py-0 px-1';
        badge.textContent = 'Assigned Place';
        metaDiv.appendChild(badge);

        label.appendChild(titleDiv);
        label.appendChild(metaDiv);
        row.appendChild(input);
        row.appendChild(label);
        container.prepend(row);

        return input;
    }

    // Sync selected chips, counts, center summary, and publish button text inside #proofreadPostModal
    function updateProofreadPlacesUI() {
        var checkedBoxes = Array.prototype.slice.call(
            document.querySelectorAll('#proofreadPlacesCheckboxContainer .proofread-place-checkbox:checked')
        );
        var count = checkedBoxes.length;

        var countSpan = document.getElementById('proofreadPlacesCount');
        var countText = document.getElementById('proofreadPlacesCountText');
        var modeBadge = document.getElementById('proofreadPlacesModeBadge');
        var badgesCont = document.getElementById('proofreadPlacesBadgesContainer');
        var centerInput = document.getElementById('proofreadCenterTitle');
        var publishBtnText = document.getElementById('proofreadPublishBtnText');
        var errEl = document.getElementById('proofreadPlacesError');
        var stateBadgeEl = document.getElementById('proofreadStateBadge');
        var modalForm = document.getElementById('proofreadPostForm');

        if (countSpan) countSpan.textContent = count;
        if (countText) countText.textContent = count;

        if (modeBadge) {
            if (count > 1) {
                modeBadge.className = 'badge bg-primary';
                modeBadge.textContent = 'Single Proofread → Multi-Publish';
            } else if (count === 1) {
                modeBadge.className = 'badge bg-info';
                modeBadge.textContent = 'Single Business Place';
            } else {
                modeBadge.className = 'badge bg-danger';
                modeBadge.textContent = 'No Place Selected';
            }
        }

        if (errEl && count > 0) {
            errEl.classList.add('d-none');
        }

        if (badgesCont) {
            badgesCont.innerHTML = '';
            if (count === 0) {
                var emptyMsg = document.createElement('span');
                emptyMsg.className = 'text-muted small py-1';
                emptyMsg.textContent = 'No target business places selected. Check places below to add.';
                badgesCont.appendChild(emptyMsg);
            } else {
                checkedBoxes.forEach(function(cb) {
                    var placeName = cb.dataset.placeName || cb.value || 'Center';

                    var chip = document.createElement('span');
                    chip.className = 'badge bg-label-primary text-dark border border-primary border-opacity-25 d-inline-flex align-items-center gap-1 px-2 py-1 text-wrap text-break text-start';

                    var icon = document.createElement('i');
                    icon.className = 'bx bx-map-pin text-danger flex-shrink-0';
                    chip.appendChild(icon);

                    var textSpan = document.createElement('span');
                    textSpan.textContent = placeName;
                    chip.appendChild(textSpan);

                    var removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn-close ms-1 flex-shrink-0';
                    removeBtn.style.fontSize = '8px';
                    removeBtn.setAttribute('aria-label', 'Remove ' + placeName);
                    removeBtn.title = 'Remove ' + placeName;
                    removeBtn.addEventListener('click', function() {
                        cb.checked = false;
                        updateProofreadPlacesUI();
                    });
                    chip.appendChild(removeBtn);

                    badgesCont.appendChild(chip);
                });
            }
        }

        if (centerInput) {
            if (count === 0) {
                centerInput.value = 'No business place selected';
            } else if (count === 1) {
                centerInput.value = checkedBoxes[0].dataset.placeName || checkedBoxes[0].value;
            } else {
                var firstName = checkedBoxes[0].dataset.placeName || checkedBoxes[0].value;
                centerInput.value = count + ' Business Places (' + firstName + ' + ' + (count - 1) + ' more)';
            }
        }

        var scheduleThreshold = {{ \App\Http\Controllers\Administrator\GmbPostController::SCHEDULE_PLACE_THRESHOLD }};
        var scheduleToggle = document.getElementById('proofreadScheduleToggle');
        if (scheduleToggle) {
            if (count > scheduleThreshold) {
                scheduleToggle.checked = true;
                scheduleToggle.disabled = true;
            } else {
                scheduleToggle.disabled = false;
            }
        }

        if (publishBtnText) {
            var useSchedule = (count > scheduleThreshold) || (scheduleToggle && scheduleToggle.checked);
            if (useSchedule && count > 1) {
                publishBtnText.textContent = 'Schedule & Publish All ' + count + ' Profiles';
            } else if (useSchedule) {
                publishBtnText.textContent = 'Schedule Background Publish';
            } else if (count > 1) {
                publishBtnText.textContent = 'Publish Live to All ' + count + ' Profiles';
            } else {
                publishBtnText.textContent = 'Publish Live Now';
            }
        }

        if (stateBadgeEl && modalForm && modalForm.dataset.isDraft === '1') {
            stateBadgeEl.innerHTML = count > 1
                ? '<span class="badge bg-warning text-dark"><i class="bx bx-layer me-1"></i> Group Draft (' + count + ' Places)</span>'
                : '<span class="badge bg-warning text-dark"><i class="bx bx-edit-alt me-1"></i> Draft (Proofreading Required)</span>';
        }
    }

    var autoRunBatchesActive = false;

    function toggleAutoRunScheduledBatches() {
        var btn = document.getElementById('autoRunBatchesBtn');
        var statusEl = document.getElementById('scheduledQueueStatusText');

        if (autoRunBatchesActive) {
            autoRunBatchesActive = false;
            if (btn) btn.innerHTML = '<i class="bx bx-fast-forward me-1"></i> Auto-Process All in Browser';
            return;
        }

        autoRunBatchesActive = true;
        if (btn) btn.innerHTML = '<i class="bx bx-stop-circle me-1"></i> Stop Auto-Process';
        runNextScheduledBatchLoop(statusEl, btn);
    }

    function runNextScheduledBatchLoop(statusEl, btn) {
        if (!autoRunBatchesActive) return;

        var csrfMeta = document.querySelector('meta[name="csrf-token"]');
        var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

        if (statusEl) {
            statusEl.textContent = 'Processing next batch in background... Please keep this tab open.';
        }

        fetch('{{ route("admin-gmb-posts-process-scheduled") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({})
        })
        .then(function(resp) {
            if (!resp.ok) throw new Error('HTTP ' + resp.status);
            return resp.json();
        })
        .then(function(data) {
            if (statusEl && data.message) {
                statusEl.textContent = data.message;
            }

            if ((data.remaining_posts || 0) > 0 && autoRunBatchesActive) {
                setTimeout(function() {
                    runNextScheduledBatchLoop(statusEl, btn);
                }, data.locked ? 3000 : 800);
            } else {
                autoRunBatchesActive = false;
                if (btn) btn.innerHTML = '<i class="bx bx-check me-1"></i> Completed! Reloading...';
                setTimeout(function() {
                    window.location.reload();
                }, 900);
            }
        })
        .catch(function(err) {
            autoRunBatchesActive = false;
            if (btn) btn.innerHTML = '<i class="bx bx-fast-forward me-1"></i> Auto-Process All in Browser';
            if (statusEl) {
                statusEl.textContent = 'Batch request paused (' + err.message + '). You can click Auto-Process again or let cron finish.';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        var proofreadForm = document.getElementById('proofreadPostForm');
        if (proofreadForm) {
            proofreadForm.addEventListener('submit', function(e) {
                var checkedCount = document.querySelectorAll('#proofreadPlacesCheckboxContainer .proofread-place-checkbox:checked').length;
                var errEl = document.getElementById('proofreadPlacesError');
                if (checkedCount === 0) {
                    e.preventDefault();
                    if (errEl) errEl.classList.remove('d-none');
                    var searchInput = document.getElementById('proofreadPlaceSearchInput');
                    if (searchInput) searchInput.focus();
                } else if (errEl) {
                    errEl.classList.add('d-none');
                }
            });
        }
    });

    // Proofread / Edit Modal
    function openProofreadModal(post) {
        if (!post) return;

        var form = document.getElementById('proofreadPostForm');
        var updateUrlTemplate = '{{ route("admin-update-post", ["id" => "__POST_ID__"]) }}';
        form.action = updateUrlTemplate.replace('__POST_ID__', post.id);

        var isDraft = (String(post.state || '').toUpperCase() === 'DRAFT' || post.status == 0);
        form.dataset.isDraft = isDraft ? '1' : '0';

        document.getElementById('proofreadTopicType').value = (post.topic_type || 'STANDARD').toUpperCase();
        document.getElementById('proofreadSummary').value = post.summary || '';

        // Reset place filters, custom rows, and checkboxes
        var searchInput = document.getElementById('proofreadPlaceSearchInput');
        var zoneSelect = document.getElementById('proofreadPlaceZoneFilter');
        if (searchInput) searchInput.value = '';
        if (zoneSelect) zoneSelect.value = '';

        document.querySelectorAll('#proofreadPlacesCheckboxContainer .proofread-custom-place-row').forEach(function(row) {
            row.remove();
        });
        document.querySelectorAll('#proofreadPlacesCheckboxContainer .proofread-place-checkbox').forEach(function(cb) {
            cb.checked = false;
        });
        filterProofreadPlacesList();

        // Build target place descriptors from group details or single post fields
        var targets = [];
        if (Array.isArray(post.places_details) && post.places_details.length > 0) {
            targets = post.places_details;
        } else if (Array.isArray(post.target_places) && post.target_places.length > 0) {
            targets = post.target_places.map(function(tp) {
                var valStr = String(tp);
                var isNum = /^\d+$/.test(valStr);
                return {
                    identifier: valStr,
                    center_id: isNum ? valStr : null,
                    place_id: isNum ? null : valStr,
                    centre_title: null
                };
            });
        } else if (post.center_id || post.place_id || post.location_id || (post.center && (post.center.id || post.center.place_id))) {
            targets = [{
                identifier: post.center_id || (post.center ? post.center.id : null) || post.place_id || (post.center ? post.center.place_id : null),
                center_id: post.center_id || (post.center ? post.center.id : null),
                place_id: post.place_id || (post.center ? post.center.place_id : null),
                location_id: post.location_id || null,
                centre_title: (post.center && post.center.name) ? post.center.name : (post.centre_title || 'Center')
            }];
        }

        targets.forEach(function(target, idx) {
            var cb = findMatchingProofreadCheckbox(target);
            if (cb) {
                cb.checked = true;
            } else {
                appendCustomProofreadPlaceRow(target, idx);
            }
        });

        var ctaType = post.cta_action_type || 'LEARN_MORE';
        document.getElementById('proofreadCtaType').value = ctaType;
        var ctaUrl = post.cta_button_url || post.cta_url || '';
        if (!ctaUrl || ctaUrl.includes('localhost') || ctaUrl.includes('127.0.0.1')) {
            ctaUrl = 'https://www.icajobguarantee.com/courses';
        }
        document.getElementById('proofreadCtaUrl').value = ctaUrl;

        var img = post.featured_image || post.image_url || '';
        document.getElementById('proofreadImageUrl').value = img;
        var imgPreview = document.getElementById('proofreadImagePreview');
        if (img) {
            imgPreview.src = img;
            imgPreview.style.display = 'block';
        } else {
            imgPreview.style.display = 'none';
        }

        var stateBadgeEl = document.getElementById('proofreadStateBadge');
        if (!isDraft && stateBadgeEl) {
            stateBadgeEl.innerHTML = '<span class="badge bg-success"><i class="bx bx-check-circle me-1"></i> Live / Published</span>';
        }

        var scheduleToggleEl = document.getElementById('proofreadScheduleToggle');
        if (scheduleToggleEl) {
            scheduleToggleEl.checked = false;
            scheduleToggleEl.disabled = false;
        }

        updateProofreadPlacesUI();
        if (targets.length === 0) {
            document.getElementById('proofreadCenterTitle').value = (post.center && post.center.name) ? post.center.name : (post.centre_title || 'Global Head Office');
        }

        var searchUrl = post.search_url || '';
        var searchUrlInput = document.getElementById('proofreadSearchUrl');
        var searchUrlLink = document.getElementById('proofreadSearchUrlLink');
        if (searchUrlInput) searchUrlInput.value = searchUrl;
        if (searchUrlLink) searchUrlLink.href = searchUrl || '#';

        var modalEl = document.getElementById('proofreadPostModal');
        var modal = (bootstrap.Modal && typeof bootstrap.Modal.getOrCreateInstance === 'function')
            ? bootstrap.Modal.getOrCreateInstance(modalEl)
            : new bootstrap.Modal(modalEl);
        modal.show();
    }
</script>
@endsection
