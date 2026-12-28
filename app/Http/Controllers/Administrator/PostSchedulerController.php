<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostScheduler;
use App\Services\AiWebSearchService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PostSchedulerController extends Controller
{
    /**
     * Supported social media platforms and their OAuth/API configuration metadata.
     */
    private const SOCIAL_PLATFORMS = [
        'facebook' => [
            'name'             => 'Facebook Page',
            'short'            => 'Facebook',
            'icon'             => 'bx bxl-facebook-circle',
            'color'            => '#1877F2',
            'bg_label'         => 'bg-label-primary',
            'description'      => 'Publish posts, carousels, and fetch Page & post insights via Meta Graph API.',
            'auth_url'         => 'https://www.facebook.com/v19.0/dialog/oauth',
            'token_url'        => 'https://graph.facebook.com/v19.0/oauth/access_token',
            'profile_url'      => 'https://graph.facebook.com/v19.0/me?fields=id,name',
            'scopes'           => 'pages_manage_posts,pages_read_engagement,pages_show_list,read_insights',
            'account_id_label' => 'Facebook Page ID',
            'id_placeholder'   => 'e.g. 102938475612345',
            'client_label'     => 'Meta App ID',
            'secret_label'     => 'Meta App Secret',
        ],
        'instagram' => [
            'name'             => 'Instagram Business',
            'short'            => 'Instagram',
            'icon'             => 'bx bxl-instagram-alt',
            'color'            => '#E4405F',
            'bg_label'         => 'bg-label-danger',
            'description'      => 'Schedule feed posts, reels, and sync reach, saves, and engagement metrics.',
            'auth_url'         => 'https://www.facebook.com/v19.0/dialog/oauth',
            'token_url'        => 'https://graph.facebook.com/v19.0/oauth/access_token',
            'profile_url'      => 'https://graph.facebook.com/v19.0/me?fields=id,name',
            'scopes'           => 'instagram_basic,instagram_content_publish,instagram_manage_insights,pages_show_list',
            'account_id_label' => 'IG Business Account ID',
            'id_placeholder'   => 'e.g. 17841400000000000',
            'client_label'     => 'Meta App ID',
            'secret_label'     => 'Meta App Secret',
        ],
        'linkedin' => [
            'name'             => 'LinkedIn Page / Profile',
            'short'            => 'LinkedIn',
            'icon'             => 'bx bxl-linkedin-square',
            'color'            => '#0A66C2',
            'bg_label'         => 'bg-label-info',
            'description'      => 'Share career updates & company articles and track clicks and impressions.',
            'auth_url'         => 'https://www.linkedin.com/oauth/v2/authorization',
            'token_url'        => 'https://www.linkedin.com/oauth/v2/accessToken',
            'profile_url'      => 'https://api.linkedin.com/v2/userinfo',
            'scopes'           => 'openid profile email w_member_social',
            'account_id_label' => 'Organization / Person URN',
            'id_placeholder'   => 'e.g. urn:li:organization:123456',
            'client_label'     => 'LinkedIn Client ID',
            'secret_label'     => 'LinkedIn Client Secret',
        ],
        'twitter' => [
            'name'             => 'X (Twitter)',
            'short'            => 'Twitter',
            'icon'             => 'bx bxl-twitter',
            'color'            => '#1DA1F2',
            'bg_label'         => 'bg-label-dark',
            'description'      => 'Post threads & media updates via X API v2 OAuth 2.0 and monitor impressions.',
            'auth_url'         => 'https://twitter.com/i/oauth2/authorize',
            'token_url'        => 'https://api.twitter.com/2/oauth2/token',
            'profile_url'      => 'https://api.twitter.com/2/users/me',
            'scopes'           => 'tweet.read tweet.write users.read offline.access',
            'account_id_label' => 'X User ID / Handle',
            'id_placeholder'   => 'e.g. @ICAJobGuarantee',
            'client_label'     => 'X Client ID',
            'secret_label'     => 'X Client Secret',
        ],
        'youtube' => [
            'name'             => 'YouTube Channel',
            'short'            => 'YouTube',
            'icon'             => 'bx bxl-youtube',
            'color'            => '#FF0000',
            'bg_label'         => 'bg-label-danger',
            'description'      => 'Publish Shorts/video announcements and monitor video views & watch engagement.',
            'auth_url'         => 'https://accounts.google.com/o/oauth2/v2/auth',
            'token_url'        => 'https://oauth2.googleapis.com/token',
            'profile_url'      => 'https://www.googleapis.com/youtube/v3/channels?part=snippet&mine=true',
            'scopes'           => 'https://www.googleapis.com/auth/youtube.readonly https://www.googleapis.com/auth/youtube.upload https://www.googleapis.com/auth/yt-analytics.readonly',
            'account_id_label' => 'YouTube Channel ID',
            'id_placeholder'   => 'e.g. UCxxxxxxxxxxxxxxxx',
            'client_label'     => 'Google Client ID',
            'secret_label'     => 'Google Client Secret',
        ],
        'pinterest' => [
            'name'             => 'Pinterest Business',
            'short'            => 'Pinterest',
            'icon'             => 'bx bxl-pinterest',
            'color'            => '#E60023',
            'bg_label'         => 'bg-label-danger',
            'description'      => 'Pin visual infographics to boards and analyze outbound clicks & saves.',
            'auth_url'         => 'https://www.pinterest.com/oauth/',
            'token_url'        => 'https://api.pinterest.com/v5/oauth/token',
            'profile_url'      => 'https://api.pinterest.com/v5/user_account',
            'scopes'           => 'boards:read,pins:read,pins:write,user_accounts:read',
            'account_id_label' => 'Default Board ID',
            'id_placeholder'   => 'e.g. 123456789012345678',
            'client_label'     => 'Pinterest App ID',
            'secret_label'     => 'Pinterest App Secret',
        ],
        'gmb' => [
            'name'             => 'Google Business Profile',
            'short'            => 'Google Business',
            'icon'             => 'bx bxl-google',
            'color'            => '#4285F4',
            'bg_label'         => 'bg-label-primary',
            'description'      => 'Sync and publish local posts across all ICA training center Google profiles.',
            'auth_url'         => '',
            'token_url'        => '',
            'profile_url'      => '',
            'scopes'           => 'https://www.googleapis.com/auth/business.manage',
            'account_id_label' => 'Default Account ID',
            'id_placeholder'   => 'e.g. 110709603325754724713',
            'client_label'     => 'Google Review Client ID',
            'secret_label'     => 'Google Review Client Secret',
        ],
    ];
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $status = $request->query('status');
            $query = PostScheduler::latest();

            if ($status && in_array(strtolower($status), ['pending', 'scheduled', 'published', 'failed'])) {
                $query->where('status', strtolower($status));
            }

            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            if ($request->filled('category')) {
                $query->where('category', $request->category);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('topic', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%")
                      ->orWhere('primary_keyword', 'like', "%{$search}%")
                      ->orWhere('type', 'like', "%{$search}%");
                });
            }

            $postSchedulers = $query->get();

            $stats = [
                'total'     => PostScheduler::count(),
                'pending'   => PostScheduler::where('status', 'pending')->count(),
                'scheduled' => PostScheduler::where('status', 'scheduled')->count(),
                'published' => PostScheduler::where('status', 'published')->count(),
                'failed'    => PostScheduler::where('status', 'failed')->count(),
                'trashed'   => PostScheduler::onlyTrashed()->count(),
            ];

            return view('administrator.post-schedulers.index', compact('postSchedulers', 'stats', 'status'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function add()
    {
        $platformOptions = $this->getSchedulerTypeOptions();
        return view('administrator.post-schedulers.add', compact('platformOptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(Request $request)
    {
        $request->validate([
            'topic'             => 'required|string|max:255',
            'type'              => 'nullable|string|max:100',
            'category'          => 'nullable|string|max:100',
            'url'               => 'nullable|string|max:255',
            'image_type'        => 'nullable|in:single,carasol',
            'image_count'       => 'nullable|string|max:50',
            'primary_keyword'   => 'nullable|string|max:255',
            'secondary_keyword' => 'nullable|string|max:255',
            'final_prompt'      => 'nullable|string',
            'instruction'       => 'nullable|string',
            'audience'          => 'nullable|string',
            'hashtags'          => 'nullable|string',
            'pain_points'       => 'nullable|string',
            'competitor_url'    => 'nullable|string|max:255',
            'schedule_date'     => 'nullable|date',
            'status'            => 'nullable|in:pending,scheduled,published,failed',
        ]);

        try {
            $data = $request->except(['_token']);
            $data['status'] = $request->input('status', 'pending');
            $data['image_type'] = $request->input('image_type', 'single');

            $decodedSettings = $this->parseRequestSettingsPayload($request);
            if ($decodedSettings !== null) {
                $data['settings'] = $decodedSettings;
            } elseif (array_key_exists('settings', $data) && trim((string) $data['settings']) === '') {
                $data['settings'] = null;
            }

            $created = PostScheduler::create($data);

            if (!$created) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Failed to create Post Scheduler record!']);
            }

            return redirect()->route('admin-post-schedulers')->with('message', 'Post Scheduler created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display or edit the specified resource.
     */
    public function show($uuid)
    {
        try {
            $postScheduler = PostScheduler::where('uuid', $uuid)->firstOrFail();
            $platformOptions = $this->getSchedulerTypeOptions();
            return view('administrator.post-schedulers.show', compact('postScheduler', 'platformOptions'));
        } catch (\Exception $e) {
            return redirect()->route('admin-post-schedulers')->withErrors(['error' => 'Post Scheduler not found!']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'uuid'              => 'required|exists:post_schedulers,uuid',
            'topic'             => 'required|string|max:255',
            'type'              => 'nullable|string|max:100',
            'category'          => 'nullable|string|max:100',
            'url'               => 'nullable|string|max:255',
            'image_type'        => 'nullable|in:single,carasol',
            'image_count'       => 'nullable|string|max:50',
            'primary_keyword'   => 'nullable|string|max:255',
            'secondary_keyword' => 'nullable|string|max:255',
            'final_prompt'      => 'nullable|string',
            'instruction'       => 'nullable|string',
            'audience'          => 'nullable|string',
            'hashtags'          => 'nullable|string',
            'pain_points'       => 'nullable|string',
            'competitor_url'    => 'nullable|string|max:255',
            'schedule_date'     => 'nullable|date',
            'status'            => 'nullable|in:pending,scheduled,published,failed',
        ]);

        try {
            $postScheduler = PostScheduler::where('uuid', $request->input('uuid'))->firstOrFail();
            $data = $request->except(['_token', '_method']);

            $decodedSettings = $this->parseRequestSettingsPayload($request);
            if ($decodedSettings !== null) {
                $data['settings'] = $decodedSettings;
            } elseif (array_key_exists('settings', $data) && trim((string) $data['settings']) === '') {
                $data['settings'] = null;
            }

            if (!$postScheduler->update($data)) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Failed to update record!']);
            }

            return redirect()->route('admin-post-schedulers')->with('message', 'Post Scheduler updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:post_schedulers,uuid',
        ]);

        try {
            $postScheduler = PostScheduler::where('uuid', $request->input('uuid'))->firstOrFail();
            if (!$postScheduler->delete()) {
                return redirect()->back()->withErrors(['error' => 'Failed to delete record!']);
            }
            return redirect()->back()->with('message', 'Post Scheduler moved to trash successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display a listing of trashed resources.
     */
    public function trash()
    {
        try {
            $postSchedulers = PostScheduler::onlyTrashed()->latest()->get();
            return view('administrator.post-schedulers.trash', compact('postSchedulers'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Restore the specified resource from trash.
     */
    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required',
        ]);

        try {
            $postScheduler = PostScheduler::onlyTrashed()->where('uuid', $request->input('uuid'))->firstOrFail();
            $postScheduler->restore();
            return redirect()->back()->with('message', 'Post Scheduler restored successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Permanently delete the specified resource.
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'uuid' => 'required',
        ]);

        try {
            $postScheduler = PostScheduler::onlyTrashed()->where('uuid', $request->input('uuid'))->firstOrFail();
            $postScheduler->forceDelete();
            return redirect()->back()->with('message', 'Post Scheduler permanently deleted!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display social media account connection settings and scheduler preferences.
     */
    public function settings()
    {
        try {
            $accounts = [];
            $connectedCount = 0;
            $configuredCount = 0;

            foreach (self::SOCIAL_PLATFORMS as $key => $meta) {
                $config = $this->getSocialAccountConfig($key);
                if (!empty($config['is_connected'])) {
                    $connectedCount++;
                }
                if (!empty($config['is_configured'])) {
                    $configuredCount++;
                }
                $accounts[$key] = array_merge($meta, $config, [
                    'key'          => $key,
                    'callback_url' => $key === 'gmb'
                        ? route('admin-google-callback')
                        : route('admin-post-scheduler-callback', $key),
                ]);
            }

            $globalSettings = $this->getJsonSetting('post_scheduler_global_settings', [
                'default_timezone'         => config('app.timezone', 'Asia/Kolkata'),
                'auto_publish_enabled'     => true,
                'analytics_sync_frequency' => 'daily',
                'default_utm_source'       => 'social',
                'default_utm_medium'       => 'organic',
                'webhook_url'              => '',
            ]);

            return view('administrator.post-schedulers.settings', compact(
                'accounts',
                'connectedCount',
                'configuredCount',
                'globalSettings'
            ));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Save social media platform credentials, manual tokens, or global scheduler settings.
     */
    public function saveSettings(Request $request)
    {
        $scope = $request->input('scope', 'platform');

        if ($scope === 'global') {
            $rawWebhookUrl = trim((string) $request->input('webhook_url', ''));
            if ($rawWebhookUrl !== '' && !preg_match('#^https?://#i', $rawWebhookUrl)) {
                $request->merge(['webhook_url' => 'https://' . ltrim($rawWebhookUrl, '/')]);
            }

            $validated = $request->validate([
                'default_timezone'         => 'required|string|max:100',
                'analytics_sync_frequency' => 'required|in:hourly,daily,weekly,manual',
                'default_utm_source'       => 'nullable|string|max:100',
                'default_utm_medium'       => 'nullable|string|max:100',
                'webhook_url'              => 'nullable|url|max:500',
            ]);

            try {
                $payload = [
                    'default_timezone'         => $validated['default_timezone'],
                    'auto_publish_enabled'     => $request->boolean('auto_publish_enabled'),
                    'analytics_sync_frequency' => $validated['analytics_sync_frequency'],
                    'default_utm_source'       => trim((string) ($validated['default_utm_source'] ?? 'social')),
                    'default_utm_medium'       => trim((string) ($validated['default_utm_medium'] ?? 'organic')),
                    'webhook_url'              => trim((string) ($validated['webhook_url'] ?? '')),
                    'updated_at'               => now()->toDateTimeString(),
                ];

                $this->saveJsonSetting('post_scheduler_global_settings', $payload);

                return redirect()->route('admin-post-scheduler-settings')
                    ->with('message', 'Global scheduler & analytics settings saved successfully!');
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
            }
        }

        $platform = strtolower((string) $request->input('platform'));
        if (!array_key_exists($platform, self::SOCIAL_PLATFORMS)) {
            return redirect()->back()->withErrors(['error' => 'Unsupported social media platform selected.']);
        }

        $rawProfileUrl = trim((string) $request->input('profile_url', ''));
        if ($rawProfileUrl !== '' && !preg_match('#^https?://#i', $rawProfileUrl)) {
            $request->merge(['profile_url' => 'https://' . ltrim($rawProfileUrl, '/')]);
        }

        $request->validate([
            'client_id'     => 'nullable|string|max:255',
            'client_secret' => 'nullable|string|max:500',
            'account_id'    => 'nullable|string|max:255',
            'account_name'  => 'nullable|string|max:255',
            'profile_url'   => 'nullable|url|max:500',
            'access_token'  => 'nullable|string|max:2000',
            'scopes'        => 'nullable|string|max:1000',
        ]);

        try {
            $existing = $this->getJsonSetting("social_account_{$platform}", []);

            $clientId = trim((string) $request->input('client_id', ''));
            $clientSecret = trim((string) $request->input('client_secret', ''));
            $accessToken = trim((string) $request->input('access_token', ''));
            $scopes = trim((string) $request->input('scopes', ''));

            if ($platform === 'gmb') {
                if ($clientId !== '') {
                    $this->saveRawSetting('google_review_client_id', $clientId);
                }
                if ($clientSecret !== '') {
                    $this->saveRawSetting('google_review_client_secret', $clientSecret);
                }
            }

            $defaultScopes = self::SOCIAL_PLATFORMS[$platform]['scopes'] ?? '';
            $resolvedScopes = $request->exists('scopes')
                ? ($scopes === $defaultScopes ? '' : $scopes)
                : ($existing['scopes'] ?? '');

            $updated = [
                'client_id'      => $clientId !== '' ? $clientId : ($existing['client_id'] ?? ''),
                'client_secret'  => $clientSecret !== '' ? $clientSecret : ($existing['client_secret'] ?? ''),
                'account_id'     => trim((string) $request->input('account_id', $existing['account_id'] ?? '')),
                'account_name'   => trim((string) $request->input('account_name', $existing['account_name'] ?? '')),
                'profile_url'    => trim((string) $request->input('profile_url', $existing['profile_url'] ?? '')),
                'scopes'         => $resolvedScopes,
                'access_token'   => $accessToken !== '' ? $accessToken : ($existing['access_token'] ?? ''),
                'refresh_token'  => $existing['refresh_token'] ?? '',
                'auto_publish'   => $request->boolean('auto_publish'),
                'sync_analytics' => $request->boolean('sync_analytics'),
                'connected_at'   => $accessToken !== ''
                    ? now()->toDateTimeString()
                    : ($existing['connected_at'] ?? null),
                'expires_at'     => $existing['expires_at'] ?? null,
                'updated_at'     => now()->toDateTimeString(),
            ];

            $this->saveJsonSetting("social_account_{$platform}", $updated);

            if ($request->boolean('connect_after_save')) {
                return $this->connectSocial($platform);
            }

            $platformName = self::SOCIAL_PLATFORMS[$platform]['name'];
            return redirect()->route('admin-post-scheduler-settings')
                ->with('message', "{$platformName} connection settings updated successfully!");
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Initiate OAuth 2.0 connection flow for a social media platform.
     */
    public function connectSocial(string $platform)
    {
        $platform = strtolower($platform);
        if (!array_key_exists($platform, self::SOCIAL_PLATFORMS)) {
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => 'Unsupported social media platform.']);
        }

        if ($platform === 'gmb') {
            $gmbClientId = get_theme_setting('google_review_client_id');
            if (empty($gmbClientId) || $gmbClientId === 'null') {
                return redirect()->route('admin-post-scheduler-settings')
                    ->withErrors(['error' => 'Please save Google Review Client ID and Secret before connecting Google Business Profile.']);
            }
            return redirect()->route('admin-google-auth');
        }

        $meta = self::SOCIAL_PLATFORMS[$platform];
        $config = $this->getSocialAccountConfig($platform);

        if (empty($config['client_id'])) {
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => "Please configure {$meta['client_label']} for {$meta['name']} before connecting."]);
        }

        $state = Str::random(40);
        session(["social_oauth_state_{$platform}" => $state]);

        $params = [
            'client_id'     => $config['client_id'],
            'redirect_uri'  => route('admin-post-scheduler-callback', $platform),
            'response_type' => 'code',
            'scope'         => !empty($config['scopes']) ? $config['scopes'] : $meta['scopes'],
            'state'         => $state,
        ];

        if ($platform === 'youtube') {
            $params['access_type'] = 'offline';
            $params['prompt'] = 'consent';
        } elseif ($platform === 'twitter') {
            $verifier = Str::random(64);
            session(["social_oauth_verifier_{$platform}" => $verifier]);
            $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
            $params['code_challenge'] = $challenge;
            $params['code_challenge_method'] = 'S256';
        }

        return redirect()->away($meta['auth_url'] . '?' . http_build_query($params));
    }

    /**
     * Handle OAuth 2.0 callback for a connected social media platform.
     */
    public function socialCallback(Request $request, string $platform)
    {
        $platform = strtolower($platform);
        if (!array_key_exists($platform, self::SOCIAL_PLATFORMS) || $platform === 'gmb') {
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => 'Unsupported social media OAuth callback.']);
        }

        $meta = self::SOCIAL_PLATFORMS[$platform];

        if ($request->filled('error')) {
            $desc = $request->input('error_description', $request->input('error'));
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => "{$meta['name']} authorization failed: {$desc}"]);
        }

        $expectedState = (string) session()->pull("social_oauth_state_{$platform}", '');
        $actualState = (string) $request->input('state', '');
        if ($expectedState === '' || !hash_equals($expectedState, $actualState)) {
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => 'Invalid OAuth state parameter. Please try connecting again.']);
        }

        $code = $request->input('code');
        if (empty($code)) {
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => 'Authorization code missing from OAuth callback.']);
        }

        try {
            $existing = $this->getJsonSetting("social_account_{$platform}", []);
            $redirectUri = route('admin-post-scheduler-callback', $platform);

            $tokenPayload = [
                'grant_type'    => 'authorization_code',
                'code'          => $code,
                'redirect_uri'  => $redirectUri,
                'client_id'     => $existing['client_id'] ?? '',
                'client_secret' => $existing['client_secret'] ?? '',
            ];

            if ($platform === 'twitter') {
                $tokenPayload['code_verifier'] = (string) session()->pull("social_oauth_verifier_{$platform}", '');
            }

            $http = Http::withoutVerifying()->timeout(20)->asForm();
            if (in_array($platform, ['twitter', 'pinterest'], true) && !empty($existing['client_secret'])) {
                $http = $http->withBasicAuth($existing['client_id'], $existing['client_secret']);
            }

            $response = $http->post($meta['token_url'], $tokenPayload);
            $tokenData = $response->json() ?? [];

            if (!$response->successful() || empty($tokenData['access_token'])) {
                $err = $tokenData['error_description'] ?? $tokenData['error']['message'] ?? $tokenData['error'] ?? 'Token exchange failed.';
                return redirect()->route('admin-post-scheduler-settings')
                    ->withErrors(['error' => "{$meta['name']}: {$err}"]);
            }

            $profile = $this->fetchSocialProfile($platform, $tokenData['access_token']);

            $existing['access_token'] = $tokenData['access_token'];
            if (!empty($tokenData['refresh_token'])) {
                $existing['refresh_token'] = $tokenData['refresh_token'];
            }
            if (!empty($tokenData['expires_in'])) {
                $existing['expires_at'] = now()->addSeconds((int) $tokenData['expires_in'])->toDateTimeString();
            }
            if (!empty($profile['id']) && empty($existing['account_id'])) {
                $existing['account_id'] = $profile['id'];
            }
            if (!empty($profile['name'])) {
                $existing['account_name'] = $profile['name'];
            }
            $existing['connected_at'] = now()->toDateTimeString();
            $existing['updated_at'] = now()->toDateTimeString();

            $this->saveJsonSetting("social_account_{$platform}", $existing);

            return redirect()->route('admin-post-scheduler-settings')
                ->with('message', "{$meta['name']} connected successfully!");
        } catch (\Exception $e) {
            Log::error("Social OAuth callback error ({$platform}): " . $e->getMessage());
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => "Failed to connect {$meta['name']}: " . $e->getMessage()]);
        }
    }

    /**
     * Disconnect a social media account by clearing stored tokens.
     */
    public function disconnectSocial(string $platform)
    {
        $platform = strtolower($platform);
        if (!array_key_exists($platform, self::SOCIAL_PLATFORMS)) {
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => 'Unsupported social media platform.']);
        }

        if ($platform === 'gmb') {
            $tokenPath = storage_path('app/google_token.json');
            if (file_exists($tokenPath)) {
                @unlink($tokenPath);
            }
            session()->forget('google_access_token');
        }

        $existing = $this->getJsonSetting("social_account_{$platform}", []);
        unset($existing['access_token'], $existing['refresh_token'], $existing['expires_at'], $existing['connected_at']);
        $existing['updated_at'] = now()->toDateTimeString();
        $this->saveJsonSetting("social_account_{$platform}", $existing);

        return redirect()->route('admin-post-scheduler-settings')
            ->with('message', self::SOCIAL_PLATFORMS[$platform]['name'] . ' disconnected successfully.');
    }

    /**
     * Test connectivity for a configured social media platform.
     */
    public function testSocialConnection(string $platform)
    {
        $platform = strtolower($platform);
        if (!array_key_exists($platform, self::SOCIAL_PLATFORMS)) {
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => 'Unsupported social media platform.']);
        }

        $meta = self::SOCIAL_PLATFORMS[$platform];
        $config = $this->getSocialAccountConfig($platform);

        if (empty($config['is_connected'])) {
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => "{$meta['name']} is not connected yet."]);
        }

        if ($platform === 'gmb') {
            return redirect()->route('admin-post-scheduler-settings')
                ->with('message', "{$meta['name']} token is active and ready.");
        }

        $profile = $this->fetchSocialProfile($platform, $config['access_token']);
        if (!empty($profile['error'])) {
            return redirect()->route('admin-post-scheduler-settings')
                ->withErrors(['error' => "{$meta['name']} test failed: {$profile['error']}"]);
        }

        if (!empty($profile['name'])) {
            $stored = $this->getJsonSetting("social_account_{$platform}", []);
            $stored['account_name'] = $profile['name'];
            if (!empty($profile['id']) && empty($stored['account_id'])) {
                $stored['account_id'] = $profile['id'];
            }
            $this->saveJsonSetting("social_account_{$platform}", $stored);
        }

        $label = $profile['name'] ?? $config['account_name'] ?: $meta['name'];
        return redirect()->route('admin-post-scheduler-settings')
            ->with('message', "{$meta['name']} connection verified ({$label}).");
    }

    /**
     * Display detailed performance analysis across all social media posts.
     */
    public function analysis(Request $request)
    {
        try {
            $filters = $this->resolveAnalysisFilters($request);
            $allItems = $this->collectUnifiedSocialPosts($filters);

            if ($request->input('export') === 'csv') {
                return $this->streamAnalysisCsv($allItems);
            }

            $accountConfigs = $this->loadAllSocialAccountConfigs();
            $kpis = $this->computeAnalysisKpis($allItems, $accountConfigs);
            $platformBreakdown = $this->computePlatformBreakdown($allItems, $filters['platform'], $accountConfigs);
            $categoryBreakdown = $this->computeCategoryBreakdown($allItems);
            $keywordStats = $this->computeKeywordStats($allItems);
            $trendSeries = $this->computeTrendSeries($allItems);
            $topPosts = $allItems->sortByDesc('engagements')->take(5)->values();

            $perPage = (int) $request->input('per_page', 25);
            if (!in_array($perPage, [15, 25, 50, 100], true)) {
                $perPage = 25;
            }
            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $pagedItems = $allItems->slice(($currentPage - 1) * $perPage, $perPage)->values();
            $postsPaginated = new LengthAwarePaginator(
                $pagedItems,
                $allItems->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            $availablePlatforms = $this->getAvailablePlatformOptions();
            $availableCategories = $this->getAvailableCategoriesForPlatform($filters['platform']);
            $selectedPlatformAccount = $accountConfigs[$filters['platform']] ?? ['is_connected' => false, 'account_name' => ''];

            // Safe connection status map (no tokens/secrets) for dynamic client-side status updates on #fetch_platform
            $fetchPlatformStatusMap = [];
            foreach ($availablePlatforms as $pKey => $pLabel) {
                $cfg = $accountConfigs[$pKey] ?? null;
                $fetchPlatformStatusMap[$pKey] = [
                    'name'         => $pLabel,
                    'connected'    => (bool) ($cfg['is_connected'] ?? false),
                    'account_name' => (string) ($cfg['account_name'] ?? ''),
                ];
            }

            $aiProviders = $this->getConnectedAiProvidersForScheduler();
            $hasConnectedAi = collect($aiProviders)->contains(fn ($p) => !empty($p['connected']));
            $aiTopPostsResult = session('ai_top_posts_result');

            return view('administrator.post-schedulers.analysis', compact(
                'filters',
                'kpis',
                'platformBreakdown',
                'categoryBreakdown',
                'keywordStats',
                'trendSeries',
                'topPosts',
                'postsPaginated',
                'availablePlatforms',
                'availableCategories',
                'selectedPlatformAccount',
                'fetchPlatformStatusMap',
                'aiProviders',
                'hasConnectedAi',
                'aiTopPostsResult'
            ));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display AI-powered Competitor Analysis & platform post suggestion tool.
     */
    public function competitorAnalysis(Request $request)
    {
        try {
            $platforms = $this->getCompetitorPlatformOptions();
            $aiProviders = $this->getConnectedAiProvidersForScheduler();
            $hasConnectedAi = collect($aiProviders)->contains(fn ($p) => !empty($p['connected']));
            $latestAnalysis = $this->getJsonSetting('post_scheduler_competitor_latest', []);
            $recentAnalyses = $this->getJsonSetting('post_scheduler_competitor_history', []);

            $selectedPlatform = strtolower(trim((string) $request->query('platform', $latestAnalysis['platform'] ?? 'instagram')));
            if (!array_key_exists($selectedPlatform, $platforms)) {
                $selectedPlatform = 'instagram';
            }

            $postCountOptions = [5, 7, 10, 15, 20, 25, 30];
            $selectedPostCount = (int) old('post_count', $latestAnalysis['requested_post_count'] ?? 10);
            if (!in_array($selectedPostCount, $postCountOptions, true)) {
                $selectedPostCount = 10;
            }

            return view('administrator.post-schedulers.competitor-analysis', compact(
                'platforms',
                'aiProviders',
                'hasConnectedAi',
                'latestAnalysis',
                'recentAnalyses',
                'selectedPlatform',
                'postCountOptions',
                'selectedPostCount'
            ));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Run connected AI models to generate ICA Edu Skills competitor benchmark & high-converting post table.
     */
    public function runCompetitorAnalysis(Request $request)
    {
        $platforms = $this->getCompetitorPlatformOptions();
        $validated = $request->validate([
            'platform'         => 'required|string|max:50',
            'competitor_input' => 'nullable|string|max:15000',
            'ai_provider'      => 'nullable|in:auto,gemini,claude,openai',
            'post_count'       => 'nullable|integer|min:1|max:30',
            'web_search'       => 'nullable',
        ]);

        $postCount = (int) ($validated['post_count'] ?? 10);
        if ($postCount < 1 || $postCount > 30) {
            $postCount = 10;
        }

        $webSearchEnabled = $request->has('web_search')
            ? $request->boolean('web_search')
            : true;

        $platform = strtolower(trim($validated['platform']));
        if (!array_key_exists($platform, $platforms)) {
            $msg = 'Please select a valid social media platform.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : redirect()->back()->withInput()->withErrors(['error' => $msg]);
        }

        $aiProviders = $this->getConnectedAiProvidersForScheduler();
        $connectedList = array_filter($aiProviders, fn ($p) => !empty($p['connected']));
        if (empty($connectedList)) {
            $msg = 'No AI model is connected. Please connect Gemini, Claude, or OpenAI under Settings > AI Settings.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : redirect()->back()->withInput()->withErrors(['error' => $msg]);
        }

        $competitorNotes = trim((string) ($validated['competitor_input'] ?? ''));
        $preferredAi = $validated['ai_provider'] ?? 'auto';
        $platformMeta = $platforms[$platform];

        $recentTopicsQuery = PostScheduler::query()->select(['topic', 'category', 'status']);
        $this->applySchedulerPlatformScope($recentTopicsQuery, $platform);
        $recentTopics = $recentTopicsQuery->orderByDesc('id')->limit(6)->pluck('topic')->filter()->values()->all();

        $webService = new AiWebSearchService();
        $prefetchedSources = [];
        $liveWebContext = '';
        if ($webSearchEnabled) {
            $newsTopic = $competitorNotes !== '' ? '' : "{$platformMeta['short']} accounting Tally GST vocational skill training marketing India";
            $gathered = $webService->gatherLiveWebContext($competitorNotes, $newsTopic, true);
            $liveWebContext = $gathered['context'];
            $prefetchedSources = $this->filterCompetitorSourcesForPlatform($gathered['sources'], $platform);
        }

        $prompt = $this->buildCompetitorAnalysisPrompt($platform, $platformMeta, $competitorNotes, $recentTopics, $liveWebContext, $postCount);

        try {
            $maxTokens = $postCount > 5 ? 8192 : 4096;
            $aiResult = $this->dispatchCompetitorAiCompletion($webService, $preferredAi, $aiProviders, $prompt, $webSearchEnabled, $maxTokens);
            $parsed = $this->parseCompetitorAiJson($aiResult['text'], $platformMeta['name'], $platform, $postCount);

            // Top up automatically if AI returned fewer distinct target-platform posts than requested (up to 3 continuation passes)
            $collectedPosts = [];
            $seenTopics = [];
            foreach ($parsed['posts'] as $postRow) {
                $topicKey = mb_strtolower(trim((string) ($postRow['topic'] ?? '')));
                if ($topicKey === '' || isset($seenTopics[$topicKey])) {
                    continue;
                }
                $seenTopics[$topicKey] = true;
                $collectedPosts[] = $postRow;
            }

            $topUpAttempt = 0;
            while (count($collectedPosts) < $postCount && $topUpAttempt < 3) {
                $topUpAttempt++;
                $remainingCount = $postCount - count($collectedPosts);
                $topUpPrompt = $this->buildCompetitorTopUpPrompt($platform, $platformMeta, $competitorNotes, $collectedPosts, $remainingCount);
                try {
                    $extraResult = $this->dispatchCompetitorAiCompletion($webService, $aiResult['provider'], $aiProviders, $topUpPrompt, false, 8192);
                    $extraParsed = $this->parseCompetitorAiJson($extraResult['text'], $platformMeta['name'], $platform, 0);
                } catch (\Throwable $ignore) {
                    break;
                }

                $addedCount = 0;
                foreach ($extraParsed['posts'] as $extraRow) {
                    $topicKey = mb_strtolower(trim((string) ($extraRow['topic'] ?? '')));
                    if ($topicKey === '' || isset($seenTopics[$topicKey])) {
                        continue;
                    }
                    $seenTopics[$topicKey] = true;
                    $collectedPosts[] = $extraRow;
                    $addedCount++;
                    if (count($collectedPosts) >= $postCount) {
                        break;
                    }
                }

                if ($addedCount === 0) {
                    break;
                }
            }

            $finalPosts = array_slice($collectedPosts, 0, $postCount);
            $mergedSources = $this->filterCompetitorSourcesForPlatform(
                $webService->dedupeSources($aiResult['sources'] ?? [], $prefetchedSources),
                $platform
            );

            $resultPayload = [
                'id'                   => (string) Str::uuid(),
                'platform'             => $platform,
                'platform_name'        => $platformMeta['name'],
                'platform_short'       => $platformMeta['short'],
                'scheduler_type'       => $platformMeta['scheduler_type'],
                'provider'             => $aiResult['provider'],
                'provider_name'        => $aiResult['provider_name'],
                'model'                => $aiResult['model'],
                'requested_post_count' => $postCount,
                'web_search'           => $webSearchEnabled,
                'sources'              => $mergedSources,
                'competitor_input'     => $competitorNotes,
                'strategy_summary'     => $parsed['strategy_summary'],
                'posts'                => $finalPosts,
                'generated_at'         => now()->toDateTimeString(),
            ];

            $this->saveJsonSetting('post_scheduler_competitor_latest', $resultPayload);

            $history = $this->getJsonSetting('post_scheduler_competitor_history', []);
            array_unshift($history, [
                'id'               => $resultPayload['id'],
                'platform'         => $platform,
                'platform_name'    => $platformMeta['name'],
                'provider_name'    => $aiResult['provider_name'],
                'model'            => $aiResult['model'],
                'post_count'       => count($finalPosts),
                'competitor_input' => Str::limit($competitorNotes, 120),
                'generated_at'     => $resultPayload['generated_at'],
            ]);
            $this->saveJsonSetting('post_scheduler_competitor_history', array_slice($history, 0, 5));

            if ($request->expectsJson()) {
                return response()->json(['ok' => true, 'result' => $resultPayload]);
            }

            return redirect()->route('admin-post-scheduler-competitor-analysis', ['platform' => $platform])
                ->with('message', "Competitor analysis generated for {$platformMeta['name']} via {$aiResult['provider_name']} ({$aiResult['model']}).");
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Platform choices for Competitor Analysis (Instagram first).
     */
    protected function getCompetitorPlatformOptions(): array
    {
        $legacyTypeMap = [
            'linkedin' => 'Linkedin',
            'gmb'      => 'Google Business',
        ];

        $orderedKeys = ['instagram', 'facebook', 'linkedin', 'youtube', 'twitter', 'pinterest', 'gmb'];
        $options = [];
        foreach ($orderedKeys as $key) {
            if (!isset(self::SOCIAL_PLATFORMS[$key])) {
                continue;
            }
            $meta = self::SOCIAL_PLATFORMS[$key];
            $options[$key] = array_merge($meta, [
                'key'            => $key,
                'scheduler_type' => $legacyTypeMap[$key] ?? $meta['short'],
            ]);
        }

        return $options;
    }

    /**
     * Inspect connected Generative AI providers configured in Settings > AI Settings.
     */
    protected function getConnectedAiProvidersForScheduler(): array
    {
        $keys = [
            'ai_default_provider',
            'gemini_api_key',
            'gemini_model',
            'claude_api_key',
            'claude_model',
            'openai_api_key',
            'openai_model',
            'openai_organization_id',
        ];
        $raw = DB::table('settings')->whereIn('key', $keys)->orderBy('id')->pluck('value', 'key')->toArray();

        $catalog = [
            'gemini' => ['name' => 'Google Gemini', 'default_model' => 'gemini-2.5-flash'],
            'claude' => ['name' => 'Anthropic Claude', 'default_model' => 'claude-sonnet-4-6'],
            'openai' => ['name' => 'OpenAI', 'default_model' => 'gpt-4.1-mini'],
        ];

        $defaultChoice = trim((string) ($raw['ai_default_provider'] ?? 'gemini'));
        $providers = [];

        foreach ($catalog as $key => $info) {
            $apiKey = trim((string) ($raw["{$key}_api_key"] ?? ''));
            $model = trim((string) ($raw["{$key}_model"] ?? $info['default_model']));
            if ($model === '') {
                $model = $info['default_model'];
            }
            $providers[$key] = [
                'key'             => $key,
                'name'            => $info['name'],
                'connected'       => $apiKey !== '',
                'api_key'         => $apiKey,
                'model'           => $model,
                'organization_id' => $key === 'openai' ? trim((string) ($raw['openai_organization_id'] ?? '')) : '',
                'is_default'      => $defaultChoice === $key,
            ];
        }

        return $providers;
    }

    /**
     * Build domain-specific ICA Edu Skills competitor benchmark & post recommendation prompt.
     */
    protected function buildCompetitorAnalysisPrompt(
        string $platform,
        array $platformMeta,
        string $competitorNotes,
        array $recentTopics,
        string $liveWebContext = '',
        int $postCount = 10
    ): string {
        $existingContext = !empty($recentTopics)
            ? implode('; ', $recentTopics)
            : 'None yet';

        $notesSection = $competitorNotes !== ''
            ? $competitorNotes
            : 'No specific competitor URLs/handles provided — analyze top Indian vocational accounting, finance, Tally/GST/SAP, and career-training competitors active on ' . $platformMeta['name'] . '.';

        $detectedUrls = [];
        if ($competitorNotes !== '' && preg_match_all('#https?://[^\s<>"\')]+#i', $competitorNotes, $urlMatches)) {
            $detectedUrls = array_values(array_unique($urlMatches[0]));
        }
        $urlsSection = !empty($detectedUrls)
            ? implode("\n", $detectedUrls)
            : 'None explicitly pasted.';

        $liveContextSection = $liveWebContext !== ''
            ? "\n\nLIVE WEB & GLOBAL NEWS GROUNDING CONTEXT:\n{$liveWebContext}"
            : '';

        $platformUrlGuide = match ($platform) {
            'instagram' => ['domain' => 'instagram.com', 'example' => 'https://www.instagram.com/reel/... or https://www.instagram.com/p/...'],
            'facebook'  => ['domain' => 'facebook.com', 'example' => 'https://www.facebook.com/<page>/posts/... or https://www.facebook.com/reel/...'],
            'linkedin'  => ['domain' => 'linkedin.com', 'example' => 'https://www.linkedin.com/posts/... or https://www.linkedin.com/pulse/...'],
            'youtube'   => ['domain' => 'youtube.com', 'example' => 'https://www.youtube.com/watch?v=... or https://www.youtube.com/shorts/...'],
            'twitter'   => ['domain' => 'x.com / twitter.com', 'example' => 'https://x.com/<handle>/status/...'],
            'pinterest' => ['domain' => 'pinterest.com', 'example' => 'https://www.pinterest.com/pin/...'],
            'gmb'       => ['domain' => 'google.com/maps', 'example' => 'https://www.google.com/maps/place/...'],
            default     => ['domain' => $platformMeta['name'], 'example' => 'https://...'],
        };

        $otherPlatformLabels = [];
        foreach (self::SOCIAL_PLATFORMS as $pKey => $pInfo) {
            if ($pKey !== $platform) {
                $otherPlatformLabels[] = $pInfo['name'];
            }
        }
        $forbiddenPlatformsText = implode(', ', $otherPlatformLabels);

        return <<<PROMPT
You are a senior social media strategist and competitive intelligence analyst specializing in Indian vocational accounting, finance, and career education.

BUSINESS MODEL CONTEXT — ICA EDU SKILLS (icajobguarantee.com):
- Core Offering: Job-guarantee career courses in Accounts, Finance, Taxation, Tally Prime, GST, SAP FICO, Business Accounting & Taxation (BAT), Banking & Finance, and Advanced Excel.
- Target Audience: B.Com / M.Com / BBA graduates, 12th-pass job seekers, commerce college students, career switchers, and prospective franchise center partners across India (Tier 1, 2, 3 cities).
- Key Differentiators: 100% Job Guarantee, practical computer-lab + simulation training, Pan-India placement network & campus drives, NSDC/industry certification, 100+ centers nationwide.
- Primary Business Goals on {$platformMeta['name']}: Maximize organic REACH, build meaningful ENGAGEMENT (saves, shares, comments, DMs), and drive measurable LEADS (demo class bookings, brochure downloads, admission inquiries, walk-in center visits, and franchise inquiries).

TARGET SOCIAL MEDIA PLATFORM & URL FORMAT:
- Platform: {$platformMeta['name']} ({$platformMeta['short']})
- Platform Capabilities: {$platformMeta['description']}
- Target Domain / Post URL Format: {$platformUrlGuide['domain']} ({$platformUrlGuide['example']})

RECENTLY SCHEDULED TOPICS ON THIS PLATFORM (avoid repeating verbatim):
{$existingContext}

PASTED COMPETITOR URLS FROM ADMIN (inspect & prioritize in external_post_url where relevant):
{$urlsSection}

ADMIN COMPETITOR INPUT / HANDLES / CAMPAIGN BRIEF:
{$notesSection}{$liveContextSection}

STRICT PLATFORM LOCK & RESEARCH RULES:
1. PLATFORM EXCLUSIVITY: Analyze ONLY {$platformMeta['name']} ({$platformUrlGuide['domain']}). Every post format, competitor benchmark, and `external_post_url` MUST belong exclusively to {$platformMeta['name']}. NEVER include or link posts from {$forbiddenPlatformsText} — even if live search returns YouTube videos or Instagram links, ignore/exclude those off-platform results completely.
2. Actively search live web results (e.g., site:{$platformUrlGuide['domain']}) for SPECIFIC, REAL high-performing competitor posts, reels, videos, or campaigns on {$platformMeta['name']} from Indian career-education / accounting / Tally / GST / finance / skilling competitors (such as Henry Harvin, Tally Education, EduBridge, IACM, Laqshya, NIIT, upGrad, or exact handles/brands mentioned above by admin).
3. For each row, ground `competitor_benchmark` in a concrete competitor post on {$platformMeta['name']} (brand/handle, post hook/headline, and why it achieved high reach, views, likes, comments, saves, or leads).
4. For `external_post_url`, supply ONLY a verified {$platformUrlGuide['domain']} link ({$platformUrlGuide['example']}) found in your live web search tool results, fetched sources, or PASTED COMPETITOR URLS (or the verified competitor {$platformMeta['short']} page/profile URL). NEVER output URLs from other social networks, and NEVER invent or alter a URL. Only set `external_post_url` to "" when no verified {$platformUrlGuide['domain']} link is available.
5. EXACT OUTPUT COUNT REQUIRED: The JSON `"posts"` array MUST contain EXACTLY {$postCount} distinct objects (1 through {$postCount}). Do NOT stop at 5 or 7 items. Keep each string crisp and concise (1-2 short sentences per field) so all {$postCount} items fit completely inside valid JSON.

TASK:
Using live web/news search when enabled, identify high-performing competitor posts on {$platformMeta['name']} ONLY, and generate a prioritized list of {$postCount} concrete social media posts that ICA Edu Skills should create next on {$platformMeta['name']} to outperform those competitors on Reach, Engagement, and Leads.

Return ONLY valid JSON matching this exact structure (no markdown code fences or commentary outside JSON):
{
  "strategy_summary": "2-3 concise sentences summarizing specific competitor posts outperforming on {$platformMeta['name']}, what hooks/formats drive their engagement, and how ICA Edu Skills should win higher reach, engagement, and leads.",
  "posts": [
    {
      "post_format": "{$platformMeta['short']}-native format ONLY",
      "competitor_benchmark": "Competitor brand/handle + specific {$platformMeta['short']} post title/hook + observed performance signals",
      "external_post_url": "Verified {$platformUrlGuide['domain']} URL only; \"\" if unavailable (never put another platform URL or fake URL)",
      "competitor_post_datetime": "Observed publish date & time from search metadata (or \"\" if unavailable)",
      "topic": "Clear counter-post title tailored to ICA Edu Skills on {$platformMeta['short']}",
      "category": "One of: Admissions, Placements, Workshops, Course Highlights, Testimonials, Offers",
      "content_angle": "Hook line + post structure + lead CTA",
      "primary_keyword": "Primary keyword",
      "hashtags": "#Tag1 #Tag2 #ICAEduSkills",
      "target_metric": "One of: Reach, Engagement, Leads, Reach + Engagement, Reach + Leads",
      "why_it_works": "1 concise sentence comparing against the {$platformMeta['short']} competitor post & ICA business model",
      "best_time": "Suggested posting day/time in IST"
    }
  ]
}
PROMPT;
    }

    /**
     * Build follow-up continuation prompt when initial AI pass returned fewer posts than requested.
     */
    protected function buildCompetitorTopUpPrompt(
        string $platform,
        array $platformMeta,
        string $competitorNotes,
        array $existingPosts,
        int $remainingCount
    ): string {
        $existingTopics = implode("\n- ", array_map(fn ($r) => (string) ($r['topic'] ?? ''), $existingPosts));
        $notesNote = $competitorNotes !== '' ? "\nADMIN BRIEF:\n{$competitorNotes}" : '';

        return <<<PROMPT
You are continuing an ICA Edu Skills social media competitor strategy strictly for {$platformMeta['name']} ({$platformMeta['short']}).
{$notesNote}

ALREADY GENERATED POSTS (DO NOT REPEAT OR CLOSELY DUPLICATE THESE):
- {$existingTopics}

REQUIREMENT:
Generate EXACTLY {$remainingCount} MORE distinct, non-duplicate post suggestions strictly for {$platformMeta['name']} ({$platformMeta['short']}-native formats ONLY; NEVER suggest YouTube, Instagram, LinkedIn, or X formats if they are not {$platformMeta['short']}).
Keep every field crisp (1 short sentence). Return ONLY valid JSON:
{
  "posts": [
    {
      "post_format": "{$platformMeta['short']}-native format ONLY",
      "competitor_benchmark": "Specific {$platformMeta['short']} competitor content benchmark for ICA Edu Skills niche",
      "external_post_url": "",
      "competitor_post_datetime": "",
      "topic": "Distinct new post title tailored to ICA Edu Skills",
      "category": "One of: Admissions, Placements, Workshops, Course Highlights, Testimonials, Offers",
      "content_angle": "Hook line + core structure + lead CTA",
      "primary_keyword": "Primary keyword",
      "hashtags": "#Tag1 #Tag2 #ICAEduSkills",
      "target_metric": "One of: Reach, Engagement, Leads, Reach + Engagement, Reach + Leads",
      "why_it_works": "1 concise sentence tied to ICA Edu Skills business model",
      "best_time": "Suggested posting day/time in IST"
    }
  ]
}
PROMPT;
    }

    /**
     * Dispatch prompt using preferred connected AI provider, or auto-decide across connected models with fallback.
     */
    protected function dispatchCompetitorAiCompletion(
        AiWebSearchService $webService,
        string $preferred,
        array $providers,
        string $prompt,
        bool $enableWebSearch = true,
        int $maxTokens = 4096
    ): array {
        return $this->dispatchAiPromptCompletion($webService, $preferred, $providers, $prompt, $enableWebSearch, $maxTokens);
    }

    /**
     * Dispatch a prompt using the preferred connected AI provider, or auto-fallback across connected models.
     */
    protected function dispatchAiPromptCompletion(
        AiWebSearchService $webService,
        string $preferred,
        array $providers,
        string $prompt,
        bool $enableWebSearch = true,
        int $maxTokens = 4096
    ): array {
        $order = [];
        if ($preferred !== 'auto' && isset($providers[$preferred])) {
            if (empty($providers[$preferred]['connected'])) {
                throw new \RuntimeException("{$providers[$preferred]['name']} is not connected.");
            }
            $order[] = $preferred;
        } else {
            foreach ($providers as $key => $info) {
                if (!empty($info['connected']) && !empty($info['is_default'])) {
                    $order[] = $key;
                }
            }
            foreach ($providers as $key => $info) {
                if (!empty($info['connected']) && !in_array($key, $order, true)) {
                    $order[] = $key;
                }
            }
        }

        $lastError = 'No connected AI provider succeeded.';
        foreach ($order as $providerKey) {
            $cfg = $providers[$providerKey];
            try {
                $response = match ($providerKey) {
                    'gemini' => $webService->callGemini(
                        $cfg['api_key'],
                        $cfg['model'],
                        '',
                        [['role' => 'user', 'parts' => [['text' => $prompt]]]],
                        $enableWebSearch,
                        $enableWebSearch ? null : 'application/json',
                        $maxTokens
                    ),
                    'claude' => $webService->callClaude(
                        $cfg['api_key'],
                        $cfg['model'],
                        '',
                        [['role' => 'user', 'content' => $prompt]],
                        $enableWebSearch,
                        $maxTokens
                    ),
                    'openai' => $webService->callOpenAi(
                        $cfg['api_key'],
                        $cfg['organization_id'],
                        $cfg['model'],
                        '',
                        [['role' => 'user', 'content' => $prompt]],
                        $enableWebSearch,
                        $maxTokens
                    ),
                };

                return [
                    'provider'      => $providerKey,
                    'provider_name' => $cfg['name'],
                    'model'         => $cfg['model'],
                    'text'          => $response['text'] ?? '',
                    'sources'       => $response['sources'] ?? [],
                ];
            } catch (\Throwable $e) {
                $lastError = "{$cfg['name']}: {$e->getMessage()}";
            }
        }

        throw new \RuntimeException($lastError);
    }

    /**
     * Extract and normalize JSON post list from AI response text.
     */
    protected function parseCompetitorAiJson(string $rawText, string $platformName, string $platformKey = 'instagram', int $postCount = 0): array
    {
        $decoded = $this->decodeAiJsonPayload($rawText);

        if (!is_array($decoded) || empty($decoded['posts']) || !is_array($decoded['posts'])) {
            throw new \RuntimeException("AI returned an unexpected format while generating {$platformName} suggestions. Please try again.");
        }

        $strictPosts = [];
        $fallbackPosts = [];

        foreach ($decoded['posts'] as $row) {
            if (!is_array($row) || empty($row['topic'])) {
                continue;
            }

            $rawUrl = trim((string) ($row['external_post_url'] ?? ''));
            $validUrl = '';
            $isOtherSocialUrl = false;
            if ($rawUrl !== '' && filter_var($rawUrl, FILTER_VALIDATE_URL)) {
                $scheme = strtolower((string) parse_url($rawUrl, PHP_URL_SCHEME));
                if (in_array($scheme, ['http', 'https'], true)) {
                    $detectedUrlPlatform = $this->detectSocialPlatformFromUrl($rawUrl);
                    if ($detectedUrlPlatform !== null && $detectedUrlPlatform !== $platformKey) {
                        $isOtherSocialUrl = true;
                    } else {
                        $validUrl = $rawUrl;
                    }
                }
            }

            $postFormat = trim((string) ($row['post_format'] ?? 'Post'));
            $benchmarkText = trim((string) ($row['competitor_benchmark'] ?? ''));
            $isWrongFormat = $this->isWrongPlatformFormat($postFormat, $platformKey);

            $topic = trim((string) ($row['topic'] ?? ''));
            $keyword = trim((string) ($row['primary_keyword'] ?? ''));
            $searchQuery = $keyword !== '' ? $keyword : $topic;

            $builtRow = [
                'post_format'              => $isWrongFormat ? (self::SOCIAL_PLATFORMS[$platformKey]['short'] ?? ucfirst($platformKey)) . ' Post' : $postFormat,
                'competitor_benchmark'     => $benchmarkText,
                'external_post_url'        => $validUrl,
                'external_search_url'      => $this->buildPlatformPostSearchUrl($platformKey, $searchQuery),
                'competitor_post_datetime' => trim((string) ($row['competitor_post_datetime'] ?? ($row['post_datetime'] ?? ''))),
                'topic'                    => $topic,
                'category'                 => trim((string) ($row['category'] ?? 'Admissions')),
                'content_angle'            => trim((string) ($row['content_angle'] ?? '')),
                'primary_keyword'          => $keyword,
                'hashtags'                 => trim((string) ($row['hashtags'] ?? '')),
                'target_metric'            => trim((string) ($row['target_metric'] ?? 'Reach + Leads')),
                'why_it_works'             => trim((string) ($row['why_it_works'] ?? '')),
                'best_time'                => trim((string) ($row['best_time'] ?? '')),
            ];

            if ($isOtherSocialUrl || $isWrongFormat) {
                $fallbackPosts[] = $builtRow;
            } else {
                $strictPosts[] = $builtRow;
            }
        }

        $normalizedPosts = !empty($strictPosts) ? $strictPosts : $fallbackPosts;

        if (empty($normalizedPosts)) {
            throw new \RuntimeException('No valid post suggestions were parsed from the AI output.');
        }

        if ($postCount > 0) {
            $normalizedPosts = array_slice($normalizedPosts, 0, $postCount);
        }

        return [
            'strategy_summary' => trim((string) ($decoded['strategy_summary'] ?? '')),
            'posts'            => $normalizedPosts,
        ];
    }

    /**
     * Identify if an external URL belongs to a known social media network.
     */
    protected function detectSocialPlatformFromUrl(string $url): ?string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $host = preg_replace('/^(www\.|m\.|l\.)/i', '', $host);
        if ($host === '') {
            return null;
        }

        $domainMap = [
            'youtube'   => ['youtube.com', 'youtu.be', 'studio.youtube.com'],
            'facebook'  => ['facebook.com', 'fb.com', 'fb.watch'],
            'instagram' => ['instagram.com', 'instagr.am'],
            'linkedin'  => ['linkedin.com', 'lnkd.in'],
            'twitter'   => ['twitter.com', 'x.com', 't.co'],
            'pinterest' => ['pinterest.com', 'pinterest.in', 'pin.it'],
        ];

        foreach ($domainMap as $platform => $domains) {
            foreach ($domains as $d) {
                if ($host === $d || str_ends_with($host, '.' . $d)) {
                    return $platform;
                }
            }
        }

        return null;
    }

    /**
     * Detect when AI returned a post_format explicitly belonging to another social network.
     */
    protected function isWrongPlatformFormat(string $postFormat, string $targetPlatform): bool
    {
        $lower = strtolower($postFormat);
        $signals = [
            'youtube'   => ['youtube short', 'youtube video', 'yt short'],
            'instagram' => ['instagram reel', 'ig reel', 'instagram carousel', 'ig story'],
            'facebook'  => ['facebook post', 'facebook reel', 'facebook live', 'fb post'],
            'linkedin'  => ['linkedin post', 'linkedin article', 'linkedin carousel', 'linkedin document'],
            'twitter'   => ['tweet', 'x thread', 'twitter thread'],
            'pinterest' => ['pinterest pin', 'idea pin'],
            'gmb'       => ['gmb post', 'gmb offer', 'google business post'],
        ];

        foreach ($signals as $platform => $keywords) {
            if ($platform === $targetPlatform) {
                continue;
            }
            foreach ($keywords as $kw) {
                if (str_contains($lower, $kw)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Filter merged web/news research sources to strip links belonging to competing social platforms.
     */
    protected function filterCompetitorSourcesForPlatform(array $sources, string $targetPlatform): array
    {
        return array_values(array_filter($sources, function ($src) use ($targetPlatform) {
            $url = is_array($src) ? trim((string) ($src['url'] ?? '')) : '';
            if ($url === '') {
                return false;
            }
            $detected = $this->detectSocialPlatformFromUrl($url);
            return $detected === null || $detected === $targetPlatform;
        }));
    }

    /**
     * Build a safe platform search URL so admin can inspect real competitor posts when no direct link exists.
     */
    protected function buildPlatformPostSearchUrl(string $platformKey, string $query): string
    {
        $q = trim($query) !== '' ? trim($query) : 'accounting job guarantee course';
        $encoded = urlencode($q);

        return match ($platformKey) {
            'instagram' => 'https://www.google.com/search?q=' . urlencode('site:instagram.com ' . $q),
            'facebook'  => 'https://www.facebook.com/search/posts/?q=' . $encoded,
            'linkedin'  => 'https://www.linkedin.com/search/results/content/?keywords=' . $encoded,
            'youtube'   => 'https://www.youtube.com/results?search_query=' . $encoded,
            'twitter'   => 'https://twitter.com/search?q=' . $encoded,
            'pinterest' => 'https://www.pinterest.com/search/pins/?q=' . $encoded,
            'gmb'       => 'https://www.google.com/maps/search/' . $encoded,
            default     => 'https://www.google.com/search?q=' . $encoded,
        };
    }

    /**
     * Save or update performance metrics for a scheduled social media post.
     */
    public function updateMetrics(Request $request)
    {
        $validated = $request->validate([
            'uuid'              => 'required|exists:post_schedulers,uuid',
            'impressions'       => 'nullable|integer|min:0',
            'reach'             => 'nullable|integer|min:0',
            'likes'             => 'nullable|integer|min:0',
            'comments'          => 'nullable|integer|min:0',
            'shares'            => 'nullable|integer|min:0',
            'saves'             => 'nullable|integer|min:0',
            'clicks'            => 'nullable|integer|min:0',
            'video_views'       => 'nullable|integer|min:0',
            'external_post_id'  => 'nullable|string|max:255',
            'external_post_url' => 'nullable|url|max:500',
        ]);

        try {
            $post = PostScheduler::where('uuid', $validated['uuid'])->firstOrFail();
            $settings = is_array($post->settings) ? $post->settings : [];
            $existingAnalytics = is_array($settings['analytics'] ?? null) ? $settings['analytics'] : [];

            $settings['analytics'] = array_merge($existingAnalytics, [
                'impressions'       => (int) ($validated['impressions'] ?? 0),
                'reach'             => (int) ($validated['reach'] ?? 0),
                'likes'             => (int) ($validated['likes'] ?? 0),
                'comments'          => (int) ($validated['comments'] ?? 0),
                'shares'            => (int) ($validated['shares'] ?? 0),
                'saves'             => (int) ($validated['saves'] ?? 0),
                'clicks'            => (int) ($validated['clicks'] ?? 0),
                'video_views'       => (int) ($validated['video_views'] ?? 0),
                'external_post_id'  => trim((string) ($validated['external_post_id'] ?? '')),
                'external_post_url' => trim((string) ($validated['external_post_url'] ?? '')),
                'last_synced_at'    => now()->toDateTimeString(),
            ]);

            $post->update(['settings' => $settings]);

            return redirect()->back()->with('message', 'Post performance metrics updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Sync live metrics from connected social APIs for published posts with external post IDs.
     */
    public function syncAnalytics(Request $request)
    {
        try {
            $published = PostScheduler::where('status', 'published')->get();
            $synced = 0;
            $skipped = 0;

            foreach ($published as $post) {
                $platformKey = $this->normalizePlatformKey($post->type);
                $settings = is_array($post->settings) ? $post->settings : [];
                $analytics = is_array($settings['analytics'] ?? null) ? $settings['analytics'] : [];
                $externalId = $analytics['external_post_id'] ?? null;

                if (empty($externalId) || !array_key_exists($platformKey, self::SOCIAL_PLATFORMS)) {
                    $skipped++;
                    continue;
                }

                $account = $this->getSocialAccountConfig($platformKey);
                if (empty($account['is_connected']) || empty($account['access_token'])) {
                    $skipped++;
                    continue;
                }

                $fetched = $this->fetchPlatformPostMetrics($platformKey, $externalId, $account['access_token']);
                if (!empty($fetched)) {
                    $settings['analytics'] = array_merge($analytics, $fetched, [
                        'last_synced_at' => now()->toDateTimeString(),
                    ]);
                    $post->update(['settings' => $settings]);
                    $synced++;
                } else {
                    $skipped++;
                }
            }

            return redirect()->back()->with(
                'message',
                "Analytics sync complete: {$synced} post(s) updated" . ($skipped > 0 ? ", {$skipped} skipped (missing external post ID or disconnected account)." : '.')
            );
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Sync failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Fetch filtered posts within the selected date range and let the connected AI model decide top performing posts.
     */
    public function fetchAiTopPosts(Request $request)
    {
        $validated = $request->validate([
            'range'          => 'nullable|string|max:20',
            'date_from'      => 'nullable|date',
            'date_to'        => 'nullable|date',
            'platform'       => 'nullable|string|max:50',
            'fetch_platform' => 'nullable|string|max:50',
            'category'       => 'nullable|string|max:120',
            'status'         => 'nullable|string|max:50',
            'source'         => 'nullable|string|max:50',
            'search'         => 'nullable|string|max:255',
            'ai_provider'    => 'nullable|in:auto,gemini,claude,openai',
        ]);

        if ($request->filled('fetch_platform')) {
            $request->merge(['platform' => $request->input('fetch_platform')]);
        }

        if (!empty($validated['date_from']) && !empty($validated['date_to']) && $validated['date_from'] > $validated['date_to']) {
            $msg = 'From Date cannot be later than To Date.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : redirect()->back()->withInput()->withErrors(['error' => $msg]);
        }

        $aiProviders = $this->getConnectedAiProvidersForScheduler();
        $hasConnectedAi = collect($aiProviders)->contains(fn ($p) => !empty($p['connected']));
        if (!$hasConnectedAi) {
            $msg = 'No AI model is connected. Please connect Gemini, Claude, or OpenAI under Settings > AI Settings.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : redirect()->back()->withInput()->withErrors(['error' => $msg]);
        }

        try {
            $filters = $this->resolveAnalysisFilters($request);
            $localItems = $this->collectUnifiedSocialPosts($filters);
            $platformKey = $filters['platform'];
            $platformName = $this->getAvailablePlatformOptions()[$platformKey] ?? ucfirst($platformKey);
            $dateRangeLabel = $this->formatAnalysisDateRangeLabel($filters);

            $account = $this->getSocialAccountConfig($platformKey);
            $liveApiError = null;
            $liveItems = collect();
            $liveUnfilteredCount = 0;
            $liveLatestPostDate = null;
            if (($filters['source'] ?? 'all') !== 'gmb' || $platformKey === 'gmb') {
                $liveRawItems = $this->fetchLivePlatformPostsForRange($platformKey, $filters, $account, $liveApiError);
                $liveUnfilteredCount = $liveRawItems->count();
                if ($liveUnfilteredCount > 0) {
                    $latestItem = $liveRawItems
                        ->filter(fn ($i) => !empty($i->post_date))
                        ->sortByDesc(fn ($i) => $i->post_date->timestamp)
                        ->first();
                    $liveLatestPostDate = ($latestItem && !empty($latestItem->post_date))
                        ? $latestItem->post_date->format('Y-m-d')
                        : null;
                    $liveItems = $this->applyInMemoryAnalysisFilters($liveRawItems, $filters);
                }
            }

            $allItems = $this->mergeLocalAndLiveSocialPosts($localItems, $liveItems);

            if ($allItems->isEmpty()) {
                $msg = $this->buildNoPostsFoundDiagnosticMessage(
                    $platformKey,
                    $platformName,
                    $dateRangeLabel,
                    $filters,
                    $account,
                    $liveApiError,
                    $liveUnfilteredCount,
                    $liveLatestPostDate
                );
                return $request->expectsJson()
                    ? response()->json(['ok' => false, 'message' => $msg], 422)
                    : redirect()->back()->withInput()->withErrors(['error' => $msg]);
            }

            // Cap candidates sent to AI at 50 highest-signal / recent posts so prompts remain fast and bounded
            $candidates = $allItems
                ->sortByDesc(function ($item) {
                    $signal = ($item->engagements * 3) + ($item->clicks * 5) + ($item->impressions * 0.05) + ($item->video_views * 0.1);
                    if ($item->status === 'published') {
                        $signal += 50;
                    }
                    $ts = $item->post_date ? ($item->post_date->timestamp / 1000000000) : 0;
                    return $signal + $ts;
                })
                ->take(50)
                ->values();

            $candidatesByKey = [];
            foreach ($candidates as $item) {
                $key = "{$item->source}:{$item->id}";
                $candidatesByKey[$key] = $item;
            }

            $prompt = $this->buildAiTopPostsPrompt($filters, $platformName, $dateRangeLabel, $candidatesByKey);
            $preferredAi = $validated['ai_provider'] ?? 'auto';

            $webService = new AiWebSearchService();
            $aiResult = $this->dispatchAiPromptCompletion($webService, $preferredAi, $aiProviders, $prompt, false);
            $parsed = $this->parseAiTopPostsResponse($aiResult['text'], $candidatesByKey);

            $liveCandidateCount = $candidates->where('source', 'live_api')->count();
            $localCandidateCount = count($candidatesByKey) - $liveCandidateCount;

            $payload = [
                'ok'               => true,
                'meta'             => [
                    'provider'          => $aiResult['provider'],
                    'provider_name'     => $aiResult['provider_name'],
                    'model'             => $aiResult['model'],
                    'platform'          => $platformKey,
                    'platform_name'     => $platformName,
                    'date_range_label'  => $dateRangeLabel,
                    'evaluated_count'   => count($candidatesByKey),
                    'live_api_count'    => $liveCandidateCount,
                    'local_count'       => $localCandidateCount,
                    'total_filtered'    => $allItems->count(),
                    'live_api_warning'  => $liveApiError ?: '',
                    'generated_at'      => now()->toDateTimeString(),
                ],
                'analysis_summary' => $parsed['analysis_summary'],
                'top_posts'        => $parsed['top_posts'],
            ];

            if ($request->expectsJson()) {
                return response()->json($payload);
            }

            return redirect()->route('admin-add-post-analysis', array_filter([
                'range'     => $filters['range'],
                'date_from' => $filters['date_from'],
                'date_to'   => $filters['date_to'],
                'platform'  => $filters['platform'],
                'category'  => $filters['category'] ?: null,
                'status'    => $filters['status'] !== 'all' ? $filters['status'] : null,
                'source'    => $filters['source'] !== 'all' ? $filters['source'] : null,
                'search'    => $filters['search'] ?: null,
            ]))->with('ai_top_posts_result', $payload)
               ->with('message', "AI ({$aiResult['provider_name']} · {$aiResult['model']}) selected the top " . count($parsed['top_posts']) . " performing post(s) for {$dateRangeLabel}.");
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Fetch live posts & metrics from the connected social platform API for the selected date range.
     */
    protected function fetchLivePlatformPostsForRange(string $platform, array $filters, array $account, ?string &$apiError = null)
    {
        $apiError = null;
        $accessToken = !empty($account['is_connected']) ? trim((string) ($account['access_token'] ?? '')) : '';

        // Meta convenience: if Instagram Business isn't saved with its own token, check Facebook Page token for linked IG Business account
        if ($platform === 'instagram' && $accessToken === '') {
            $fbAccount = $this->getSocialAccountConfig('facebook');
            if (!empty($fbAccount['is_connected']) && !empty($fbAccount['access_token'])) {
                $accessToken = trim((string) $fbAccount['access_token']);
            }
        }

        if ($accessToken === '') {
            return collect();
        }

        $accountId = trim((string) ($account['account_id'] ?? ''));

        $fbPageHintId = $platform === 'instagram'
            ? trim((string) ($this->getSocialAccountConfig('facebook')['account_id'] ?? ''))
            : '';

        try {
            return match ($platform) {
                'instagram' => $this->fetchLiveInstagramMedia($accessToken, $accountId, $apiError, $fbPageHintId),
                'facebook'  => $this->fetchLiveFacebookPosts($accessToken, $accountId, $filters, $apiError),
                'youtube'   => $this->fetchLiveYoutubeVideos($accessToken, $accountId, $filters, $apiError),
                'linkedin'  => $this->fetchLiveLinkedInPosts($accessToken, $accountId, $apiError),
                'twitter'   => $this->fetchLiveTwitterPosts($accessToken, $accountId, $filters, $apiError),
                'pinterest' => $this->fetchLivePinterestPins($accessToken, $apiError),
                'gmb'       => $this->fetchLiveGmbPosts($accessToken, $accountId, $apiError),
                default     => collect(),
            };
        } catch (\Throwable $e) {
            $apiError = $e->getMessage();
            Log::warning("Live social fetch failed ({$platform}): " . $e->getMessage());
            return collect();
        }
    }

    /**
     * Fetch Instagram Business / Creator media & metrics via Meta / Instagram Graph API.
     */
    protected function fetchLiveInstagramMedia(string $accessToken, string $accountId, ?string &$apiError = null, string $fbPageHintId = '')
    {
        $params = [
            'fields'       => 'id,caption,media_type,permalink,timestamp,like_count,comments_count',
            'limit'        => 50,
            'access_token' => $accessToken,
        ];

        $res = null;
        $firstErrorMsg = '';
        $firstErrorCode = null;
        $attemptedIds = [];

        // 1. If a candidate account ID is saved, try it directly first (fast path when it's already a 1784... IG User ID)
        if ($accountId !== '' && strtolower($accountId) !== 'me') {
            $attemptedIds[] = $accountId;
            $directRes = Http::withoutVerifying()->timeout(15)->get("https://graph.facebook.com/v19.0/{$accountId}/media", $params);
            if ($directRes->successful()) {
                $res = $directRes;
            } else {
                $errJson = $directRes->json() ?? [];
                $firstErrorMsg = (string) ($errJson['error']['message'] ?? ('Instagram API HTTP ' . $directRes->status()));
                $firstErrorCode = $errJson['error']['code'] ?? null;
            }
        }

        // 2. If saved ID wasn't an IGUser node (e.g. OAuth saved a Facebook User ID, Page ID, or empty), discover linked IG Business ID
        if ($res === null) {
            $resolvedIgId = $this->resolveInstagramBusinessAccountId($accessToken, $accountId, $fbPageHintId);
            if ($resolvedIgId !== '' && !in_array($resolvedIgId, $attemptedIds, true)) {
                $attemptedIds[] = $resolvedIgId;
                $resolvedRes = Http::withoutVerifying()->timeout(15)->get("https://graph.facebook.com/v19.0/{$resolvedIgId}/media", $params);
                if ($resolvedRes->successful()) {
                    $res = $resolvedRes;
                } else {
                    $errJson = $resolvedRes->json() ?? [];
                    $firstErrorMsg = (string) ($errJson['error']['message'] ?? $firstErrorMsg);
                    $firstErrorCode = $errJson['error']['code'] ?? $firstErrorCode;
                }
            }
        }

        // 3. Fallback to Instagram API with Instagram Login host (always /me/media)
        if ($res === null) {
            $igHostRes = Http::withoutVerifying()->timeout(15)->get('https://graph.instagram.com/v19.0/me/media', $params);
            if ($igHostRes->successful()) {
                $res = $igHostRes;
            } else {
                $igErrJson = $igHostRes->json() ?? [];
                $fallbackMsg = (string) ($igErrJson['error']['message'] ?? '');

                if ($firstErrorCode === 100 || str_contains(strtolower($firstErrorMsg), 'nonexisting field (media)')) {
                    $savedHint = $accountId !== '' ? " (saved Account ID '{$accountId}' appears to be a Facebook User/Page ID rather than a 1784... IG Business Account ID)" : '';
                    $apiError = "Meta Graph API could not find an Instagram Business Account ID{$savedHint}. Ensure your Instagram Business Account is linked to your Facebook Page with pages_show_list / instagram_basic permissions, or enter the 1784... IG Business Account ID in Post Scheduler > Settings > Instagram Business.";
                } else {
                    $apiError = $firstErrorMsg !== '' ? $firstErrorMsg : ($fallbackMsg !== '' ? $fallbackMsg : 'Unable to fetch media from Instagram Graph API.');
                }
                return collect();
            }
        }

        $items = collect();
        foreach ($res->json()['data'] ?? [] as $media) {
            $id = (string) ($media['id'] ?? '');
            if ($id === '') {
                continue;
            }
            $likes = (int) ($media['like_count'] ?? 0);
            $comments = (int) ($media['comments_count'] ?? 0);
            $shares = 0;
            $saves = 0;
            $reach = 0;
            $impressions = 0;
            $engagements = $likes + $comments;
            $caption = trim((string) ($media['caption'] ?? ''));

            $items->push($this->buildNormalizedSocialItem([
                'source'            => 'live_api',
                'id'                => $id,
                'topic'             => $caption !== '' ? Str::limit(preg_replace('/\s+/', ' ', $caption), 100) : ('Instagram ' . ucfirst(strtolower((string) ($media['media_type'] ?? 'Post')))),
                'platform_key'      => 'instagram',
                'platform_label'    => 'Instagram',
                'category'          => (string) ($media['media_type'] ?? 'Post'),
                'status'            => 'published',
                'hashtags'          => $this->extractHashtagsString($caption),
                'external_post_id'  => $id,
                'external_post_url' => (string) ($media['permalink'] ?? ''),
                'post_date'         => !empty($media['timestamp']) ? Carbon::parse($media['timestamp']) : null,
                'impressions'       => $impressions,
                'reach'             => $reach,
                'likes'             => $likes,
                'comments'          => $comments,
                'shares'            => $shares,
                'saves'             => $saves,
                'engagements'       => $engagements,
                'clicks'            => 0,
                'video_views'       => 0,
            ]));
        }

        return $items;
    }

    /**
     * Fetch Facebook Page posts & engagement counts via Meta Graph API.
     */
    protected function fetchLiveFacebookPosts(string $accessToken, string $accountId, array $filters, ?string &$apiError = null)
    {
        $pageId = $accountId !== '' ? $accountId : 'me';
        $pageToken = $accessToken;

        $accRes = Http::withoutVerifying()->timeout(12)->get('https://graph.facebook.com/v19.0/me/accounts', [
            'fields'       => 'id,name,access_token',
            'access_token' => $accessToken,
        ]);
        if ($accRes->successful()) {
            $pages = $accRes->json()['data'] ?? [];
            $matchedPage = null;
            foreach ($pages as $pg) {
                if (($pageId === 'me' || (string) ($pg['id'] ?? '') === $pageId) && !empty($pg['access_token'])) {
                    $matchedPage = $pg;
                    break;
                }
            }
            // If saved account_id was actually a personal Facebook User ID from /me OAuth rather than a Page ID, use primary managed Page
            if (!$matchedPage && !empty($pages[0]['id'])) {
                $matchedPage = $pages[0];
            }
            if ($matchedPage) {
                $pageId = (string) ($matchedPage['id'] ?? $pageId);
                if (!empty($matchedPage['access_token'])) {
                    $pageToken = (string) $matchedPage['access_token'];
                }
            }
        } elseif ($pageId !== 'me') {
            $pageMetaRes = Http::withoutVerifying()->timeout(10)->get("https://graph.facebook.com/v19.0/{$pageId}", [
                'fields'       => 'id,name,access_token',
                'access_token' => $accessToken,
            ]);
            if ($pageMetaRes->successful() && !empty($pageMetaRes->json()['access_token'])) {
                $pageToken = (string) $pageMetaRes->json()['access_token'];
            }
        }

        $baseParams = [
            'fields'       => 'id,message,story,created_time,permalink_url,shares,likes.summary(true),comments.summary(true)',
            'limit'        => 50,
            'access_token' => $pageToken,
        ];
        $datedParams = $baseParams;
        $hasDateWindow = !empty($filters['date_from']) || !empty($filters['date_to']);
        if (!empty($filters['date_from'])) {
            $datedParams['since'] = Carbon::parse($filters['date_from'] . ' 00:00:00')->timestamp;
        }
        if (!empty($filters['date_to'])) {
            $datedParams['until'] = Carbon::parse($filters['date_to'] . ' 23:59:59')->timestamp;
        }

        $res = Http::withoutVerifying()->timeout(15)->get("https://graph.facebook.com/v19.0/{$pageId}/posts", $datedParams);
        if (!$res->successful()) {
            $apiError = $res->json()['error']['message'] ?? ('Facebook API HTTP ' . $res->status());
            return collect();
        }

        $rows = $res->json()['data'] ?? [];
        // Try /feed edge if /posts returned empty (captures shared links, reels, and timeline posts)
        if (empty($rows)) {
            $feedRes = Http::withoutVerifying()->timeout(15)->get("https://graph.facebook.com/v19.0/{$pageId}/feed", $datedParams);
            if ($feedRes->successful() && !empty($feedRes->json()['data'])) {
                $rows = $feedRes->json()['data'];
            }
        }

        // If date-filtered query returned 0 rows, peek latest posts without since/until so diagnostics report true latest post date
        if (empty($rows) && $hasDateWindow) {
            $peekParams = $baseParams;
            $peekParams['limit'] = 15;
            $peekRes = Http::withoutVerifying()->timeout(12)->get("https://graph.facebook.com/v19.0/{$pageId}/posts", $peekParams);
            if ($peekRes->successful() && !empty($peekRes->json()['data'])) {
                $rows = $peekRes->json()['data'];
            } else {
                $peekFeed = Http::withoutVerifying()->timeout(12)->get("https://graph.facebook.com/v19.0/{$pageId}/feed", $peekParams);
                if ($peekFeed->successful() && !empty($peekFeed->json()['data'])) {
                    $rows = $peekFeed->json()['data'];
                }
            }
        }

        $items = collect();
        foreach ($rows as $post) {
            $id = (string) ($post['id'] ?? '');
            if ($id === '') {
                continue;
            }
            $likes = (int) ($post['likes']['summary']['total_count'] ?? 0);
            $comments = (int) ($post['comments']['summary']['total_count'] ?? 0);
            $shares = (int) ($post['shares']['count'] ?? 0);
            $msg = trim((string) ($post['message'] ?? ($post['story'] ?? '')));

            $items->push($this->buildNormalizedSocialItem([
                'source'            => 'live_api',
                'id'                => $id,
                'topic'             => $msg !== '' ? Str::limit(preg_replace('/\s+/', ' ', $msg), 100) : 'Facebook Page Post',
                'platform_key'      => 'facebook',
                'platform_label'    => 'Facebook',
                'category'          => 'Page Post',
                'status'            => 'published',
                'hashtags'          => $this->extractHashtagsString($msg),
                'external_post_id'  => $id,
                'external_post_url' => (string) ($post['permalink_url'] ?? ''),
                'post_date'         => !empty($post['created_time']) ? Carbon::parse($post['created_time']) : null,
                'likes'             => $likes,
                'comments'          => $comments,
                'shares'            => $shares,
                'engagements'       => $likes + $comments + $shares,
            ]));
        }

        return $items;
    }

    /**
     * Fetch YouTube channel videos and statistics via YouTube Data API v3.
     */
    protected function fetchLiveYoutubeVideos(string $accessToken, string $accountId, array $filters, ?string &$apiError = null)
    {
        $searchParams = [
            'part'       => 'snippet',
            'type'       => 'video',
            'order'      => 'date',
            'maxResults' => 25,
        ];
        if ($accountId !== '') {
            $searchParams['channelId'] = $accountId;
        } else {
            $searchParams['forMine'] = 'true';
        }
        if (!empty($filters['date_from'])) {
            $searchParams['publishedAfter'] = Carbon::parse($filters['date_from'] . ' 00:00:00')->toRfc3339String();
        }
        if (!empty($filters['date_to'])) {
            $searchParams['publishedBefore'] = Carbon::parse($filters['date_to'] . ' 23:59:59')->toRfc3339String();
        }

        $searchRes = Http::withoutVerifying()->timeout(15)->withToken($accessToken)
            ->get('https://www.googleapis.com/youtube/v3/search', $searchParams);
        if (!$searchRes->successful()) {
            $apiError = $searchRes->json()['error']['message'] ?? ('YouTube API HTTP ' . $searchRes->status());
            return collect();
        }

        $videoIds = [];
        foreach ($searchRes->json()['items'] ?? [] as $row) {
            if (!empty($row['id']['videoId'])) {
                $videoIds[] = (string) $row['id']['videoId'];
            }
        }
        if (empty($videoIds)) {
            return collect();
        }

        $vidRes = Http::withoutVerifying()->timeout(15)->withToken($accessToken)
            ->get('https://www.googleapis.com/youtube/v3/videos', [
                'part' => 'statistics,snippet',
                'id'   => implode(',', array_slice($videoIds, 0, 25)),
            ]);
        if (!$vidRes->successful()) {
            $apiError = $vidRes->json()['error']['message'] ?? ('YouTube Videos HTTP ' . $vidRes->status());
            return collect();
        }

        $items = collect();
        foreach ($vidRes->json()['items'] ?? [] as $video) {
            $id = (string) ($video['id'] ?? '');
            if ($id === '') {
                continue;
            }
            $snippet = $video['snippet'] ?? [];
            $stats = $video['statistics'] ?? [];
            $views = (int) ($stats['viewCount'] ?? 0);
            $likes = (int) ($stats['likeCount'] ?? 0);
            $comments = (int) ($stats['commentCount'] ?? 0);
            $title = trim((string) ($snippet['title'] ?? 'YouTube Video'));

            $items->push($this->buildNormalizedSocialItem([
                'source'            => 'live_api',
                'id'                => $id,
                'topic'             => Str::limit($title, 100),
                'platform_key'      => 'youtube',
                'platform_label'    => 'YouTube',
                'category'          => 'Video',
                'status'            => 'published',
                'hashtags'          => $this->extractHashtagsString((string) ($snippet['description'] ?? '')),
                'external_post_id'  => $id,
                'external_post_url' => "https://www.youtube.com/watch?v={$id}",
                'post_date'         => !empty($snippet['publishedAt']) ? Carbon::parse($snippet['publishedAt']) : null,
                'impressions'       => $views,
                'reach'             => $views,
                'likes'             => $likes,
                'comments'          => $comments,
                'engagements'       => $likes + $comments,
                'video_views'       => $views,
            ]));
        }

        return $items;
    }

    /**
     * Fetch LinkedIn author posts via LinkedIn UGC Posts API.
     */
    protected function fetchLiveLinkedInPosts(string $accessToken, string $accountId, ?string &$apiError = null)
    {
        $authorUrn = $accountId;
        if ($authorUrn !== '' && !str_starts_with($authorUrn, 'urn:li:')) {
            $authorUrn = 'urn:li:organization:' . $authorUrn;
        }
        if ($authorUrn === '') {
            $meRes = Http::withoutVerifying()->timeout(12)->withToken($accessToken)->get('https://api.linkedin.com/v2/userinfo');
            $sub = $meRes->json()['sub'] ?? '';
            if ($sub !== '') {
                $authorUrn = 'urn:li:person:' . $sub;
            }
        }
        if ($authorUrn === '') {
            $apiError = 'LinkedIn Organization / Person URN is missing.';
            return collect();
        }

        $url = 'https://api.linkedin.com/v2/ugcPosts?q=authors&authors=List(' . rawurlencode($authorUrn) . ')&count=50';
        $res = Http::withoutVerifying()->timeout(15)->withToken($accessToken)
            ->withHeaders(['X-Restli-Protocol-Version' => '2.0.0'])
            ->get($url);

        if (!$res->successful()) {
            $apiError = $res->json()['message'] ?? ('LinkedIn API HTTP ' . $res->status());
            return collect();
        }

        $items = collect();
        foreach ($res->json()['elements'] ?? [] as $el) {
            $id = (string) ($el['id'] ?? '');
            if ($id === '') {
                continue;
            }
            $text = trim((string) ($el['specificContent']['com.linkedin.ugc.ShareContent']['shareCommentary']['text'] ?? ''));
            $createdMs = (int) ($el['created']['time'] ?? 0);

            $items->push($this->buildNormalizedSocialItem([
                'source'            => 'live_api',
                'id'                => $id,
                'topic'             => $text !== '' ? Str::limit(preg_replace('/\s+/', ' ', $text), 100) : 'LinkedIn Post',
                'platform_key'      => 'linkedin',
                'platform_label'    => 'LinkedIn',
                'category'          => 'LinkedIn Post',
                'status'            => 'published',
                'hashtags'          => $this->extractHashtagsString($text),
                'external_post_id'  => $id,
                'external_post_url' => 'https://www.linkedin.com/feed/update/' . $id . '/',
                'post_date'         => $createdMs > 0 ? Carbon::createFromTimestampMs($createdMs) : null,
            ]));
        }

        return $items;
    }

    /**
     * Fetch X (Twitter) tweets & public metrics via X API v2.
     */
    protected function fetchLiveTwitterPosts(string $accessToken, string $accountId, array $filters, ?string &$apiError = null)
    {
        $userId = is_numeric($accountId) ? $accountId : '';
        if ($userId === '') {
            $meRes = Http::withoutVerifying()->timeout(12)->withToken($accessToken)->get('https://api.twitter.com/2/users/me');
            if (!$meRes->successful()) {
                $apiError = $meRes->json()['detail'] ?? $meRes->json()['title'] ?? ('X API HTTP ' . $meRes->status());
                return collect();
            }
            $userId = (string) ($meRes->json()['data']['id'] ?? '');
        }
        if ($userId === '') {
            return collect();
        }

        $params = [
            'max_results'  => 50,
            'tweet.fields' => 'created_at,public_metrics',
        ];
        if (!empty($filters['date_from'])) {
            $params['start_time'] = Carbon::parse($filters['date_from'] . ' 00:00:00')->toIso8601ZuluString();
        }
        if (!empty($filters['date_to'])) {
            $params['end_time'] = Carbon::parse($filters['date_to'] . ' 23:59:59')->toIso8601ZuluString();
        }

        $res = Http::withoutVerifying()->timeout(15)->withToken($accessToken)
            ->get("https://api.twitter.com/2/users/{$userId}/tweets", $params);
        if (!$res->successful()) {
            $apiError = $res->json()['detail'] ?? $res->json()['title'] ?? ('X API HTTP ' . $res->status());
            return collect();
        }

        $items = collect();
        foreach ($res->json()['data'] ?? [] as $tweet) {
            $id = (string) ($tweet['id'] ?? '');
            if ($id === '') {
                continue;
            }
            $metrics = $tweet['public_metrics'] ?? [];
            $likes = (int) ($metrics['like_count'] ?? 0);
            $comments = (int) ($metrics['reply_count'] ?? 0);
            $shares = (int) ($metrics['retweet_count'] ?? 0) + (int) ($metrics['quote_count'] ?? 0);
            $saves = (int) ($metrics['bookmark_count'] ?? 0);
            $impressions = (int) ($metrics['impression_count'] ?? 0);
            $text = trim((string) ($tweet['text'] ?? ''));

            $items->push($this->buildNormalizedSocialItem([
                'source'            => 'live_api',
                'id'                => $id,
                'topic'             => $text !== '' ? Str::limit(preg_replace('/\s+/', ' ', $text), 100) : 'X Post',
                'platform_key'      => 'twitter',
                'platform_label'    => 'Twitter',
                'category'          => 'Tweet',
                'status'            => 'published',
                'hashtags'          => $this->extractHashtagsString($text),
                'external_post_id'  => $id,
                'external_post_url' => "https://twitter.com/i/web/status/{$id}",
                'post_date'         => !empty($tweet['created_at']) ? Carbon::parse($tweet['created_at']) : null,
                'impressions'       => $impressions,
                'reach'             => $impressions,
                'likes'             => $likes,
                'comments'          => $comments,
                'shares'            => $shares,
                'saves'             => $saves,
                'engagements'       => $likes + $comments + $shares + $saves,
                'clicks'            => (int) ($metrics['url_link_clicks'] ?? 0),
            ]));
        }

        return $items;
    }

    /**
     * Fetch Pinterest Business pins via Pinterest API v5.
     */
    protected function fetchLivePinterestPins(string $accessToken, ?string &$apiError = null)
    {
        $res = Http::withoutVerifying()->timeout(15)->withToken($accessToken)
            ->get('https://api.pinterest.com/v5/pins', ['page_size' => 50]);
        if (!$res->successful()) {
            $apiError = $res->json()['message'] ?? ('Pinterest API HTTP ' . $res->status());
            return collect();
        }

        $items = collect();
        foreach ($res->json()['items'] ?? [] as $pin) {
            $id = (string) ($pin['id'] ?? '');
            if ($id === '') {
                continue;
            }
            $title = trim((string) ($pin['title'] ?? ($pin['description'] ?? 'Pinterest Pin')));
            $metrics = is_array($pin['pin_metrics']['lifetime_metrics'] ?? null) ? $pin['pin_metrics']['lifetime_metrics'] : [];
            $impressions = (int) ($metrics['impression'] ?? 0);
            $saves = (int) ($metrics['save'] ?? 0);
            $clicks = (int) ($metrics['outbound_click'] ?? ($metrics['pin_click'] ?? 0));

            $items->push($this->buildNormalizedSocialItem([
                'source'            => 'live_api',
                'id'                => $id,
                'topic'             => Str::limit(preg_replace('/\s+/', ' ', $title), 100),
                'platform_key'      => 'pinterest',
                'platform_label'    => 'Pinterest',
                'category'          => 'Pin',
                'status'            => 'published',
                'external_post_id'  => $id,
                'external_post_url' => (string) ($pin['link'] ?: "https://www.pinterest.com/pin/{$id}/"),
                'post_date'         => !empty($pin['created_at']) ? Carbon::parse($pin['created_at']) : null,
                'impressions'       => $impressions,
                'reach'             => $impressions,
                'saves'             => $saves,
                'engagements'       => $saves,
                'clicks'            => $clicks,
            ]));
        }

        return $items;
    }

    /**
     * Fetch Google Business Profile local posts via GMB v4 API when location resource is configured.
     */
    protected function fetchLiveGmbPosts(string $accessToken, string $accountId, ?string &$apiError = null)
    {
        if ($accountId === '' || !str_contains($accountId, 'locations/')) {
            return collect();
        }
        $path = ltrim($accountId, '/');
        $res = Http::withoutVerifying()->timeout(15)->withToken($accessToken)
            ->get("https://mybusiness.googleapis.com/v4/{$path}/localPosts", ['pageSize' => 50]);
        if (!$res->successful()) {
            $apiError = $res->json()['error']['message'] ?? ('GMB API HTTP ' . $res->status());
            return collect();
        }

        $items = collect();
        foreach ($res->json()['localPosts'] ?? [] as $post) {
            $name = (string) ($post['name'] ?? '');
            $id = basename($name) ?: md5(json_encode($post));
            $summary = trim((string) ($post['summary'] ?? 'GMB Local Post'));

            $items->push($this->buildNormalizedSocialItem([
                'source'            => 'live_api',
                'id'                => $id,
                'topic'             => Str::limit(preg_replace('/\s+/', ' ', $summary), 100),
                'platform_key'      => 'gmb',
                'platform_label'    => 'Google Business',
                'category'          => (string) ($post['topicType'] ?? 'STANDARD'),
                'status'            => 'published',
                'external_post_id'  => $name,
                'external_post_url' => (string) ($post['searchUrl'] ?? ''),
                'post_date'         => !empty($post['createTime']) ? Carbon::parse($post['createTime']) : null,
            ]));
        }

        return $items;
    }

    /**
     * Normalize a live API or database post array into the shared analysis item structure.
     */
    protected function buildNormalizedSocialItem(array $attrs): object
    {
        $impressions = (int) ($attrs['impressions'] ?? 0);
        $engagements = (int) ($attrs['engagements'] ?? 0);
        $clicks = (int) ($attrs['clicks'] ?? 0);

        return (object) [
            'source'            => (string) ($attrs['source'] ?? 'live_api'),
            'id'                => $attrs['id'] ?? '',
            'uuid'              => $attrs['uuid'] ?? null,
            'topic'             => (string) ($attrs['topic'] ?? 'Untitled Post'),
            'platform_key'      => (string) ($attrs['platform_key'] ?? 'general'),
            'platform_label'    => (string) ($attrs['platform_label'] ?? 'Social'),
            'category'          => (string) ($attrs['category'] ?? 'Uncategorized'),
            'status'            => (string) ($attrs['status'] ?? 'published'),
            'primary_keyword'   => (string) ($attrs['primary_keyword'] ?? ''),
            'secondary_keyword' => (string) ($attrs['secondary_keyword'] ?? ''),
            'hashtags'          => (string) ($attrs['hashtags'] ?? ''),
            'target_url'        => (string) ($attrs['target_url'] ?? ''),
            'external_post_id'  => (string) ($attrs['external_post_id'] ?? ''),
            'external_post_url' => (string) ($attrs['external_post_url'] ?? ''),
            'post_date'         => $attrs['post_date'] ?? null,
            'impressions'       => $impressions,
            'reach'             => (int) ($attrs['reach'] ?? 0),
            'likes'             => (int) ($attrs['likes'] ?? 0),
            'comments'          => (int) ($attrs['comments'] ?? 0),
            'shares'            => (int) ($attrs['shares'] ?? 0),
            'saves'             => (int) ($attrs['saves'] ?? 0),
            'clicks'            => $clicks,
            'video_views'       => (int) ($attrs['video_views'] ?? 0),
            'engagements'       => $engagements,
            'engagement_rate'   => $impressions > 0 ? round(($engagements / $impressions) * 100, 2) : 0.0,
            'ctr'               => $impressions > 0 ? round(($clicks / $impressions) * 100, 2) : 0.0,
            'last_synced_at'    => now()->toDateTimeString(),
            'edit_url'          => (string) ($attrs['edit_url'] ?? ''),
        ];
    }

    /**
     * Extract hashtag tokens from caption text into a single space-delimited string.
     */
    protected function extractHashtagsString(string $text): string
    {
        if ($text !== '' && preg_match_all('/#[\p{L}\p{N}_]+/u', $text, $m)) {
            return implode(' ', array_slice(array_unique($m[0]), 0, 12));
        }
        return '';
    }

    /**
     * Merge local DB posts and live API posts without duplicating matching external posts.
     */
    protected function mergeLocalAndLiveSocialPosts($localItems, $liveItems)
    {
        if ($liveItems->isEmpty()) {
            return $localItems;
        }
        if ($localItems->isEmpty()) {
            return $liveItems->values();
        }

        $merged = collect();
        $liveByExtId = [];
        $liveByExtUrl = [];
        foreach ($liveItems as $live) {
            if (!empty($live->external_post_id)) {
                $liveByExtId[$live->external_post_id] = $live;
            }
            if (!empty($live->external_post_url)) {
                $liveByExtUrl[$live->external_post_url] = $live;
            }
        }

        $matchedLiveKeys = [];
        foreach ($localItems as $local) {
            $match = null;
            if (!empty($local->external_post_id) && isset($liveByExtId[$local->external_post_id])) {
                $match = $liveByExtId[$local->external_post_id];
            } elseif (!empty($local->external_post_url) && isset($liveByExtUrl[$local->external_post_url])) {
                $match = $liveByExtUrl[$local->external_post_url];
            }

            if ($match) {
                $matchedLiveKeys[$match->external_post_id ?: $match->external_post_url] = true;
                // Prefer higher / fresher live metrics when local metrics are missing or stale
                foreach (['impressions', 'reach', 'likes', 'comments', 'shares', 'saves', 'clicks', 'video_views', 'engagements'] as $metric) {
                    if (($match->{$metric} ?? 0) > ($local->{$metric} ?? 0)) {
                        $local->{$metric} = $match->{$metric};
                    }
                }
                $local->engagement_rate = $local->impressions > 0 ? round(($local->engagements / $local->impressions) * 100, 2) : 0.0;
                $local->ctr = $local->impressions > 0 ? round(($local->clicks / $local->impressions) * 100, 2) : 0.0;
            }
            $merged->push($local);
        }

        foreach ($liveItems as $live) {
            $key = $live->external_post_id ?: $live->external_post_url;
            if ($key !== '' && isset($matchedLiveKeys[$key])) {
                continue;
            }
            $merged->push($live);
        }

        return $merged->values();
    }

    /**
     * Provide an actionable error explaining why no posts were found for the current filter selection.
     */
    protected function buildNoPostsFoundDiagnosticMessage(
        string $platformKey,
        string $platformName,
        string $dateRangeLabel,
        array $filters,
        array $account,
        ?string $liveApiError,
        int $liveUnfilteredCount = 0,
        ?string $liveLatestPostDate = null
    ): string {
        if (!empty($liveApiError)) {
            return "Could not fetch {$platformName} posts from API ({$liveApiError}), and no local {$platformName} posts matched {$dateRangeLabel}.";
        }

        $hints = [];

        // Check if this platform has local posts outside the active date/category filter
        $platformAnyDateQuery = PostScheduler::query();
        $this->applySchedulerPlatformScope($platformAnyDateQuery, $platformKey);
        $anyCount = $platformKey === 'gmb'
            ? (Schema::hasTable('posts') ? Post::count() : 0)
            : $platformAnyDateQuery->count();

        if ($liveUnfilteredCount > 0) {
            $latestNote = $liveLatestPostDate ? " (latest live post: {$liveLatestPostDate})" : '';
            $hints[] = "fetched {$liveUnfilteredCount} live {$platformName} post(s) outside {$dateRangeLabel}{$latestNote} — click 'All Time' or adjust From/To Date";
        }

        if ($anyCount > 0) {
            $hints[] = "{$anyCount} local {$platformName} post(s) exist outside the active filters — try clicking 'All Time' or widening the date range";
        } elseif ($liveUnfilteredCount === 0) {
            if (empty($account['is_connected'])) {
                $hints[] = "{$platformName} is not connected under Social Accounts yet (connecting it lets Fetch pull live posts directly)";
            } else {
                $hints[] = "your connected {$platformName} account returned 0 posts in {$dateRangeLabel} (verify Page Admin access & {$platformName} read permissions if posts exist)";
            }
        }

        return "No {$platformName} posts match {$dateRangeLabel}. " . ucfirst(implode('; ', $hints)) . '.';
    }

    /**
     * Format an explicit human-readable date range label from resolved analysis filters.
     */
    protected function formatAnalysisDateRangeLabel(array $filters): string
    {
        if (!empty($filters['date_from']) && !empty($filters['date_to'])) {
            return "{$filters['date_from']} to {$filters['date_to']}";
        }
        if (!empty($filters['date_from'])) {
            return "From {$filters['date_from']}";
        }
        if (!empty($filters['date_to'])) {
            return "Up to {$filters['date_to']}";
        }

        return match ($filters['range'] ?? 'all') {
            '7d'    => 'Last 7 Days',
            '30d'   => 'Last 30 Days',
            '90d'   => 'Last 90 Days',
            default => 'All Time',
        };
    }

    /**
     * Build prompt asking connected AI model to rank top performing posts inside the filtered date range.
     */
    protected function buildAiTopPostsPrompt(
        array $filters,
        string $platformName,
        string $dateRangeLabel,
        array $candidatesByKey
    ): string {
        $rows = [];
        foreach ($candidatesByKey as $key => $item) {
            $rows[] = [
                'post_key'        => $key,
                'topic'           => Str::limit((string) $item->topic, 140),
                'category'        => $item->category,
                'status'          => $item->status,
                'post_date'       => $item->post_date ? $item->post_date->format('Y-m-d H:i') : 'Unscheduled',
                'impressions'     => $item->impressions,
                'reach'           => $item->reach,
                'likes'           => $item->likes,
                'comments'        => $item->comments,
                'shares'          => $item->shares,
                'saves'           => $item->saves,
                'engagements'     => $item->engagements,
                'engagement_rate' => $item->engagement_rate,
                'clicks'          => $item->clicks,
                'ctr'             => $item->ctr,
                'video_views'     => $item->video_views,
                'primary_keyword' => $item->primary_keyword,
                'hashtags'        => Str::limit((string) $item->hashtags, 80),
            ];
        }

        $postsJson = json_encode($rows, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $categoryFilter = $filters['category'] !== '' ? $filters['category'] : 'All Categories';
        $statusFilter = $filters['status'] !== '' ? ucfirst($filters['status']) : 'All';
        $candidateCount = count($candidatesByKey);
        $pickCount = min(5, $candidateCount);

        return <<<PROMPT
You are a senior social media performance analyst for ICA Edu Skills (job-guarantee career courses in Accounts, Finance, Tally Prime, GST, SAP FICO, and Banking targeting B.Com graduates, job seekers, and franchise inquiries across India).

ACTIVE FILTER CONTEXT:
- Social Platform: {$platformName}
- Date Range: {$dateRangeLabel}
- Category Filter: {$categoryFilter}
- Status Filter: {$statusFilter}
- Candidate Posts Evaluated: {$candidateCount}

EVALUATION GOAL:
Analyze the posts below from this exact date range and decide the TOP {$pickCount} performing posts. Weigh:
1. Business & lead value (CTR %, Link Clicks, Saves/Shares, Conversion-oriented topics like admissions/placements/batches).
2. Engagement efficiency (Engagement Rate %, Likes + Comments + Shares + Saves relative to Impressions & Reach).
3. Overall visibility (Impressions, Reach, Video Views) and publishing readiness.

CANDIDATE POSTS (JSON):
{$postsJson}

INSTRUCTIONS:
- Pick ONLY from the exact `post_key` values listed above. Never invent or alter a `post_key`.
- Rank the best {$pickCount} post(s) from rank 1 (strongest) downwards.
- Return ONLY valid JSON matching this exact schema (no markdown commentary outside JSON):
{
  "analysis_summary": "2-3 crisp sentences summarizing the standout winners and metric patterns in this date range.",
  "top_posts": [
    {
      "post_key": "exact post_key from input",
      "rank": 1,
      "score": 92,
      "verdict_badge": "Short 2-4 word highlight e.g. Highest CTR Winner / Lead Magnet / High Engagement",
      "ai_reason": "1-2 concise sentences citing exact metrics and why this post performed best."
    }
  ]
}
PROMPT;
    }

    /**
     * Decode AI top-performing-post decisions and hydrate full post details strictly from candidate records.
     */
    protected function parseAiTopPostsResponse(string $rawText, array $candidatesByKey): array
    {
        $decoded = $this->decodeAiJsonPayload($rawText);
        if (!is_array($decoded) || empty($decoded['top_posts']) || !is_array($decoded['top_posts'])) {
            throw new \RuntimeException('AI returned an unexpected format while selecting top performing posts. Please try again.');
        }

        $selected = [];
        $seenKeys = [];

        foreach ($decoded['top_posts'] as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $key = trim((string) ($entry['post_key'] ?? ''));
            if ($key === '' || !isset($candidatesByKey[$key]) || isset($seenKeys[$key])) {
                continue;
            }
            $seenKeys[$key] = true;
            $item = $candidatesByKey[$key];

            $rawUrl = trim((string) ($item->external_post_url ?? ''));
            $safeUrl = '';
            if ($rawUrl !== '' && filter_var($rawUrl, FILTER_VALIDATE_URL)) {
                $scheme = strtolower((string) parse_url($rawUrl, PHP_URL_SCHEME));
                if (in_array($scheme, ['http', 'https'], true)) {
                    $safeUrl = $rawUrl;
                }
            }

            $score = (int) ($entry['score'] ?? 0);
            if ($score < 1 || $score > 100) {
                $score = max(1, min(100, $score));
            }

            $selected[] = [
                'rank'                => count($selected) + 1,
                'post_key'            => $key,
                'score'               => $score,
                'verdict_badge'       => trim((string) ($entry['verdict_badge'] ?? 'AI Top Pick')),
                'ai_reason'           => trim((string) ($entry['ai_reason'] ?? '')),
                'topic'               => $item->topic,
                'platform_label'      => $item->platform_label,
                'category'            => $item->category,
                'status'              => $item->status,
                'post_date_formatted' => $item->post_date ? $item->post_date->format('d M Y, H:i') : 'Unscheduled',
                'impressions'         => $item->impressions,
                'reach'               => $item->reach,
                'likes'               => $item->likes,
                'comments'            => $item->comments,
                'shares'              => $item->shares,
                'saves'               => $item->saves,
                'engagements'         => $item->engagements,
                'engagement_rate'     => $item->engagement_rate,
                'clicks'              => $item->clicks,
                'ctr'                 => $item->ctr,
                'video_views'         => $item->video_views,
                'external_post_url'   => $safeUrl,
                'edit_url'            => $item->edit_url ?? '',
            ];

            if (count($selected) >= 5) {
                break;
            }
        }

        if (empty($selected)) {
            throw new \RuntimeException('AI could not match any valid posts from the filtered date range. Please try again.');
        }

        return [
            'analysis_summary' => trim((string) ($decoded['analysis_summary'] ?? '')),
            'top_posts'        => $selected,
        ];
    }

    /**
     * Strip optional Markdown fences and decode a JSON object from an AI completion string.
     */
    protected function decodeAiJsonPayload(string $rawText): ?array
    {
        $clean = trim($rawText);
        if (preg_match('/```(?:json)?\s*([\s\S]*?)\s*```/i', $clean, $matches)) {
            $clean = trim($matches[1]);
        }

        $decoded = json_decode($clean, true);
        if (!is_array($decoded)) {
            $start = strpos($clean, '{');
            $end = strrpos($clean, '}');
            if ($start !== false && $end !== false && $end > $start) {
                $decoded = json_decode(substr($clean, $start, $end - $start + 1), true);
            }
        }

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Retrieve normalized social account config from settings and token storage.
     */
    protected function getSocialAccountConfig(string $platform): array
    {
        $stored = $this->getJsonSetting("social_account_{$platform}", []);

        if ($platform === 'gmb') {
            $gmbClientId = get_theme_setting('google_review_client_id');
            $gmbSecret = get_theme_setting('google_review_client_secret');
            if ($gmbClientId && $gmbClientId !== 'null') {
                $stored['client_id'] = $gmbClientId;
            }
            if ($gmbSecret && $gmbSecret !== 'null') {
                $stored['client_secret'] = $gmbSecret;
            }

            $tokenPath = storage_path('app/google_token.json');
            if (file_exists($tokenPath)) {
                $tokenData = json_decode((string) file_get_contents($tokenPath), true);
                if (!empty($tokenData['access_token'])) {
                    $stored['access_token'] = $tokenData['access_token'];
                    $stored['connected_at'] = $stored['connected_at'] ?? date('Y-m-d H:i:s', filemtime($tokenPath));
                    if (!empty($tokenData['created']) && !empty($tokenData['expires_in']) && empty($tokenData['refresh_token'])) {
                        $stored['expires_at'] = date('Y-m-d H:i:s', (int) $tokenData['created'] + (int) $tokenData['expires_in']);
                    }
                }
            } elseif (session()->has('google_access_token')) {
                $sessionTok = session('google_access_token');
                $tok = is_array($sessionTok) ? ($sessionTok['access_token'] ?? '') : (string) $sessionTok;
                if ($tok !== '') {
                    $stored['access_token'] = $tok;
                }
            }
        }

        $hasToken = !empty($stored['access_token']);
        $isExpired = false;
        if ($hasToken && !empty($stored['expires_at'])) {
            try {
                $isExpired = Carbon::parse($stored['expires_at'])->isPast() && empty($stored['refresh_token']);
            } catch (\Exception $e) {
                $isExpired = false;
            }
        }

        $hasAnyCredential = !empty($stored['client_id'])
            || !empty($stored['client_secret'])
            || !empty($stored['account_id'])
            || !empty($stored['account_name'])
            || !empty($stored['profile_url'])
            || $hasToken;

        $defaultScopes = self::SOCIAL_PLATFORMS[$platform]['scopes'] ?? '';

        return [
            'client_id'      => $stored['client_id'] ?? '',
            'client_secret'  => $stored['client_secret'] ?? '',
            'has_secret'     => !empty($stored['client_secret']),
            'account_id'     => $stored['account_id'] ?? '',
            'account_name'   => $stored['account_name'] ?? '',
            'profile_url'    => $stored['profile_url'] ?? '',
            'scopes'         => !empty($stored['scopes']) ? $stored['scopes'] : $defaultScopes,
            'default_scopes' => $defaultScopes,
            'access_token'   => $stored['access_token'] ?? '',
            'has_token'      => $hasToken,
            'is_connected'   => $hasToken && !$isExpired,
            'is_expired'     => $isExpired,
            'is_configured'  => $hasAnyCredential,
            'auto_publish'   => (bool) ($stored['auto_publish'] ?? true),
            'sync_analytics' => (bool) ($stored['sync_analytics'] ?? true),
            'connected_at'   => $stored['connected_at'] ?? null,
            'updated_at'     => $stored['updated_at'] ?? null,
            'expires_at'     => $stored['expires_at'] ?? null,
        ];
    }

    /**
     * Attempt to resolve the linked Instagram Business Account ID from a Page ID, Facebook Page list, or Meta Businesses.
     */
    protected function resolveInstagramBusinessAccountId(string $accessToken, string $savedAccountId = '', string $fbPageHintId = ''): string
    {
        // A. Check if the saved account ID or Facebook Page hint ID is a Facebook Page holding instagram_business_account
        $candidatePageIds = array_values(array_unique(array_filter([
            trim($savedAccountId),
            trim($fbPageHintId),
        ], fn ($v) => $v !== '' && strtolower($v) !== 'me')));

        foreach ($candidatePageIds as $pageId) {
            $pageRes = Http::withoutVerifying()->timeout(12)->get("https://graph.facebook.com/v19.0/{$pageId}", [
                'fields'       => 'instagram_business_account{id,username},connected_instagram_account{id,username}',
                'access_token' => $accessToken,
            ]);
            if ($pageRes->successful()) {
                $d = $pageRes->json() ?? [];
                $igId = (string) ($d['instagram_business_account']['id'] ?? ($d['connected_instagram_account']['id'] ?? ''));
                if ($igId !== '') {
                    return $igId;
                }
            }
        }

        // B. Inspect Pages managed by the authorized Meta user via me/accounts
        $accRes = Http::withoutVerifying()->timeout(12)->get('https://graph.facebook.com/v19.0/me/accounts', [
            'fields'       => 'id,name,instagram_business_account{id,username},connected_instagram_account{id,username}',
            'access_token' => $accessToken,
        ]);
        if ($accRes->successful()) {
            foreach ($accRes->json()['data'] ?? [] as $page) {
                $igId = (string) ($page['instagram_business_account']['id'] ?? ($page['connected_instagram_account']['id'] ?? ''));
                if ($igId !== '') {
                    return $igId;
                }
            }
        }

        return '';
    }

    /**
     * Fetch basic account profile info using a platform access token.
     */
    protected function fetchSocialProfile(string $platform, string $accessToken): array
    {
        $meta = self::SOCIAL_PLATFORMS[$platform] ?? null;
        if (!$meta || empty($meta['profile_url'])) {
            return [];
        }

        try {
            if ($platform === 'instagram') {
                $accRes = Http::withoutVerifying()->timeout(12)->get('https://graph.facebook.com/v19.0/me/accounts', [
                    'fields'       => 'id,name,instagram_business_account{id,username},connected_instagram_account{id,username}',
                    'access_token' => $accessToken,
                ]);
                if ($accRes->successful()) {
                    foreach ($accRes->json()['data'] ?? [] as $page) {
                        $ig = $page['instagram_business_account'] ?? ($page['connected_instagram_account'] ?? null);
                        if (!empty($ig['id'])) {
                            return [
                                'id'   => (string) $ig['id'],
                                'name' => !empty($ig['username']) ? '@' . $ig['username'] : ($page['name'] ?? ''),
                            ];
                        }
                    }
                }

                // Try Instagram Graph API host if token uses Instagram User Login
                $igMeRes = Http::withoutVerifying()->timeout(12)->get('https://graph.instagram.com/v19.0/me', [
                    'fields'       => 'user_id,username',
                    'access_token' => $accessToken,
                ]);
                if ($igMeRes->successful()) {
                    $igMe = $igMeRes->json() ?? [];
                    if (!empty($igMe['user_id']) || !empty($igMe['id'])) {
                        return [
                            'id'   => (string) ($igMe['user_id'] ?? $igMe['id']),
                            'name' => !empty($igMe['username']) ? '@' . $igMe['username'] : '',
                        ];
                    }
                }
            }

            if ($platform === 'facebook') {
                $accRes = Http::withoutVerifying()->timeout(12)->get('https://graph.facebook.com/v19.0/me/accounts', [
                    'fields'       => 'id,name',
                    'access_token' => $accessToken,
                ]);
                if ($accRes->successful()) {
                    $firstPage = $accRes->json()['data'][0] ?? null;
                    if (!empty($firstPage['id'])) {
                        return [
                            'id'   => (string) $firstPage['id'],
                            'name' => (string) ($firstPage['name'] ?? ''),
                        ];
                    }
                }
            }

            $res = Http::withoutVerifying()
                ->timeout(12)
                ->withToken($accessToken)
                ->get($meta['profile_url']);

            $json = $res->json() ?? [];
            if (!$res->successful()) {
                return ['error' => $json['error']['message'] ?? $json['message'] ?? ('HTTP ' . $res->status())];
            }

            if ($platform === 'youtube') {
                $item = $json['items'][0] ?? [];
                return [
                    'id'   => $item['id'] ?? '',
                    'name' => $item['snippet']['title'] ?? '',
                ];
            }

            if ($platform === 'twitter') {
                $data = $json['data'] ?? [];
                return [
                    'id'   => $data['id'] ?? '',
                    'name' => $data['username'] ?? ($data['name'] ?? ''),
                ];
            }

            if ($platform === 'pinterest') {
                return [
                    'id'   => $json['username'] ?? '',
                    'name' => $json['business_name'] ?? ($json['username'] ?? ''),
                ];
            }

            return [
                'id'   => $json['id'] ?? ($json['sub'] ?? ''),
                'name' => $json['name'] ?? '',
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Attempt to fetch post-level insights from supported social APIs.
     */
    protected function fetchPlatformPostMetrics(string $platform, string $externalId, string $accessToken): array
    {
        try {
            if ($platform === 'facebook') {
                $res = Http::withoutVerifying()->timeout(12)->get("https://graph.facebook.com/v19.0/{$externalId}", [
                    'fields'       => 'likes.summary(true),comments.summary(true),shares',
                    'access_token' => $accessToken,
                ]);
                if ($res->successful()) {
                    $d = $res->json() ?? [];
                    return [
                        'likes'    => (int) ($d['likes']['summary']['total_count'] ?? 0),
                        'comments' => (int) ($d['comments']['summary']['total_count'] ?? 0),
                        'shares'   => (int) ($d['shares']['count'] ?? 0),
                    ];
                }
            } elseif ($platform === 'instagram') {
                $res = Http::withoutVerifying()->timeout(12)->get("https://graph.facebook.com/v19.0/{$externalId}", [
                    'fields'       => 'like_count,comments_count',
                    'access_token' => $accessToken,
                ]);
                if ($res->successful()) {
                    $d = $res->json() ?? [];
                    return [
                        'likes'    => (int) ($d['like_count'] ?? 0),
                        'comments' => (int) ($d['comments_count'] ?? 0),
                    ];
                }
            } elseif ($platform === 'youtube') {
                $res = Http::withoutVerifying()->timeout(12)->withToken($accessToken)
                    ->get('https://www.googleapis.com/youtube/v3/videos', [
                        'part' => 'statistics',
                        'id'   => $externalId,
                    ]);
                if ($res->successful()) {
                    $stats = $res->json()['items'][0]['statistics'] ?? [];
                    return [
                        'video_views' => (int) ($stats['viewCount'] ?? 0),
                        'impressions' => (int) ($stats['viewCount'] ?? 0),
                        'likes'       => (int) ($stats['likeCount'] ?? 0),
                        'comments'    => (int) ($stats['commentCount'] ?? 0),
                    ];
                }
            }
        } catch (\Exception $e) {
            Log::warning("Failed to fetch post metrics ({$platform}:{$externalId}): " . $e->getMessage());
        }

        return [];
    }

    /**
     * Resolve and normalize filters for the analysis dashboard (defaults to Instagram for fast loading).
     */
    protected function resolveAnalysisFilters(Request $request): array
    {
        $range = $request->input('range', 'all');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        if (!$request->filled('date_from') && !$request->filled('date_to') && in_array($range, ['7d', '30d', '90d'], true)) {
            $days = (int) rtrim($range, 'd');
            $dateFrom = Carbon::now()->subDays($days)->format('Y-m-d');
            $dateTo = Carbon::now()->format('Y-m-d');
        }

        $availablePlatforms = $this->getAvailablePlatformOptions();
        $platform = strtolower(trim((string) $request->input('platform', 'instagram')));
        if ($platform === '' || $platform === 'all' || !array_key_exists($platform, $availablePlatforms)) {
            $platform = 'instagram';
        }

        $category = trim((string) $request->input('category', ''));
        if (strtolower($category) === 'all') {
            $category = '';
        }

        return [
            'range'      => $range,
            'date_from'  => $dateFrom,
            'date_to'    => $dateTo,
            'platform'   => $platform,
            'category'   => $category,
            'status'     => strtolower((string) $request->input('status', 'all')),
            'search'     => trim((string) $request->input('search', '')),
            'source'     => strtolower((string) $request->input('source', 'all')),
            'sort_by'    => (string) $request->input('sort_by', 'post_date'),
            'sort_dir'   => strtolower((string) $request->input('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc',
        ];
    }

    /**
     * Collect and filter social post performance items strictly for the selected platform at the DB layer.
     */
    protected function collectUnifiedSocialPosts(array $filters)
    {
        $items = collect();
        $selectedPlatform = $filters['platform'];

        if ($filters['source'] === 'all' || $filters['source'] === 'scheduler') {
            $schedulerQuery = PostScheduler::query()->select([
                'id',
                'uuid',
                'topic',
                'type',
                'category',
                'url',
                'primary_keyword',
                'secondary_keyword',
                'hashtags',
                'schedule_date',
                'created_at',
                'status',
                'settings',
            ]);

            $this->applySchedulerPlatformScope($schedulerQuery, $selectedPlatform);

            if ($filters['category'] !== '') {
                $schedulerQuery->whereRaw('LOWER(category) = ?', [mb_strtolower($filters['category'])]);
            }
            if ($filters['status'] !== '' && $filters['status'] !== 'all') {
                $schedulerQuery->where('status', $filters['status']);
            }
            if (!empty($filters['date_from'])) {
                $schedulerQuery->whereRaw('COALESCE(schedule_date, created_at) >= ?', [$filters['date_from'] . ' 00:00:00']);
            }
            if (!empty($filters['date_to'])) {
                $schedulerQuery->whereRaw('COALESCE(schedule_date, created_at) <= ?', [$filters['date_to'] . ' 23:59:59']);
            }

            $schedulers = $schedulerQuery->get();
            foreach ($schedulers as $row) {
                $platformKey = $this->normalizePlatformKey($row->type);
                $platformLabel = self::SOCIAL_PLATFORMS[$platformKey]['short'] ?? ucfirst($row->type ?: 'General');
                $postDate = $row->schedule_date ?? $row->created_at;

                $settings = is_array($row->settings) ? $row->settings : [];
                $analytics = is_array($settings['analytics'] ?? null)
                    ? $settings['analytics']
                    : (is_array($settings['metrics'] ?? null) ? $settings['metrics'] : []);

                $impressions = (int) ($analytics['impressions'] ?? 0);
                $reach = (int) ($analytics['reach'] ?? 0);
                $likes = (int) ($analytics['likes'] ?? 0);
                $comments = (int) ($analytics['comments'] ?? 0);
                $shares = (int) ($analytics['shares'] ?? 0);
                $saves = (int) ($analytics['saves'] ?? 0);
                $clicks = (int) ($analytics['clicks'] ?? 0);
                $videoViews = (int) ($analytics['video_views'] ?? 0);
                $engagements = $likes + $comments + $shares + $saves;

                $items->push((object) [
                    'source'            => 'scheduler',
                    'id'                => $row->id,
                    'uuid'              => $row->uuid,
                    'topic'             => $row->topic ?: 'Untitled Post',
                    'platform_key'      => $platformKey,
                    'platform_label'    => $platformLabel,
                    'category'          => $row->category ?: 'Uncategorized',
                    'status'            => strtolower($row->status ?: 'pending'),
                    'primary_keyword'   => $row->primary_keyword ?? '',
                    'secondary_keyword' => $row->secondary_keyword ?? '',
                    'hashtags'          => $row->hashtags ?? '',
                    'target_url'        => $row->url ?? '',
                    'external_post_id'  => $analytics['external_post_id'] ?? '',
                    'external_post_url' => $analytics['external_post_url'] ?? '',
                    'post_date'         => $postDate ? Carbon::parse($postDate) : null,
                    'impressions'       => $impressions,
                    'reach'             => $reach,
                    'likes'             => $likes,
                    'comments'          => $comments,
                    'shares'            => $shares,
                    'saves'             => $saves,
                    'clicks'            => $clicks,
                    'video_views'       => $videoViews,
                    'engagements'       => $engagements,
                    'engagement_rate'   => $impressions > 0 ? round(($engagements / $impressions) * 100, 2) : 0.0,
                    'ctr'               => $impressions > 0 ? round(($clicks / $impressions) * 100, 2) : 0.0,
                    'last_synced_at'    => $analytics['last_synced_at'] ?? null,
                    'edit_url'          => route('admin-view-post-scheduler', $row->uuid),
                ]);
            }
        }

        if ($selectedPlatform === 'gmb' && ($filters['source'] === 'all' || $filters['source'] === 'gmb')) {
            $gmbQuery = Post::query()->select([
                'id',
                'uuid',
                'post_id',
                'google_post_id',
                'summary',
                'topic_type',
                'state',
                'status',
                'centre_title',
                'cta_action_type',
                'cta_url',
                'search_url',
                'create_time',
                'created_at',
                'update_time',
                'raw',
            ]);

            if ($filters['category'] !== '') {
                $gmbQuery->whereRaw('LOWER(topic_type) = ?', [mb_strtolower($filters['category'])]);
            }
            if (!empty($filters['date_from'])) {
                $gmbQuery->whereRaw('COALESCE(create_time, created_at) >= ?', [$filters['date_from'] . ' 00:00:00']);
            }
            if (!empty($filters['date_to'])) {
                $gmbQuery->whereRaw('COALESCE(create_time, created_at) <= ?', [$filters['date_to'] . ' 23:59:59']);
            }

            $gmbPosts = $gmbQuery->get();
            foreach ($gmbPosts as $gmb) {
                $raw = is_array($gmb->raw) ? $gmb->raw : [];
                $analytics = is_array($raw['analytics'] ?? null) ? $raw['analytics'] : [];
                $impressions = (int) ($analytics['impressions'] ?? ($raw['views'] ?? 0));
                $reach = (int) ($analytics['reach'] ?? $impressions);
                $clicks = (int) ($analytics['clicks'] ?? ($raw['actions'] ?? 0));
                $likes = (int) ($analytics['likes'] ?? 0);
                $comments = (int) ($analytics['comments'] ?? 0);
                $shares = (int) ($analytics['shares'] ?? 0);
                $saves = (int) ($analytics['saves'] ?? 0);
                $engagements = $likes + $comments + $shares + $saves;

                $gmbStatus = ($gmb->state === 'DRAFT' || (int) $gmb->status === 0) ? 'pending' : 'published';
                $postDate = $gmb->create_time ?? $gmb->created_at;

                $items->push((object) [
                    'source'            => 'gmb',
                    'id'                => $gmb->id,
                    'uuid'              => $gmb->uuid,
                    'topic'             => Str::limit(strip_tags((string) ($gmb->summary ?: $gmb->centre_title ?: 'GMB Post')), 85),
                    'platform_key'      => 'gmb',
                    'platform_label'    => 'Google Business',
                    'category'          => $gmb->topic_type ?: 'STANDARD',
                    'status'            => $gmbStatus,
                    'primary_keyword'   => $gmb->centre_title ?? '',
                    'secondary_keyword' => $gmb->cta_action_type ?? '',
                    'hashtags'          => '',
                    'target_url'        => $gmb->cta_url ?? '',
                    'external_post_id'  => $gmb->google_post_id ?? ($gmb->post_id ?? ''),
                    'external_post_url' => $gmb->search_url ?? '',
                    'post_date'         => $postDate ? Carbon::parse($postDate) : null,
                    'impressions'       => $impressions,
                    'reach'             => $reach,
                    'likes'             => $likes,
                    'comments'          => $comments,
                    'shares'            => $shares,
                    'saves'             => $saves,
                    'clicks'            => $clicks,
                    'video_views'       => 0,
                    'engagements'       => $engagements,
                    'engagement_rate'   => $impressions > 0 ? round(($engagements / $impressions) * 100, 2) : 0.0,
                    'ctr'               => $impressions > 0 ? round(($clicks / $impressions) * 100, 2) : 0.0,
                    'last_synced_at'    => $gmb->update_time ? Carbon::parse($gmb->update_time)->toDateTimeString() : null,
                    'edit_url'          => route('admin-gmb-posts', ['search' => $gmb->post_id ?: $gmb->centre_title]),
                ]);
            }
        }

        // Apply remaining in-memory filters (search + GMB status normalization)
        $filtered = $this->applyInMemoryAnalysisFilters($items, $filters);

        // Apply sorting
        $allowedSort = ['post_date', 'impressions', 'reach', 'engagements', 'engagement_rate', 'clicks', 'ctr'];
        $sortBy = in_array($filters['sort_by'], $allowedSort, true) ? $filters['sort_by'] : 'post_date';
        $descending = $filters['sort_dir'] === 'desc';

        return $filtered->sortBy(function ($item) use ($sortBy) {
            if ($sortBy === 'post_date') {
                return $item->post_date ? $item->post_date->timestamp : 0;
            }
            return $item->{$sortBy} ?? 0;
        }, SORT_REGULAR, $descending)->values();
    }

    /**
     * Filter an analysis post collection consistently across DB and live social API results.
     */
    protected function applyInMemoryAnalysisFilters($items, array $filters)
    {
        $categoryFilter = trim((string) ($filters['category'] ?? ''));
        if (strtolower($categoryFilter) === 'all') {
            $categoryFilter = '';
        }

        return $items->filter(function ($item) use ($filters, $categoryFilter) {
            if ($item->platform_key !== $filters['platform']) {
                return false;
            }
            if ($categoryFilter !== '' && strcasecmp($item->category, $categoryFilter) !== 0) {
                return false;
            }
            if (($filters['status'] ?? 'all') !== '' && $filters['status'] !== 'all' && $item->status !== $filters['status']) {
                return false;
            }
            if (!empty($filters['date_from'])) {
                if (!$item->post_date || $item->post_date->format('Y-m-d') < $filters['date_from']) {
                    return false;
                }
            }
            if (!empty($filters['date_to'])) {
                if (!$item->post_date || $item->post_date->format('Y-m-d') > $filters['date_to']) {
                    return false;
                }
            }
            if (($filters['search'] ?? '') !== '') {
                $needle = mb_strtolower($filters['search']);
                $haystack = mb_strtolower(implode(' ', [
                    $item->topic,
                    $item->category,
                    $item->platform_label,
                    $item->primary_keyword,
                    $item->secondary_keyword,
                    $item->hashtags,
                ]));
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }
            return true;
        })->values();
    }

    /**
     * Compute global KPI aggregates for the filtered post collection.
     */
    protected function computeAnalysisKpis($items, array $accountConfigs = []): array
    {
        $total = $items->count();
        $published = $items->where('status', 'published')->count();
        $scheduled = $items->where('status', 'scheduled')->count();
        $pending = $items->where('status', 'pending')->count();
        $failed = $items->where('status', 'failed')->count();

        $impressions = $items->sum('impressions');
        $reach = $items->sum('reach');
        $likes = $items->sum('likes');
        $comments = $items->sum('comments');
        $shares = $items->sum('shares');
        $saves = $items->sum('saves');
        $engagements = $items->sum('engagements');
        $clicks = $items->sum('clicks');
        $videoViews = $items->sum('video_views');

        $attempted = $published + $failed;
        $connectedCount = 0;
        foreach (array_keys(self::SOCIAL_PLATFORMS) as $key) {
            $cfg = $accountConfigs[$key] ?? $this->getSocialAccountConfig($key);
            if (!empty($cfg['is_connected'])) {
                $connectedCount++;
            }
        }

        return [
            'total_posts'         => $total,
            'published_posts'     => $published,
            'scheduled_posts'     => $scheduled,
            'pending_posts'       => $pending,
            'failed_posts'        => $failed,
            'success_rate'        => $attempted > 0 ? round(($published / $attempted) * 100, 1) : 0.0,
            'total_impressions'   => $impressions,
            'total_reach'         => $reach,
            'total_likes'         => $likes,
            'total_comments'      => $comments,
            'total_shares'        => $shares,
            'total_saves'         => $saves,
            'total_engagements'   => $engagements,
            'total_clicks'        => $clicks,
            'total_video_views'   => $videoViews,
            'avg_engagement_rate' => $impressions > 0 ? round(($engagements / $impressions) * 100, 2) : 0.0,
            'avg_ctr'             => $impressions > 0 ? round(($clicks / $impressions) * 100, 2) : 0.0,
            'connected_accounts'  => $connectedCount,
            'total_platforms'     => count(self::SOCIAL_PLATFORMS),
        ];
    }

    /**
     * Compute performance breakdown strictly for the selected social media platform.
     */
    protected function computePlatformBreakdown($items, string $selectedPlatform, array $accountConfigs = []): array
    {
        $meta = self::SOCIAL_PLATFORMS[$selectedPlatform] ?? null;
        $config = $accountConfigs[$selectedPlatform] ?? ($meta ? $this->getSocialAccountConfig($selectedPlatform) : [
            'is_connected' => false,
            'account_name' => '',
        ]);

        $fallbackLabel = $this->getAvailablePlatformOptions()[$selectedPlatform] ?? ucfirst($selectedPlatform);

        $row = [
            'key'             => $selectedPlatform,
            'name'            => $meta['short'] ?? $fallbackLabel,
            'icon'            => $meta['icon'] ?? 'bx bx-globe',
            'color'           => $meta['color'] ?? '#696cff',
            'is_connected'    => (bool) ($config['is_connected'] ?? false),
            'account_name'    => (string) ($config['account_name'] ?? ''),
            'total'           => 0,
            'published'       => 0,
            'scheduled'       => 0,
            'pending'         => 0,
            'failed'          => 0,
            'impressions'     => 0,
            'reach'           => 0,
            'likes'           => 0,
            'comments'        => 0,
            'shares'          => 0,
            'clicks'          => 0,
            'engagements'     => 0,
            'engagement_rate' => 0.0,
            'ctr'             => 0.0,
        ];

        foreach ($items as $item) {
            $row['total']++;
            if (isset($row[$item->status])) {
                $row[$item->status]++;
            }
            $row['impressions'] += $item->impressions;
            $row['reach'] += $item->reach;
            $row['likes'] += $item->likes;
            $row['comments'] += $item->comments;
            $row['shares'] += $item->shares;
            $row['clicks'] += $item->clicks;
            $row['engagements'] += $item->engagements;
        }

        $imp = $row['impressions'];
        $row['engagement_rate'] = $imp > 0 ? round(($row['engagements'] / $imp) * 100, 2) : 0.0;
        $row['ctr'] = $imp > 0 ? round(($row['clicks'] / $imp) * 100, 2) : 0.0;

        return [$row];
    }

    /**
     * Group performance statistics by content category.
     */
    protected function computeCategoryBreakdown($items): array
    {
        return $items->groupBy('category')->map(function ($group, $category) {
            $impressions = $group->sum('impressions');
            $engagements = $group->sum('engagements');
            $clicks = $group->sum('clicks');

            return [
                'category'        => $category,
                'total'           => $group->count(),
                'published'       => $group->where('status', 'published')->count(),
                'impressions'     => $impressions,
                'engagements'     => $engagements,
                'clicks'          => $clicks,
                'engagement_rate' => $impressions > 0 ? round(($engagements / $impressions) * 100, 2) : 0.0,
            ];
        })->sortByDesc('total')->values()->all();
    }

    /**
     * Aggregate top performing keywords and hashtags across posts.
     */
    protected function computeKeywordStats($items): array
    {
        $keywords = [];
        foreach ($items as $item) {
            $tokens = [];
            if (!empty($item->primary_keyword)) {
                $tokens[] = trim($item->primary_keyword);
            }
            if (!empty($item->hashtags)) {
                foreach (preg_split('/[\s,]+/', $item->hashtags) as $tag) {
                    $tag = trim($tag);
                    if ($tag !== '') {
                        $tokens[] = $tag;
                    }
                }
            }

            foreach (array_unique($tokens) as $tok) {
                $norm = mb_strtolower($tok);
                if (!isset($keywords[$norm])) {
                    $keywords[$norm] = [
                        'keyword'     => $tok,
                        'posts'       => 0,
                        'impressions' => 0,
                        'engagements' => 0,
                    ];
                }
                $keywords[$norm]['posts']++;
                $keywords[$norm]['impressions'] += $item->impressions;
                $keywords[$norm]['engagements'] += $item->engagements;
            }
        }

        uasort($keywords, static fn ($a, $b) => [$b['engagements'], $b['posts']] <=> [$a['engagements'], $a['posts']]);

        return array_slice(array_values($keywords), 0, 10);
    }

    /**
     * Build chronological series for ApexCharts trend visualization.
     */
    protected function computeTrendSeries($items): array
    {
        $grouped = $items->filter(static fn ($i) => !empty($i->post_date))
            ->groupBy(static fn ($i) => $i->post_date->format('Y-m-d'))
            ->sortKeys();

        $labels = [];
        $posts = [];
        $impressions = [];
        $engagements = [];
        $clicks = [];

        foreach ($grouped as $date => $dayItems) {
            $labels[] = Carbon::parse($date)->format('M d');
            $posts[] = $dayItems->count();
            $impressions[] = $dayItems->sum('impressions');
            $engagements[] = $dayItems->sum('engagements');
            $clicks[] = $dayItems->sum('clicks');
        }

        return compact('labels', 'posts', 'impressions', 'engagements', 'clicks');
    }

    /**
     * Stream filtered post performance analysis as CSV.
     */
    protected function streamAnalysisCsv($items)
    {
        $fileName = 'social_media_analysis_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$fileName}",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = [
            'Source',
            'ID',
            'Topic / Title',
            'Platform',
            'Category',
            'Status',
            'Post Date',
            'Impressions',
            'Reach',
            'Likes',
            'Comments',
            'Shares',
            'Saves',
            'Engagements',
            'Engagement Rate (%)',
            'Link Clicks',
            'CTR (%)',
            'Video Views',
            'Primary Keyword',
            'External Post URL',
        ];

        $callback = function () use ($items, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($items as $row) {
                fputcsv($file, [
                    strtoupper($row->source),
                    $row->id,
                    $row->topic,
                    $row->platform_label,
                    $row->category,
                    strtoupper($row->status),
                    $row->post_date ? $row->post_date->format('Y-m-d H:i:s') : '',
                    $row->impressions,
                    $row->reach,
                    $row->likes,
                    $row->comments,
                    $row->shares,
                    $row->saves,
                    $row->engagements,
                    $row->engagement_rate,
                    $row->clicks,
                    $row->ctr,
                    $row->video_views,
                    $row->primary_keyword,
                    $row->external_post_url ?: $row->target_url,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Normalize post type string into canonical platform key.
     */
    protected function normalizePlatformKey(?string $type): string
    {
        $key = strtolower(trim((string) $type));
        return match ($key) {
            'x', 'twitter'               => 'twitter',
            'fb', 'facebook'             => 'facebook',
            'ig', 'instagram'            => 'instagram',
            'linkedin'                   => 'linkedin',
            'youtube', 'yt'              => 'youtube',
            'pinterest'                  => 'pinterest',
            'gmb', 'google', 'google business', 'google business profile' => 'gmb',
            ''                           => 'general',
            default                      => $key,
        };
    }

    /**
     * Return dropdown options for platforms in analysis filter (Instagram placed first as default).
     */
    protected function getAvailablePlatformOptions(): array
    {
        $options = [
            'instagram' => self::SOCIAL_PLATFORMS['instagram']['short'],
        ];
        foreach (self::SOCIAL_PLATFORMS as $key => $meta) {
            if ($key === 'instagram') {
                continue;
            }
            $options[$key] = $meta['short'];
        }
        $options['blog'] = 'Blog';
        $options['general'] = 'General';
        return $options;
    }

    /**
     * Get canonical database `type` aliases corresponding to a platform key.
     */
    protected function getPlatformTypeAliases(string $platform): array
    {
        return match ($platform) {
            'twitter'   => ['twitter', 'x', 'x (twitter)'],
            'facebook'  => ['facebook', 'fb', 'facebook page'],
            'instagram' => ['instagram', 'ig', 'instagram business', 'instagram reel', 'instagram reels', 'reels'],
            'linkedin'  => ['linkedin', 'linkedin page', 'linkedin profile', 'linkedin page / profile'],
            'youtube'   => ['youtube', 'yt', 'youtube channel', 'youtube shorts'],
            'pinterest' => ['pinterest', 'pinterest business'],
            'gmb'       => ['gmb', 'google', 'google business', 'google business profile'],
            default     => [$platform],
        };
    }

    /**
     * Scope a PostScheduler Eloquent query strictly to rows matching the selected platform.
     */
    protected function applySchedulerPlatformScope($query, string $platform): void
    {
        if ($platform === 'general') {
            $query->where(function ($q) {
                $q->whereNull('type')
                    ->orWhere('type', '')
                    ->orWhereRaw("LOWER(TRIM(type)) = 'general'");
            });
            return;
        }

        $aliases = $this->getPlatformTypeAliases($platform);
        $placeholders = implode(', ', array_fill(0, count($aliases), '?'));
        $query->whereRaw("LOWER(TRIM(COALESCE(type, ''))) IN ({$placeholders})", $aliases);
    }

    /**
     * Load distinct categories scoped to the currently selected platform.
     */
    protected function getAvailableCategoriesForPlatform(string $platform)
    {
        if ($platform === 'gmb') {
            return Post::query()
                ->whereNotNull('topic_type')
                ->where('topic_type', '!=', '')
                ->distinct()
                ->orderBy('topic_type', 'asc')
                ->pluck('topic_type');
        }

        $query = PostScheduler::query()
            ->whereNotNull('category')
            ->where('category', '!=', '');
        $this->applySchedulerPlatformScope($query, $platform);

        return $query->distinct()->orderBy('category', 'asc')->pluck('category');
    }

    /**
     * Load all configured social platform statuses once for KPIs without repeated queries.
     */
    protected function loadAllSocialAccountConfigs(): array
    {
        $configs = [];
        foreach (array_keys(self::SOCIAL_PLATFORMS) as $key) {
            $configs[$key] = $this->getSocialAccountConfig($key);
        }
        return $configs;
    }

    /**
     * Build post type select options reflecting configured & connected social accounts.
     */
    protected function getSchedulerTypeOptions(): array
    {
        $options = [
            ['value' => 'Blog', 'label' => 'Blog', 'status' => ''],
        ];

        $legacyMap = [
            'linkedin' => 'Linkedin',
        ];

        foreach (self::SOCIAL_PLATFORMS as $key => $meta) {
            $value = $legacyMap[$key] ?? $meta['short'];
            $cfg = $this->getSocialAccountConfig($key);
            $status = '';
            if (!empty($cfg['is_connected'])) {
                $status = !empty($cfg['account_name']) ? "Connected: {$cfg['account_name']}" : 'Connected';
            } elseif (!empty($cfg['is_configured'])) {
                $status = !empty($cfg['account_name']) ? "Configured: {$cfg['account_name']}" : 'Configured';
            }

            $options[] = [
                'value'  => $value,
                'label'  => $meta['name'],
                'status' => $status,
            ];
        }

        return $options;
    }

    /**
     * Decode JSON payload submitted from `settings` or `settings_raw`.
     */
    protected function parseRequestSettingsPayload(Request $request): ?array
    {
        $raw = $request->filled('settings_raw')
            ? $request->input('settings_raw')
            : $request->input('settings');

        if (is_array($raw)) {
            return $raw;
        }

        if (is_string($raw) && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }

    /**
     * Read JSON setting value safely from settings table (supports chunked storage fallback).
     */
    protected function getJsonSetting(string $key, array $default = []): array
    {
        $record = DB::table('settings')->where('key', $key)->orderByDesc('id')->first();
        if (!$record || empty($record->value)) {
            return $default;
        }

        $rawValue = (string) $record->value;
        if (str_starts_with($rawValue, '__chunked__:')) {
            $count = (int) substr($rawValue, strlen('__chunked__:'));
            if ($count <= 0) {
                return $default;
            }
            $assembled = '';
            for ($i = 0; $i < $count; $i++) {
                $part = DB::table('settings')->where('key', "{$key}__p{$i}")->orderByDesc('id')->value('value');
                if ($part === null) {
                    return $default;
                }
                $assembled .= (string) $part;
            }
            $rawValue = $assembled;
        }

        $decoded = json_decode($rawValue, true);
        return is_array($decoded) ? $decoded : $default;
    }

    /**
     * Save JSON setting value safely into settings table, falling back to chunks if column length is capped.
     */
    protected function saveJsonSetting(string $key, array $value): void
    {
        $json = json_encode($value);
        try {
            $this->saveRawSetting($key, $json);
            $stored = DB::table('settings')->where('key', $key)->orderByDesc('id')->value('value');
            if ($stored === $json) {
                return;
            }
        } catch (\Throwable $e) {
            $msg = strtolower($e->getMessage());
            if (!str_contains($msg, 'too long') && !str_contains($msg, '22001') && !str_contains($msg, '1406')) {
                throw $e;
            }
        }

        // Preserve full payload even when settings.value is a short VARCHAR column (e.g. VARCHAR(255))
        $chunks = str_split($json, 190);
        foreach ($chunks as $idx => $chunk) {
            $this->saveRawSetting("{$key}__p{$idx}", $chunk);
        }
        $this->saveRawSetting($key, '__chunked__:' . count($chunks));
    }

    /**
     * Upsert raw string setting value into settings table without assuming optional timestamp columns.
     */
    protected function saveRawSetting(string $key, string $value): void
    {
        $hasCreatedAt = Schema::hasColumn('settings', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('settings', 'updated_at');

        $existing = DB::table('settings')->where('key', $key)->orderByDesc('id')->first();
        if ($existing) {
            $updateData = ['value' => $value];
            if ($hasUpdatedAt) {
                $updateData['updated_at'] = now();
            }
            DB::table('settings')->where('key', $key)->update($updateData);
            return;
        }

        $insertData = [
            'key'   => $key,
            'value' => $value,
        ];
        if ($hasCreatedAt) {
            $insertData['created_at'] = now();
        }
        if ($hasUpdatedAt) {
            $insertData['updated_at'] = now();
        }

        DB::table('settings')->insert($insertData);
    }
}
