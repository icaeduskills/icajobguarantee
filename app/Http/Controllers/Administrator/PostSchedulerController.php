<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostScheduler;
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
                'availableCategories'
            ));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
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
     * Fetch basic account profile info using a platform access token.
     */
    protected function fetchSocialProfile(string $platform, string $accessToken): array
    {
        $meta = self::SOCIAL_PLATFORMS[$platform] ?? null;
        if (!$meta || empty($meta['profile_url'])) {
            return [];
        }

        try {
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
        $filtered = $items->filter(function ($item) use ($filters) {
            if ($item->platform_key !== $filters['platform']) {
                return false;
            }
            if ($filters['category'] !== '' && strcasecmp($item->category, $filters['category']) !== 0) {
                return false;
            }
            if ($filters['status'] !== '' && $filters['status'] !== 'all' && $item->status !== $filters['status']) {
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
            if ($filters['search'] !== '') {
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
        });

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
            'twitter'   => ['twitter', 'x'],
            'facebook'  => ['facebook', 'fb'],
            'instagram' => ['instagram', 'ig'],
            'linkedin'  => ['linkedin'],
            'youtube'   => ['youtube', 'yt'],
            'pinterest' => ['pinterest'],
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
