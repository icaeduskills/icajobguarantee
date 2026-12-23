@extends('administrator.layouts.admin')

@section('content')
<div class="col-12">
    <!-- Flash Messages -->
    @if (session()->has('message') || session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('message') ?? session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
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

    @php
        $configuredAccounts = collect($accounts)->filter(fn($item) => !empty($item['is_configured']) || !empty($item['is_connected']));
    @endphp

    <!-- Page Header -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="mb-1 fw-bold text-dark">
                    <i class="bx bx-share-alt text-primary me-2"></i>Social Media Connections &amp; Scheduler Settings
                </h5>
                <p class="text-muted mb-0 small">
                    Connect and authorize your official social media accounts to auto-publish scheduled posts and sync detailed engagement analytics.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge bg-label-success py-2 px-3">
                    <i class="bx bx-plug me-1"></i> {{ $connectedCount }} / {{ count($accounts) }} Connected
                </span>
                <span class="badge bg-label-info py-2 px-3">
                    <i class="bx bx-check-square me-1"></i> {{ $configuredCount ?? $configuredAccounts->count() }} / {{ count($accounts) }} Configured
                </span>
                <a href="{{ route('admin-add-post-analysis') }}" class="btn btn-outline-info btn-sm">
                    <i class="bx bx-bar-chart-alt-2 me-1"></i> Post Analysis
                </a>
                <a href="{{ route('admin-post-schedulers') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bx bx-calendar-event me-1"></i> All Schedules
                </a>
            </div>
        </div>
    </div>

    <!-- Saved Social Media Accounts Summary -->
    @if ($configuredAccounts->isNotEmpty())
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bx bx-list-check text-success me-1"></i> Saved Social Media Accounts ({{ $configuredAccounts->count() }})
                </h6>
                <small class="text-muted">All configured &amp; connected social channels</small>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Platform</th>
                            <th>Account / Page Name</th>
                            <th>Account / Page ID</th>
                            <th>Client / App ID</th>
                            <th>Status</th>
                            <th>Last Saved / Connected</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($configuredAccounts as $cfgKey => $cfg)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="{{ $cfg['icon'] }} fs-4" style="color: {{ $cfg['color'] }};"></i>
                                        <span class="fw-semibold text-dark">{{ $cfg['name'] }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $cfg['account_name'] ?: '—' }}</div>
                                    @if (!empty($cfg['profile_url']))
                                        <a href="{{ $cfg['profile_url'] }}" target="_blank" rel="noopener noreferrer" class="small text-primary">
                                            <i class="bx bx-link-external"></i> {{ \Illuminate\Support\Str::limit($cfg['profile_url'], 38) }}
                                        </a>
                                    @endif
                                </td>
                                <td><code>{{ $cfg['account_id'] ?: '—' }}</code></td>
                                <td>
                                    @if (!empty($cfg['client_id']))
                                        <span class="small font-monospace">{{ \Illuminate\Support\Str::limit($cfg['client_id'], 22) }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                    @if (!empty($cfg['has_secret']))
                                        <span class="badge bg-label-secondary ms-1" style="font-size: 10px;">Secret Saved</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($cfg['is_connected'])
                                        <span class="badge bg-label-success">Connected</span>
                                    @elseif ($cfg['is_expired'])
                                        <span class="badge bg-label-warning">Token Expired</span>
                                    @else
                                        <span class="badge bg-label-info">Configured</span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    @php
                                        $savedTime = $cfg['connected_at'] ?: ($cfg['updated_at'] ?? null);
                                    @endphp
                                    {{ $savedTime ? \Carbon\Carbon::parse($savedTime)->format('M d, Y h:i A') : '—' }}
                                </td>
                                <td class="text-end">
                                    <button type="button"
                                        class="btn btn-xs btn-outline-primary configure-social-trigger"
                                        data-target-platform="{{ $cfgKey }}">
                                        <i class="bx bx-edit-alt"></i> Edit
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Social Media Platform Cards -->
    <div class="row g-4 mb-4">
        @foreach ($accounts as $key => $acc)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar avatar-md rounded d-flex align-items-center justify-content-center"
                                        style="background-color: {{ $acc['color'] }}1a; color: {{ $acc['color'] }};">
                                        <i class="{{ $acc['icon'] }} fs-2"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $acc['name'] }}</h6>
                                        <small class="text-muted">{{ $acc['account_name'] ?: ($acc['is_configured'] ? 'Credentials configured' : 'Not configured') }}</small>
                                    </div>
                                </div>
                                @if ($acc['is_connected'])
                                    <span class="badge bg-label-success">
                                        <i class="bx bx-check-circle me-1"></i> Connected
                                    </span>
                                @elseif ($acc['is_expired'])
                                    <span class="badge bg-label-warning">
                                        <i class="bx bx-time me-1"></i> Token Expired
                                    </span>
                                @elseif ($acc['is_configured'])
                                    <span class="badge bg-label-info">Configured</span>
                                @else
                                    <span class="badge bg-label-secondary">Not Connected</span>
                                @endif
                            </div>

                            <p class="text-muted small mb-3">{{ $acc['description'] }}</p>

                            <div class="bg-light rounded p-2 mb-3 small">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">{{ $acc['account_id_label'] }}:</span>
                                    <span class="fw-semibold text-dark text-truncate ms-2" style="max-width: 170px;" title="{{ $acc['account_id'] }}">
                                        {{ $acc['account_id'] ?: '—' }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Client / App ID:</span>
                                    <span class="fw-semibold text-dark text-truncate ms-2" style="max-width: 170px;" title="{{ $acc['client_id'] }}">
                                        {{ $acc['client_id'] ? \Illuminate\Support\Str::limit($acc['client_id'], 20) : '—' }}
                                        @if ($acc['has_secret'])
                                            <span class="badge bg-label-secondary py-0 px-1" style="font-size: 9px;">Secret</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Profile URL:</span>
                                    <span class="text-truncate ms-2" style="max-width: 170px;">
                                        @if (!empty($acc['profile_url']))
                                            <a href="{{ $acc['profile_url'] }}" target="_blank" rel="noopener noreferrer" class="text-primary">
                                                {{ \Illuminate\Support\Str::limit($acc['profile_url'], 26) }}
                                            </a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">{{ $acc['connected_at'] ? 'Connected At:' : 'Last Saved:' }}</span>
                                    <span class="text-dark">
                                        @php
                                            $cardTimestamp = $acc['connected_at'] ?: ($acc['updated_at'] ?? null);
                                        @endphp
                                        {{ $cardTimestamp ? \Carbon\Carbon::parse($cardTimestamp)->format('M d, Y h:i A') : '—' }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Features:</span>
                                    <span>
                                        <span class="badge {{ $acc['auto_publish'] ? 'bg-label-primary' : 'bg-label-secondary' }} py-0 px-1" style="font-size: 10px;">
                                            Auto-Post {{ $acc['auto_publish'] ? 'ON' : 'OFF' }}
                                        </span>
                                        <span class="badge {{ $acc['sync_analytics'] ? 'bg-label-info' : 'bg-label-secondary' }} py-0 px-1" style="font-size: 10px;">
                                            Analytics {{ $acc['sync_analytics'] ? 'ON' : 'OFF' }}
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary flex-grow-1 configure-social-btn"
                                data-platform="{{ $key }}"
                                data-name="{{ $acc['name'] }}"
                                data-client-label="{{ $acc['client_label'] }}"
                                data-secret-label="{{ $acc['secret_label'] }}"
                                data-account-id-label="{{ $acc['account_id_label'] }}"
                                data-id-placeholder="{{ $acc['id_placeholder'] }}"
                                data-client-id="{{ $acc['client_id'] }}"
                                data-has-secret="{{ $acc['has_secret'] ? '1' : '0' }}"
                                data-has-token="{{ $acc['has_token'] ? '1' : '0' }}"
                                data-account-id="{{ $acc['account_id'] }}"
                                data-account-name="{{ $acc['account_name'] }}"
                                data-profile-url="{{ $acc['profile_url'] }}"
                                data-auto-publish="{{ $acc['auto_publish'] ? '1' : '0' }}"
                                data-sync-analytics="{{ $acc['sync_analytics'] ? '1' : '0' }}"
                                data-callback-url="{{ $acc['callback_url'] }}">
                                <i class="bx bx-slider-alt me-1"></i> Configure
                            </button>

                            @if ($acc['is_connected'])
                                <form method="POST" action="{{ route('admin-post-scheduler-test', $key) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-info" title="Verify Connection">
                                        <i class="bx bx-refresh"></i> Test
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin-post-scheduler-disconnect', $key) }}" class="d-inline"
                                    onsubmit="return confirm('Disconnect {{ $acc['name'] }}?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Disconnect Account">
                                        <i class="bx bx-unlink"></i>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin-post-scheduler-connect', $key) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bx bx-link me-1"></i> Connect
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Global Scheduler & Analytics Automation Settings -->
    <div class="card shadow-sm border-0">
        <div class="card-header border-bottom py-3">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="bx bx-cog text-primary me-2"></i>Global Publishing &amp; Analytics Preferences
            </h5>
        </div>
        <form method="POST" action="{{ route('admin-post-scheduler-settings-save') }}">
            @csrf
            <input type="hidden" name="scope" value="global">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="default_timezone">Default Publishing Timezone</label>
                        @php $selectedTz = old('default_timezone', $globalSettings['default_timezone'] ?? 'Asia/Kolkata'); @endphp
                        <select name="default_timezone" id="default_timezone" class="form-select">
                            @foreach (['Asia/Kolkata', 'UTC', 'America/New_York', 'Europe/London', 'Asia/Dubai', 'Asia/Singapore'] as $tz)
                                <option value="{{ $tz }}" {{ $selectedTz === $tz ? 'selected' : '' }}>
                                    {{ $tz }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="analytics_sync_frequency">Analytics Sync Frequency</label>
                        @php $selectedFreq = old('analytics_sync_frequency', $globalSettings['analytics_sync_frequency'] ?? 'daily'); @endphp
                        <select name="analytics_sync_frequency" id="analytics_sync_frequency" class="form-select">
                            @foreach (['hourly' => 'Hourly', 'daily' => 'Daily', 'weekly' => 'Weekly', 'manual' => 'Manual Only'] as $freqVal => $freqLabel)
                                <option value="{{ $freqVal }}" {{ $selectedFreq === $freqVal ? 'selected' : '' }}>
                                    {{ $freqLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            @php
                                $autoPubChecked = old('scope') === 'global'
                                    ? (bool) old('auto_publish_enabled')
                                    : !empty($globalSettings['auto_publish_enabled']);
                            @endphp
                            <input class="form-check-input" type="checkbox" id="auto_publish_enabled" name="auto_publish_enabled" value="1"
                                {{ $autoPubChecked ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="auto_publish_enabled">
                                Enable Auto-Publish on Scheduled Time
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="default_utm_source">Default UTM Source</label>
                        <input type="text" name="default_utm_source" id="default_utm_source" class="form-control"
                            value="{{ old('default_utm_source', $globalSettings['default_utm_source'] ?? 'social') }}" placeholder="e.g. social">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="default_utm_medium">Default UTM Medium</label>
                        <input type="text" name="default_utm_medium" id="default_utm_medium" class="form-control"
                            value="{{ old('default_utm_medium', $globalSettings['default_utm_medium'] ?? 'organic') }}" placeholder="e.g. organic">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="webhook_url">Automation / Make / Zapier Webhook URL (Optional)</label>
                        <input type="url" name="webhook_url" id="webhook_url" class="form-control"
                            value="{{ old('webhook_url', $globalSettings['webhook_url'] ?? '') }}" placeholder="https://hook.example.com/post-scheduler">
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light py-3 text-end">
                <button type="submit" class="btn btn-primary fw-semibold">
                    <i class="bx bx-save me-1"></i> Save Preferences
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Shared Configure Social Platform Modal -->
<div class="modal fade" id="socialConfigModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin-post-scheduler-settings-save') }}">
                @csrf
                <input type="hidden" name="scope" value="platform">
                <input type="hidden" name="platform" id="modal_platform">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bx bx-cog text-primary me-1"></i> Configure <span id="modal_platform_name"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-info py-2 px-3 small mb-3">
                        <strong>OAuth Redirect / Callback URI:</strong>
                        <div class="input-group input-group-sm mt-1">
                            <input type="text" id="modal_callback_url" class="form-control font-monospace bg-white" readonly>
                            <button type="button" class="btn btn-outline-primary" onclick="copyCallbackUrl()">
                                <i class="bx bx-copy"></i> Copy
                            </button>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium" id="modal_client_label" for="modal_client_id">Client ID</label>
                            <input type="text" name="client_id" id="modal_client_id" class="form-control" placeholder="Enter App / Client ID">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium" id="modal_secret_label" for="modal_client_secret">Client Secret</label>
                            <div class="input-group">
                                <input type="password" name="client_secret" id="modal_client_secret" class="form-control"
                                    placeholder="Enter Client / App Secret">
                                <button type="button" class="btn btn-outline-secondary" id="toggle_modal_secret" title="Show / Hide Secret">
                                    <i class="bx bx-show"></i>
                                </button>
                            </div>
                            <small class="text-muted" id="modal_secret_hint"></small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium" id="modal_account_id_label" for="modal_account_id">Account / Page ID</label>
                            <input type="text" name="account_id" id="modal_account_id" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium" for="modal_account_name">Display Account / Page Name</label>
                            <input type="text" name="account_name" id="modal_account_name" class="form-control" placeholder="e.g. ICA Edu Skills Official">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium" for="modal_profile_url">Profile / Page URL</label>
                            <input type="url" name="profile_url" id="modal_profile_url" class="form-control" placeholder="https://...">
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label fw-medium mb-1" for="modal_scopes">OAuth Permission Scopes</label>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="reset_modal_scopes">Reset to default</button>
                            </div>
                            <input type="text" name="scopes" id="modal_scopes" class="form-control font-monospace" placeholder="Space or comma separated scopes">
                            <small class="text-muted">Only include scopes enabled on your developer app.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium" for="modal_access_token">Direct Access Token (Optional)</label>
                            <textarea name="access_token" id="modal_access_token" class="form-control font-monospace" rows="2"
                                placeholder="Optional: Paste a long-lived Page/API token directly, or leave blank and use OAuth Connect"></textarea>
                            <small class="text-muted" id="modal_token_hint"></small>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="auto_publish" value="1" id="modal_auto_publish">
                                <label class="form-check-label" for="modal_auto_publish">Enable Auto-Publishing</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="sync_analytics" value="1" id="modal_sync_analytics">
                                <label class="form-check-label" for="modal_sync_analytics">Sync Post Analytics</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="submit" name="connect_after_save" value="1" id="modal_oauth_connect_btn" class="btn btn-outline-success">
                        <i class="bx bx-link me-1"></i> Save &amp; Connect via OAuth
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function copyCallbackUrl() {
        const el = document.getElementById('modal_callback_url');
        if (!el) return;
        el.select();
        el.setSelectionRange(0, 99999);
        navigator.clipboard?.writeText(el.value);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const socialAccounts = @json($accounts);
        const modalEl = document.getElementById('socialConfigModal');
        const configModal = modalEl ? new bootstrap.Modal(modalEl) : null;
        const secretInput = document.getElementById('modal_client_secret');
        const toggleSecretBtn = document.getElementById('toggle_modal_secret');
        const resetScopesBtn = document.getElementById('reset_modal_scopes');

        if (resetScopesBtn) {
            resetScopesBtn.addEventListener('click', function () {
                const platform = document.getElementById('modal_platform').value;
                const acc = socialAccounts[platform];
                if (acc) {
                    document.getElementById('modal_scopes').value = acc.default_scopes || '';
                }
            });
        }

        if (toggleSecretBtn && secretInput) {
            toggleSecretBtn.addEventListener('click', function () {
                const isPassword = secretInput.type === 'password';
                secretInput.type = isPassword ? 'text' : 'password';
                const icon = this.querySelector('i');
                if (icon) {
                    icon.className = isPassword ? 'bx bx-hide' : 'bx bx-show';
                }
            });
        }

        function openSocialModal(platform, oldOverrides = null) {
            const acc = socialAccounts[platform];
            if (!acc) return;

            document.getElementById('modal_platform').value = platform;
            document.getElementById('modal_platform_name').textContent = acc.name || platform;
            document.getElementById('modal_client_label').textContent = acc.client_label || 'Client ID';
            document.getElementById('modal_secret_label').textContent = acc.secret_label || 'Client Secret';
            document.getElementById('modal_account_id_label').textContent = acc.account_id_label || 'Account / Page ID';
            document.getElementById('modal_account_id').placeholder = acc.id_placeholder || '';

            document.getElementById('modal_client_id').value = oldOverrides ? (oldOverrides.client_id ?? '') : (acc.client_id || '');
            document.getElementById('modal_client_secret').value = oldOverrides && oldOverrides.client_secret !== null
                ? oldOverrides.client_secret
                : (acc.client_secret || '');
            document.getElementById('modal_account_id').value = oldOverrides ? (oldOverrides.account_id ?? '') : (acc.account_id || '');
            document.getElementById('modal_account_name').value = oldOverrides ? (oldOverrides.account_name ?? '') : (acc.account_name || '');
            document.getElementById('modal_profile_url').value = oldOverrides ? (oldOverrides.profile_url ?? '') : (acc.profile_url || '');
            document.getElementById('modal_scopes').value = oldOverrides && oldOverrides.scopes !== null
                ? oldOverrides.scopes
                : (acc.scopes || acc.default_scopes || '');
            document.getElementById('modal_access_token').value = oldOverrides && oldOverrides.access_token !== null
                ? oldOverrides.access_token
                : (acc.access_token || '');

            document.getElementById('modal_auto_publish').checked = oldOverrides
                ? Boolean(oldOverrides.auto_publish)
                : Boolean(acc.auto_publish);
            document.getElementById('modal_sync_analytics').checked = oldOverrides
                ? Boolean(oldOverrides.sync_analytics)
                : Boolean(acc.sync_analytics);
            document.getElementById('modal_callback_url').value = acc.callback_url || '';

            if (secretInput) {
                secretInput.type = 'password';
                const icon = toggleSecretBtn?.querySelector('i');
                if (icon) icon.className = 'bx bx-show';
            }

            document.getElementById('modal_secret_hint').textContent = acc.has_secret
                ? 'Saved secret auto-populated (click the eye icon to inspect).'
                : '';
            document.getElementById('modal_token_hint').textContent = acc.has_token
                ? 'Saved access token auto-populated.'
                : '';

            if (configModal) {
                configModal.show();
            }
        }

        document.querySelectorAll('.configure-social-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                openSocialModal(this.getAttribute('data-platform'));
            });
        });

        document.querySelectorAll('.configure-social-trigger').forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                openSocialModal(this.getAttribute('data-target-platform'));
            });
        });

        @if ($errors->any() && old('scope') === 'platform' && old('platform'))
            openSocialModal(@json(strtolower((string) old('platform'))), {
                client_id: @json(old('client_id')),
                client_secret: @json(old('client_secret')),
                account_id: @json(old('account_id')),
                account_name: @json(old('account_name')),
                profile_url: @json(old('profile_url')),
                scopes: @json(old('scopes')),
                access_token: @json(old('access_token')),
                auto_publish: @json((bool) old('auto_publish')),
                sync_analytics: @json((bool) old('sync_analytics')),
            });
        @endif
    });
</script>
@endsection
