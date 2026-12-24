@extends('administrator.layouts.admin')

@section('title', 'Competitor Analysis — AI Post Suggestions')

@section('style')
<style>
    .competitor-chip {
        border: 1px solid #d9dee3;
        background: #fff;
        color: #566a7f;
        border-radius: 20px;
        padding: 0.28rem 0.75rem;
        font-size: 0.78rem;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .competitor-chip:hover {
        border-color: #696cff;
        color: #696cff;
        background: #f5f5ff;
    }
    .competitor-table th {
        white-space: nowrap;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .competitor-table td {
        vertical-align: top;
        font-size: 0.87rem;
    }
    .competitor-source-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        max-width: 280px;
        padding: 0.22rem 0.6rem;
        border-radius: 999px;
        border: 1px solid #d9dee3;
        background: #fff;
        color: #4b5563;
        font-size: 0.76rem;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .competitor-source-chip:hover {
        border-color: #696cff;
        color: #696cff;
        background: #f5f5ff;
    }
    .competitor-source-chip span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>
@endsection

@section('content')
@php
    $addSchedulerBaseUrl = route('admin-add-post-scheduler');
    $activePlatform = old('platform', $selectedPlatform ?? 'instagram');
@endphp

<div class="col-12">
    <!-- Header -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="mb-1 fw-bold text-dark">
                    <i class="bx bx-radar text-primary me-2"></i>AI Competitor Analysis &amp; Content Strategy
                </h5>
                <p class="text-muted mb-0 small">
                    Analyze competitors per social platform using your connected AI models to generate high-reach, high-engagement &amp; lead-focused posts tailored to ICA Edu Skills.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @foreach ($aiProviders as $aiKey => $aiInfo)
                    <span class="badge {{ $aiInfo['connected'] ? 'bg-label-success' : 'bg-label-secondary' }}">
                        {{ $aiInfo['name'] }}: {{ $aiInfo['connected'] ? 'Connected' : 'Off' }}
                    </span>
                @endforeach
                <a href="{{ route('admin-add-post-analysis') }}" class="btn btn-sm btn-outline-info">
                    <i class="bx bx-bar-chart-alt-2 me-1"></i> Post Analysis
                </a>
                <a href="{{ route('admin-post-schedulers') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bx bx-calendar-event me-1"></i> All Schedules
                </a>
            </div>
        </div>
    </div>

    <!-- Flash & Error Alerts -->
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session()->get('message') }}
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

    @if (!$hasConnectedAi)
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <i class="bx bx-error-circle me-1"></i>
                <strong>No AI Model Connected:</strong> Please connect Google Gemini, Anthropic Claude, or OpenAI first.
            </div>
            <a href="{{ route('admin-settings') }}#navs-pills-ai" class="btn btn-sm btn-warning fw-semibold">
                <i class="bx bx-cog me-1"></i> Configure AI Settings
            </a>
        </div>
    @endif

    <div id="competitorAjaxError" class="alert alert-danger d-none mb-4"></div>

    <!-- Analysis Input Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header border-bottom py-3">
            <h6 class="mb-0 fw-bold text-dark">
                <i class="bx bx-analyse text-primary me-1"></i> Run Platform Competitor Analysis
            </h6>
        </div>
        <form id="competitorAnalysisForm" method="POST" action="{{ route('admin-post-scheduler-competitor-analyze') }}">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="platform" class="form-label fw-semibold">Social Media Platform <span class="text-danger">*</span></label>
                        <select name="platform" id="platform" class="form-select" required>
                            @foreach ($platforms as $pKey => $pMeta)
                                <option value="{{ $pKey }}" {{ $activePlatform === $pKey ? 'selected' : '' }}>
                                    {{ $pMeta['name'] }} ({{ $pMeta['short'] }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="ai_provider" class="form-label fw-semibold">Connected AI Model</label>
                        <select name="ai_provider" id="ai_provider" class="form-select">
                            <option value="auto" {{ old('ai_provider', 'auto') === 'auto' ? 'selected' : '' }}>
                                Auto — Connected Default AI
                            </option>
                            @foreach ($aiProviders as $aiKey => $aiInfo)
                                <option value="{{ $aiKey }}"
                                    {{ $aiInfo['connected'] ? '' : 'disabled' }}
                                    {{ old('ai_provider') === $aiKey ? 'selected' : '' }}>
                                    {{ $aiInfo['name'] }} ({{ $aiInfo['model'] }}){{ $aiInfo['connected'] ? '' : ' — Not Connected' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="post_count" class="form-label fw-semibold">Posts Count</label>
                        <select name="post_count" id="post_count" class="form-select">
                            @foreach (($postCountOptions ?? [5, 7, 10, 15, 20, 25, 30]) as $cntOpt)
                                <option value="{{ $cntOpt }}" {{ (int) ($selectedPostCount ?? 10) === (int) $cntOpt ? 'selected' : '' }}>
                                    {{ $cntOpt }} Posts
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" id="runAnalysisBtn" class="btn btn-primary w-100 fw-semibold" {{ $hasConnectedAi ? '' : 'disabled' }}>
                            <i class="bx bx-analyse me-1"></i> Analysis
                        </button>
                    </div>

                    <div class="col-12">
                        <label for="competitor_input" class="form-label fw-semibold">
                            Competitor Handles, URLs, Campaign Focus or Notes
                        </label>
                        <textarea name="competitor_input" id="competitor_input" rows="4" class="form-control"
                            placeholder="Paste competitor page URLs, handles, or campaign brief (e.g., focus on B.Com graduate job-guarantee placements, Tally Prime + GST admissions, franchise partner inquiries, student salary stories)...">{{ old('competitor_input', $latestAnalysis['competitor_input'] ?? '') }}</textarea>

                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <button type="button" class="competitor-chip quick-brief-btn"
                                data-brief="Analyze top Indian accounting & vocational institute competitors running admissions campaigns for Tally Prime, GST, SAP FICO, and 100% Job Guarantee courses targeting B.Com graduates.">
                                + Admissions &amp; Job Guarantee Brief
                            </button>
                            <button type="button" class="competitor-chip quick-brief-btn"
                                data-brief="Focus on high-converting student placement success stories, campus interview drives, and salary package reels/posts that generate DMs and walk-in leads.">
                                + Placement &amp; Walk-in Leads
                            </button>
                            <button type="button" class="competitor-chip quick-brief-btn"
                                data-brief="Analyze vocational training franchise competitors to attract entrepreneurs looking to open a new skill-development center in Tier 2 &amp; Tier 3 cities.">
                                + Franchise Expansion Leads
                            </button>
                        </div>

                        <div class="form-check form-switch mt-3">
                            <input class="form-check-input" type="checkbox" id="enable_web_search" name="web_search" value="1"
                                {{ old('web_search', '1') ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-dark" for="enable_web_search">
                                <i class="bx bx-globe text-primary me-1"></i>
                                Live Web &amp; Global News Search (grounds suggestions in live web search, Google News, and pasted competitor URLs)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="competitorLoadingBox" class="card shadow-sm border-0 mb-4 d-none">
        <div class="card-body text-center py-5">
            <div class="spinner-border text-primary mb-3" role="status"></div>
            <h6 class="fw-bold mb-1">Analyzing Competitor Landscape with Connected AI...</h6>
            <p class="text-muted small mb-0">Generating ICA Edu Skills platform-specific post recommendations for maximum reach, engagement, and leads.</p>
        </div>
    </div>

    <!-- AI Suggestions Table Output -->
    <div id="competitorResultCard" class="card shadow-sm border-0 mb-4 {{ empty($latestAnalysis['posts']) ? 'd-none' : '' }}">
        <div class="card-header border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bx bx-table text-primary me-1"></i>
                    AI Recommended Posts — <span id="resPlatformName">{{ $latestAnalysis['platform_name'] ?? '' }}</span>
                </h5>
                <small class="text-muted" id="resMetaLine">
                    @if (!empty($latestAnalysis))
                        Generated via {{ $latestAnalysis['provider_name'] ?? '' }} ({{ $latestAnalysis['model'] ?? '' }})
                        &middot; {{ $latestAnalysis['generated_at'] ?? '' }}
                    @endif
                </small>
            </div>
            <span class="badge bg-label-success" id="resPostCountBadge">
                {{ !empty($latestAnalysis['posts']) ? count($latestAnalysis['posts']) : 0 }} Post Ideas
            </span>
        </div>

        <div class="card-body pb-2">
            <div class="alert alert-info mb-3 {{ empty($latestAnalysis['strategy_summary']) ? 'd-none' : '' }}" id="resStrategyBox">
                <strong><i class="bx bx-bulb me-1"></i> AI Strategy Insight (ICA Edu Skills):</strong>
                <div class="mt-1" id="resStrategyText">{{ $latestAnalysis['strategy_summary'] ?? '' }}</div>
            </div>

            <div class="border rounded p-2 px-3 mb-2 bg-light {{ empty($latestAnalysis['sources']) ? 'd-none' : '' }}" id="resSourcesBox">
                <div class="small fw-semibold text-muted mb-2">
                    <i class="bx bx-globe text-primary me-1"></i>Live Web &amp; News Research Sources
                </div>
                <div class="d-flex flex-wrap gap-2" id="resSourcesList">
                    @foreach (($latestAnalysis['sources'] ?? []) as $src)
                        @php
                            $srcUrl = is_array($src) ? trim((string) ($src['url'] ?? '')) : '';
                            $srcTitle = is_array($src) ? trim((string) ($src['title'] ?? ($src['source'] ?? $srcUrl))) : '';
                            $srcName = is_array($src) ? trim((string) ($src['source'] ?? '')) : '';
                            $isSafeUrl = preg_match('/^https?:\/\//i', $srcUrl) === 1;
                        @endphp
                        @if ($isSafeUrl)
                            <a href="{{ $srcUrl }}" target="_blank" rel="noopener noreferrer" class="competitor-source-chip" title="{{ $srcTitle }}{{ $srcName !== '' ? ' (' . $srcName . ')' : '' }}">
                                <i class="bx bx-link-external"></i>
                                <span>{{ $srcTitle !== '' ? $srcTitle : $srcUrl }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover competitor-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Format</th>
                        <th style="min-width: 210px;">Suggested Topic &amp; Hashtags</th>
                        <th>Category</th>
                        <th style="min-width: 190px;">Competitor Pattern</th>
                        <th style="min-width: 150px;">External Post Link</th>
                        <th style="min-width: 140px;">Date &amp; Time</th>
                        <th style="min-width: 220px;">Content Angle &amp; CTA</th>
                        <th>Goal &amp; Best Time</th>
                        <th style="min-width: 190px;">AI Rationale (ICA Business Model)</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody id="competitorPostsTbody">
                    @foreach (($latestAnalysis['posts'] ?? []) as $idx => $row)
                        @php
                            $extUrl = $row['external_post_url'] ?? '';
                            $searchUrl = $row['external_search_url'] ?? '';
                            $postDatetime = $row['competitor_post_datetime'] ?? '';
                            $scheduleQuery = [
                                'topic'           => $row['topic'] ?? '',
                                'type'            => $latestAnalysis['scheduler_type'] ?? 'Instagram',
                                'category'        => $row['category'] ?? 'Admissions',
                                'primary_keyword' => $row['primary_keyword'] ?? '',
                                'hashtags'        => $row['hashtags'] ?? '',
                                'competitor_url'  => $extUrl ?: $searchUrl,
                                'instruction'     => trim(($row['post_format'] ?? '') . ': ' . ($row['content_angle'] ?? '')),
                            ];
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $idx + 1 }}</td>
                            <td>
                                <span class="badge bg-label-primary">{{ $row['post_format'] ?? 'Post' }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark mb-1">{{ $row['topic'] ?? '' }}</div>
                                @if (!empty($row['primary_keyword']))
                                    <div class="small text-muted"><i class="bx bx-purchase-tag-alt"></i> {{ $row['primary_keyword'] }}</div>
                                @endif
                                @if (!empty($row['hashtags']))
                                    <div class="small text-info mt-1">{{ $row['hashtags'] }}</div>
                                @endif
                            </td>
                            <td><span class="badge bg-label-secondary">{{ $row['category'] ?? 'Admissions' }}</span></td>
                            <td class="small">{{ $row['competitor_benchmark'] ?? '' }}</td>
                            <td class="text-nowrap">
                                @if (!empty($extUrl))
                                    <a href="{{ $extUrl }}" target="_blank" rel="noopener noreferrer"
                                       class="btn btn-xs btn-outline-info">
                                        <i class="bx bx-link-external me-1"></i> View Post
                                    </a>
                                    <div class="small text-muted text-truncate mt-1" style="max-width: 155px;" title="{{ $extUrl }}">
                                        {{ $extUrl }}
                                    </div>
                                @elseif (!empty($searchUrl))
                                    <a href="{{ $searchUrl }}" target="_blank" rel="noopener noreferrer"
                                       class="btn btn-xs btn-outline-secondary">
                                        <i class="bx bx-search-alt me-1"></i> Find Post
                                    </a>
                                    <div class="small text-muted mt-1">No direct URL</div>
                                @else
                                    <span class="text-muted small">&mdash;</span>
                                @endif
                            </td>
                            <td class="small text-nowrap">
                                @if (!empty($postDatetime))
                                    <div class="fw-semibold text-dark">{{ $postDatetime }}</div>
                                @else
                                    <span class="text-muted">&mdash;</span>
                                @endif
                            </td>
                            <td class="small">{{ $row['content_angle'] ?? '' }}</td>
                            <td class="text-nowrap">
                                <span class="badge bg-label-success d-inline-block mb-1">{{ $row['target_metric'] ?? 'Reach + Leads' }}</span>
                                <div class="small text-muted">{{ $row['best_time'] ?? '' }}</div>
                            </td>
                            <td class="small text-muted">{{ $row['why_it_works'] ?? '' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ $addSchedulerBaseUrl . '?' . http_build_query($scheduleQuery) }}"
                                   class="btn btn-xs btn-outline-primary">
                                    <i class="bx bx-calendar-plus me-1"></i> Schedule
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Runs Log -->
    @if (!empty($recentAnalyses))
        <div class="card shadow-sm border-0">
            <div class="card-header border-bottom py-3">
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bx bx-history text-secondary me-1"></i> Recent Competitor Analysis Runs
                </h6>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Platform</th>
                            <th>AI Model Used</th>
                            <th>Suggestions</th>
                            <th>Notes / Brief</th>
                            <th>Run Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentAnalyses as $hist)
                            <tr>
                                <td class="fw-semibold">{{ $hist['platform_name'] ?? '' }}</td>
                                <td>{{ $hist['provider_name'] ?? '' }} ({{ $hist['model'] ?? '' }})</td>
                                <td>{{ $hist['post_count'] ?? 0 }} posts</td>
                                <td class="small text-muted">{{ $hist['competitor_input'] ?: 'Auto industry analysis' }}</td>
                                <td class="small text-muted">{{ $hist['generated_at'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const analyzeUrl = "{{ route('admin-post-scheduler-competitor-analyze') }}";
    const addSchedulerBaseUrl = "{{ route('admin-add-post-scheduler') }}";

    const form = document.getElementById('competitorAnalysisForm');
    const runBtn = document.getElementById('runAnalysisBtn');
    const loadingBox = document.getElementById('competitorLoadingBox');
    const resultCard = document.getElementById('competitorResultCard');
    const errorAlert = document.getElementById('competitorAjaxError');
    const briefInput = document.getElementById('competitor_input');

    document.querySelectorAll('.quick-brief-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!briefInput) return;
            const brief = this.getAttribute('data-brief') || '';
            briefInput.value = briefInput.value.trim()
                ? briefInput.value.trim() + '\n' + brief
                : brief;
            briefInput.focus();
        });
    });

    function createCellText(text, className = '') {
        const td = document.createElement('td');
        if (className) td.className = className;
        td.textContent = text || '';
        return td;
    }

    function renderPostsTable(result) {
        const tbody = document.getElementById('competitorPostsTbody');
        if (!tbody) return;
        tbody.innerHTML = '';

        document.getElementById('resPlatformName').textContent = result.platform_name || '';
        document.getElementById('resMetaLine').textContent =
            'Generated via ' + (result.provider_name || '') + ' (' + (result.model || '') + ') · ' + (result.generated_at || '');
        document.getElementById('resPostCountBadge').textContent = (result.posts?.length || 0) + ' Post Ideas';

        const strategyBox = document.getElementById('resStrategyBox');
        const strategyText = document.getElementById('resStrategyText');
        if (result.strategy_summary) {
            strategyText.textContent = result.strategy_summary;
            strategyBox.classList.remove('d-none');
        } else {
            strategyBox.classList.add('d-none');
        }

        const sourcesBox = document.getElementById('resSourcesBox');
        const sourcesList = document.getElementById('resSourcesList');
        if (sourcesBox && sourcesList) {
            sourcesList.innerHTML = '';
            const safeSources = Array.isArray(result.sources)
                ? result.sources.filter(function (src) {
                    return src && typeof src.url === 'string' && /^https?:\/\//i.test(src.url.trim());
                })
                : [];
            if (safeSources.length > 0) {
                safeSources.forEach(function (src) {
                    const url = src.url.trim();
                    const title = (src.title || src.source || url).trim();
                    const sourceName = (src.source || '').trim();

                    const chip = document.createElement('a');
                    chip.href = url;
                    chip.target = '_blank';
                    chip.rel = 'noopener noreferrer';
                    chip.className = 'competitor-source-chip';
                    chip.title = sourceName ? (title + ' (' + sourceName + ')') : title;

                    const icon = document.createElement('i');
                    icon.className = 'bx bx-link-external';
                    const textSpan = document.createElement('span');
                    textSpan.textContent = title || url;

                    chip.appendChild(icon);
                    chip.appendChild(textSpan);
                    sourcesList.appendChild(chip);
                });
                sourcesBox.classList.remove('d-none');
            } else {
                sourcesBox.classList.add('d-none');
            }
        }

        (result.posts || []).forEach(function (row, idx) {
            const tr = document.createElement('tr');

            tr.appendChild(createCellText(String(idx + 1), 'fw-semibold'));

            const formatTd = document.createElement('td');
            const formatBadge = document.createElement('span');
            formatBadge.className = 'badge bg-label-primary';
            formatBadge.textContent = row.post_format || 'Post';
            formatTd.appendChild(formatBadge);
            tr.appendChild(formatTd);

            const topicTd = document.createElement('td');
            const topicDiv = document.createElement('div');
            topicDiv.className = 'fw-bold text-dark mb-1';
            topicDiv.textContent = row.topic || '';
            topicTd.appendChild(topicDiv);

            if (row.primary_keyword) {
                const kwDiv = document.createElement('div');
                kwDiv.className = 'small text-muted';
                kwDiv.textContent = 'Keyword: ' + row.primary_keyword;
                topicTd.appendChild(kwDiv);
            }
            if (row.hashtags) {
                const tagDiv = document.createElement('div');
                tagDiv.className = 'small text-info mt-1';
                tagDiv.textContent = row.hashtags;
                topicTd.appendChild(tagDiv);
            }
            tr.appendChild(topicTd);

            const catTd = document.createElement('td');
            const catBadge = document.createElement('span');
            catBadge.className = 'badge bg-label-secondary';
            catBadge.textContent = row.category || 'Admissions';
            catTd.appendChild(catBadge);
            tr.appendChild(catTd);

            tr.appendChild(createCellText(row.competitor_benchmark || '', 'small'));

            // External Post Link column
            const extTd = document.createElement('td');
            extTd.className = 'text-nowrap';
            const extUrl = row.external_post_url || '';
            const searchUrl = row.external_search_url || '';
            if (extUrl && /^https?:\/\//i.test(extUrl)) {
                const extBtn = document.createElement('a');
                extBtn.href = extUrl;
                extBtn.target = '_blank';
                extBtn.rel = 'noopener noreferrer';
                extBtn.className = 'btn btn-xs btn-outline-info';
                extBtn.innerHTML = '<i class="bx bx-link-external me-1"></i> View Post';
                extTd.appendChild(extBtn);

                const urlText = document.createElement('div');
                urlText.className = 'small text-muted text-truncate mt-1';
                urlText.style.maxWidth = '155px';
                urlText.title = extUrl;
                urlText.textContent = extUrl;
                extTd.appendChild(urlText);
            } else if (searchUrl && /^https?:\/\//i.test(searchUrl)) {
                const searchBtn = document.createElement('a');
                searchBtn.href = searchUrl;
                searchBtn.target = '_blank';
                searchBtn.rel = 'noopener noreferrer';
                searchBtn.className = 'btn btn-xs btn-outline-secondary';
                searchBtn.innerHTML = '<i class="bx bx-search-alt me-1"></i> Find Post';
                extTd.appendChild(searchBtn);

                const subNote = document.createElement('div');
                subNote.className = 'small text-muted mt-1';
                subNote.textContent = 'No direct URL';
                extTd.appendChild(subNote);
            } else {
                const dash = document.createElement('span');
                dash.className = 'text-muted small';
                dash.textContent = '—';
                extTd.appendChild(dash);
            }
            tr.appendChild(extTd);

            // Competitor Post Date & Time column
            const dtTd = document.createElement('td');
            dtTd.className = 'small text-nowrap';
            const postDt = row.competitor_post_datetime || '';
            if (postDt) {
                const dtDiv = document.createElement('div');
                dtDiv.className = 'fw-semibold text-dark';
                dtDiv.textContent = postDt;
                dtTd.appendChild(dtDiv);
            } else {
                const dashDt = document.createElement('span');
                dashDt.className = 'text-muted';
                dashDt.textContent = '—';
                dtTd.appendChild(dashDt);
            }
            tr.appendChild(dtTd);

            tr.appendChild(createCellText(row.content_angle || '', 'small'));

            const metricTd = document.createElement('td');
            metricTd.className = 'text-nowrap';
            const metricBadge = document.createElement('span');
            metricBadge.className = 'badge bg-label-success d-inline-block mb-1';
            metricBadge.textContent = row.target_metric || 'Reach + Leads';
            metricTd.appendChild(metricBadge);
            const timeDiv = document.createElement('div');
            timeDiv.className = 'small text-muted';
            timeDiv.textContent = row.best_time || '';
            metricTd.appendChild(timeDiv);
            tr.appendChild(metricTd);

            tr.appendChild(createCellText(row.why_it_works || '', 'small text-muted'));

            const actionTd = document.createElement('td');
            actionTd.className = 'text-end text-nowrap';
            const params = new URLSearchParams({
                topic: row.topic || '',
                type: result.scheduler_type || 'Instagram',
                category: row.category || 'Admissions',
                primary_keyword: row.primary_keyword || '',
                hashtags: row.hashtags || '',
                competitor_url: extUrl || searchUrl || '',
                instruction: ((row.post_format || '') + ': ' + (row.content_angle || '')).trim(),
            });
            const link = document.createElement('a');
            link.href = addSchedulerBaseUrl + '?' + params.toString();
            link.className = 'btn btn-xs btn-outline-primary';
            link.innerHTML = '<i class="bx bx-calendar-plus me-1"></i> Schedule';
            actionTd.appendChild(link);
            tr.appendChild(actionTd);

            tbody.appendChild(tr);
        });

        resultCard.classList.remove('d-none');
    }

    form?.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (errorAlert) {
            errorAlert.textContent = '';
            errorAlert.classList.add('d-none');
        }

        const originalHtml = runBtn.innerHTML;
        runBtn.disabled = true;
        runBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Analyzing...';
        loadingBox?.classList.remove('d-none');

        try {
            const res = await fetch(analyzeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    platform: document.getElementById('platform').value,
                    ai_provider: document.getElementById('ai_provider').value,
                    post_count: document.getElementById('post_count')?.value || 10,
                    competitor_input: document.getElementById('competitor_input').value,
                    web_search: document.getElementById('enable_web_search')?.checked ? '1' : '0'
                })
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                throw new Error(data.message || 'Unable to complete competitor analysis.');
            }
            renderPostsTable(data.result);
            resultCard?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (err) {
            if (errorAlert) {
                errorAlert.textContent = err.message;
                errorAlert.classList.remove('d-none');
            }
        } finally {
            runBtn.disabled = false;
            runBtn.innerHTML = originalHtml;
            loadingBox?.classList.add('d-none');
        }
    });
});
</script>
@endsection
