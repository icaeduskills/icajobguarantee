<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Center;
use App\Models\Course;
use App\Models\Post;
use Carbon\Carbon;
use Google\Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    private $clientId;
    private $clientSecret;
    private $redirectUri = "https://www.icajobguarantee.com/google-reviews/callback";

    /**
     * The 5 Google Business Profile Account IDs
     */
    public static $accountIds = [
        '110709603325754724713' => 'ICA East Zone',
        '103085443156475688190' => 'ICA North Zone',
        '105459160079426072338' => 'ICA South Zone',
        '101534329995617777482' => 'ICA West Zone',
    ];

    /**
     * Google Sheet configuration for Locations & Reviews
     */
    const SHEET_ID = '1KMw3Q_7wersdy1n2dtXj2X0rtot579oS30KFeUIBUWQ';
    const GID_LOCATIONS = '1877709986';
    const GID_SUMMARY   = '491052329';
    const GID_REVIEWS   = '871829348';

    /**
     * Resolve Google Review OAuth Client ID from theme settings.
     */
    private function getClientId(): string
    {
        if ($this->clientId === null) {
            $value = get_theme_setting('google_review_client_id');
            $this->clientId = ($value && $value !== 'null') ? $value : '';
        }

        return $this->clientId;
    }

    /**
     * Resolve Google Review OAuth Client Secret from theme settings.
     */
    private function getClientSecret(): string
    {
        if ($this->clientSecret === null) {
            $value = get_theme_setting('google_review_client_secret');
            $this->clientSecret = ($value && $value !== 'null') ? $value : '';
        }

        return $this->clientSecret;
    }

    /**
     * Initialize configured Google Client
     */
    public function getClient()
    {
        if (!class_exists(Client::class)) {
            return null;
        }

        $client = new Client();
        $client->setClientId($this->getClientId());
        $client->setClientSecret($this->getClientSecret());
        $client->setRedirectUri($this->redirectUri);
        $client->addScope('https://www.googleapis.com/auth/business.manage');
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setIncludeGrantedScopes(true);

        return $client;
    }

    /**
     * Get authenticated Google Client instance or null
     */
    public function getAuthenticatedClient()
    {
        $client = $this->getClient();
        if (!$client) {
            return null;
        }

        $tokenPath = storage_path('app/google_token.json');
        $tokenData = null;

        if (file_exists($tokenPath)) {
            $tokenData = json_decode(file_get_contents($tokenPath), true);
        } elseif (session()->has('google_access_token')) {
            $sessionToken = session('google_access_token');
            $tokenData = is_array($sessionToken) ? $sessionToken : ['access_token' => $sessionToken];
        }

        if (!empty($tokenData)) {
            $client->setAccessToken($tokenData);
            if ($client->isAccessTokenExpired()) {
                $refreshToken = $client->getRefreshToken() ?? ($tokenData['refresh_token'] ?? null);
                if ($refreshToken) {
                    $newToken = $client->fetchAccessTokenWithRefreshToken($refreshToken);
                    if (!isset($newToken['error'])) {
                        $merged = array_merge($tokenData, $newToken);
                        $merged['created'] = time();
                        if (!file_exists(storage_path('app'))) {
                            mkdir(storage_path('app'), 0755, true);
                        }
                        file_put_contents($tokenPath, json_encode($merged, JSON_PRETTY_PRINT));
                        session(['google_access_token' => $merged]);
                    }
                }
            }
            return $client;
        }
        return null;
    }

    /**
     * Retrieve a valid Google Access Token (auto-refreshes if expired)
     */
    public function getAccessToken()
    {
        $authClient = $this->getAuthenticatedClient();
        if ($authClient) {
            $token = $authClient->getAccessToken();
            if (!empty($token['access_token'])) {
                return $token['access_token'];
            }
        }

        // Direct fallback: storage token JSON
        $tokenPath = storage_path('app/google_token.json');
        if (file_exists($tokenPath)) {
            $tokenData = json_decode(file_get_contents($tokenPath), true);
            if (!empty($tokenData['access_token'])) {
                $created = $tokenData['created'] ?? 0;
                $expiresIn = $tokenData['expires_in'] ?? 3600;
                if ($created && (time() - $created > ($expiresIn - 60)) && !empty($tokenData['refresh_token'])) {
                    $refreshed = $this->refreshAccessTokenCurl($tokenData['refresh_token']);
                    if (!empty($refreshed['access_token'])) {
                        $merged = array_merge($tokenData, $refreshed);
                        $merged['created'] = time();
                        file_put_contents($tokenPath, json_encode($merged, JSON_PRETTY_PRINT));
                        return $merged['access_token'];
                    }
                }
                return $tokenData['access_token'];
            }
        }

        return session('google_access_token')['access_token'] ?? session('google_access_token') ?? null;
    }

    /**
     * Refresh OAuth access token directly via cURL
     */
    private function refreshAccessTokenCurl($refreshToken)
    {
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'client_id'     => $this->getClientId(),
            'client_secret' => $this->getClientSecret(),
            'refresh_token' => $refreshToken,
            'grant_type'    => 'refresh_token',
        ]));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        $res = curl_exec($ch);
        curl_close($ch);

        return json_decode($res, true) ?: [];
    }

    /**
     * Redirect to Google OAuth authorization consent screen
     */
    public function auth(Request $request)
    {
        $client = $this->getClient();
        if ($client) {
            $authUrl = $client->createAuthUrl();
            return redirect()->away($authUrl);
        }

        $params = [
            'client_id'              => $this->getClientId(),
            'redirect_uri'           => $this->redirectUri,
            'response_type'          => 'code',
            'scope'                  => 'https://www.googleapis.com/auth/business.manage',
            'access_type'            => 'offline',
            'prompt'                 => 'consent',
            'include_granted_scopes' => 'true',
        ];

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
    }

    /**
     * Handle Google OAuth Callback
     */
    public function callback(Request $request)
    {
        $code = $request->get('code');
        $error = $request->get('error');

        if ($error) {
            return redirect()->route('admin-reviews')->withErrors(['error' => 'Google authorization error: ' . $error]);
        }

        if (!$code) {
            return redirect()->route('admin-reviews')->withErrors(['error' => 'No authorization code provided.']);
        }

        $tokenPath = storage_path('app/google_token.json');
        $tokenData = null;

        $client = $this->getClient();
        if ($client) {
            $tokenData = $client->fetchAccessTokenWithAuthCode($code);
        }

        if (empty($tokenData) || isset($tokenData['error'])) {
            $ch = curl_init('https://oauth2.googleapis.com/token');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                'code'          => $code,
                'client_id'     => $this->getClientId(),
                'client_secret' => $this->getClientSecret(),
                'redirect_uri'  => $this->redirectUri,
                'grant_type'    => 'authorization_code',
            ]));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            $res = curl_exec($ch);
            curl_close($ch);
            $tokenData = json_decode($res, true);
        }

        if (!empty($tokenData) && empty($tokenData['error'])) {
            if (!isset($tokenData['created'])) {
                $tokenData['created'] = time();
            }
            if (!file_exists(storage_path('app'))) {
                mkdir(storage_path('app'), 0755, true);
            }
            file_put_contents($tokenPath, json_encode($tokenData, JSON_PRETTY_PRINT));
            session(['google_access_token' => $tokenData]);

            return redirect()->route('admin-reviews')->with('message', 'Successfully authenticated with Google Business Profile!');
        }

        $msg = $tokenData['error_description'] ?? $tokenData['error'] ?? 'Unknown token exchange error';
        return redirect()->route('admin-reviews')->withErrors(['error' => 'Token exchange failed: ' . $msg]);
    }

    /**
     * Get all target center locations across the 5 accounts.
     * Sources from local cache, Google Sheet (GID 1877709986), or GBP API.
     */
    public function getLocations($fresh = false)
    {
        $cachePath = storage_path('app/google_locations.json');

        if (!$fresh && file_exists($cachePath)) {
            $cached = json_decode(file_get_contents($cachePath), true);
            if (!empty($cached)) {
                return $cached;
            }
        }

        $locations = [];

        // 1. Fetch fresh list from Google Sheet Locations tab (GID 1877709986)
        $sheetUrl = "https://docs.google.com/spreadsheets/d/" . self::SHEET_ID . "/export?format=csv&gid=" . self::GID_LOCATIONS;
        $ch = curl_init($sheetUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        $csv = curl_exec($ch);
        curl_close($ch);

        if (!empty($csv)) {
            $lines = explode("\n", str_replace("\r", "", $csv));
            foreach ($lines as $i => $line) {
                if (trim($line) === '' || $i === 0) continue;
                $row = str_getcsv($line);
                // row: account_id, location_id, centre, place_id, status, city, maps_url
                if (!empty($row[1])) {
                    $locations[] = [
                        'account_id'  => trim($row[0] ?? ''),
                        'location_id' => trim($row[1] ?? ''),
                        'centre'      => trim($row[2] ?? ''),
                        'place_id'    => trim($row[3] ?? ''),
                        'status'      => trim($row[4] ?? 'VERIFIED'),
                        'city'        => trim($row[5] ?? ''),
                        'maps_url'    => trim($row[6] ?? ''),
                    ];
                }
            }
        }

        // 2. Fallback: Google Business Information API if authenticated
        if (empty($locations)) {
            $token = $this->getAccessToken();
            if ($token) {
                foreach (array_keys(self::$accountIds) as $acc) {
                    $pt = '';
                    do {
                        $url = "https://mybusinessbusinessinformation.googleapis.com/v1/accounts/{$acc}/locations?readMask=name,title,storefrontAddress,metadata&pageSize=100"
                             . ($pt ? '&pageToken=' . urlencode($pt) : '');
                        $ch = curl_init($url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                            'Authorization: Bearer ' . $token,
                            'Content-Type: application/json'
                        ]);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        $res = curl_exec($ch);
                        curl_close($ch);
                        $data = json_decode($res, true);
                        if (!empty($data['locations'])) {
                            foreach ($data['locations'] as $l) {
                                $m = $l['metadata'] ?? [];
                                $a = $l['storefrontAddress'] ?? [];
                                $locations[] = [
                                    'account_id'  => $acc,
                                    'location_id' => basename($l['name'] ?? ''),
                                    'centre'      => $l['title'] ?? '',
                                    'place_id'    => $m['placeId'] ?? '',
                                    'status'      => ($m['hasVoiceOfMerchant'] ?? true) ? 'VERIFIED' : 'UNVERIFIED',
                                    'city'        => implode(', ', array_filter([$a['locality'] ?? '', $a['administrativeArea'] ?? ''])),
                                    'maps_url'    => $m['mapsUri'] ?? '',
                                ];
                            }
                        }
                        $pt = $data['nextPageToken'] ?? '';
                    } while ($pt);
                }
            }
        }

        // 3. Fallback: local CSV file if exists
        if (empty($locations) && file_exists(base_path('sheet_locations.csv'))) {
            $f = fopen(base_path('sheet_locations.csv'), 'r');
            fgetcsv($f); // header
            while (($row = fgetcsv($f)) !== false) {
                if (empty($row[1])) continue;
                $locations[] = [
                    'account_id'  => trim($row[0]),
                    'location_id' => trim($row[1]),
                    'centre'      => trim($row[2]),
                    'place_id'    => trim($row[3]),
                    'status'      => trim($row[4]),
                    'city'        => trim($row[5]),
                    'maps_url'    => trim($row[6] ?? '')
                ];
            }
            fclose($f);
        }

        if (!empty($locations)) {
            if (!file_exists(storage_path('app'))) {
                mkdir(storage_path('app'), 0755, true);
            }
            file_put_contents($cachePath, json_encode($locations, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        return $locations;
    }

    /**
     * Fetch all reviews for a single location using GBP API v4.
     */
    public function fetchReviewsForLocation($accountId, $locationId, $accessToken)
    {
        $reviews = [];
        $nextPageToken = '';
        $starMap = ['ONE' => 1, 'TWO' => 2, 'THREE' => 3, 'FOUR' => 4, 'FIVE' => 5];

        do {
            $url = "https://mybusiness.googleapis.com/v4/accounts/{$accountId}/locations/{$locationId}/reviews?pageSize=50"
                 . ($nextPageToken ? '&pageToken=' . urlencode($nextPageToken) : '');

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200) {
                Log::warning("GBP Reviews API HTTP {$httpCode} for Account {$accountId}, Location {$locationId}: " . substr($response, 0, 200));
                break;
            }

            $data = json_decode($response, true);
            if (!empty($data['reviews'])) {
                foreach ($data['reviews'] as $rv) {
                    $reviews[] = [
                        'google_review_id'  => $rv['reviewId'] ?? basename($rv['name'] ?? ''),
                        'author_name'       => $rv['reviewer']['displayName'] ?? 'Google User',
                        'profile_photo_url' => $rv['reviewer']['profilePhotoUrl'] ?? null,
                        'rating'            => $starMap[$rv['starRating'] ?? ''] ?? (is_numeric($rv['starRating'] ?? null) ? (float)$rv['starRating'] : 5),
                        'review_text'       => $rv['comment'] ?? '',
                        'comment'           => $rv['comment'] ?? '',
                        'review_time'       => !empty($rv['createTime']) ? Carbon::parse($rv['createTime']) : now(),
                        'response_from_owner' => $rv['reviewReply']['comment'] ?? null,
                        'response_time'     => !empty($rv['reviewReply']['updateTime']) ? Carbon::parse($rv['reviewReply']['updateTime']) : null,
                    ];
                }
            }

            $nextPageToken = $data['nextPageToken'] ?? '';
            if ($nextPageToken) {
                usleep(350000); // 350ms delay
            }

        } while ($nextPageToken);

        return $reviews;
    }

    /**
     * Insert or update a single Review record and link to Center and Course
     */
    public function saveReviewRecord(array $data, array $locationTarget = [])
    {
        $reviewId = $data['google_review_id'] ?? $data['review_id'] ?? null;
        if (empty($reviewId)) {
            return null;
        }

        $placeId = $data['place_id'] ?? ($locationTarget['place_id'] ?? null);
        $centreName = $data['centre'] ?? ($locationTarget['centre'] ?? '');

        // Resolve Center
        $center = null;
        if (!empty($placeId)) {
            $center = Center::where('place_id', $placeId)->first();
        }

        if (!$center && !empty($centreName)) {
            $cleanName = trim(preg_replace('/^(ICA Edu Skills)\s*\|\s*/i', '', $centreName));
            $parts = array_map('trim', explode('|', $cleanName));
            $keyword = end($parts) ?: $cleanName;

            $center = Center::where('name', 'like', "%{$keyword}%")
                           ->orWhere('title', 'like', "%{$keyword}%")
                           ->first();

            if ($center && empty($center->place_id) && !empty($placeId)) {
                $center->place_id = $placeId;
                $center->save();
            }
        }

        $centerId = $center ? $center->id : ($data['center_id'] ?? null);

        // Resolve Course
        $courseId = $data['course_id'] ?? null;
        if (!$courseId && $center && !empty($center->courses)) {
            $courses = is_array($center->courses) ? $center->courses : json_decode($center->courses, true);
            if (is_array($courses) && count($courses) > 0) {
                $courseId = is_numeric($courses[0]) ? (int)$courses[0] : null;
            }
        }

        // Map star rating
        $star = $data['rating'] ?? $data['star'] ?? 5;
        if (is_string($star)) {
            $starMap = ['ONE' => 1, 'TWO' => 2, 'THREE' => 3, 'FOUR' => 4, 'FIVE' => 5];
            $star = $starMap[$star] ?? (is_numeric($star) ? (float)$star : 5);
        }

        // Parse review_time
        $reviewTime = null;
        $rawTime = $data['review_time'] ?? $data['create_time'] ?? null;
        if ($rawTime) {
            try {
                $reviewTime = Carbon::parse($rawTime);
            } catch (\Exception $e) {
                $reviewTime = now();
            }
        } else {
            $reviewTime = now();
        }

        // Parse response_time
        $responseTime = null;
        $rawReplyTime = $data['response_time'] ?? $data['reply_time'] ?? null;
        if ($rawReplyTime) {
            try {
                $responseTime = Carbon::parse($rawReplyTime);
            } catch (\Exception $e) {
                $responseTime = null;
            }
        }

        $comment = $data['review_text'] ?? $data['comment'] ?? '';

        return Review::updateOrCreate(
            ['google_review_id' => $reviewId],
            [
                'place_id'            => $placeId,
                'center_id'           => $centerId,
                'course_id'           => $courseId,
                'model'               => $center ? 'Center' : null,
                'model_id'            => $centerId,
                'author_name'         => $data['author_name'] ?? $data['reviewer'] ?? 'Google User',
                'profile_photo_url'   => $data['profile_photo_url'] ?? null,
                'rating'              => (float)$star,
                'review_text'         => $comment,
                'comment'             => $comment,
                'review_time'         => $reviewTime,
                'response_from_owner' => $data['response_from_owner'] ?? $data['owner_reply'] ?? null,
                'response_time'       => $responseTime,
                'source'              => 'google',
                'status'              => 1,
            ]
        );
    }

    /**
     * Sync Live Google Reviews across all 5 accounts or a specific account / location
     */
    public function syncReviews(Request $request)
    {
        $accessToken = $this->getAccessToken();

        if (empty($accessToken)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'   => 'error',
                    'message'  => 'Not authenticated with Google. Please authenticate first.',
                    'auth_url' => route('admin-google-auth'),
                ], 401);
            }
            return redirect()->route('admin-google-auth')->with('message', 'Please connect with Google Business Profile to sync reviews.');
        }

        $filterAccountId  = $request->input('account_id');
        $filterLocationId = $request->input('location_id');

        $locations = $this->getLocations();

        if ($filterAccountId) {
            $locations = array_values(array_filter($locations, fn($l) => $l['account_id'] == $filterAccountId));
        }
        if ($filterLocationId) {
            $locations = array_values(array_filter($locations, fn($l) => $l['location_id'] == $filterLocationId));
        }

        $offset = (int)$request->input('offset', 0);
        $limit  = (int)$request->input('limit', 0);

        $locationsToProcess = ($limit > 0) ? array_slice($locations, $offset, $limit) : $locations;

        $totalLocations = count($locations);
        $processedLocations = 0;
        $totalReviewsSynced = 0;
        $errors = [];

        foreach ($locationsToProcess as $loc) {
            $accId = $loc['account_id'];
            $locId = $loc['location_id'];

            try {
                $reviews = $this->fetchReviewsForLocation($accId, $locId, $accessToken);
                foreach ($reviews as $rev) {
                    $this->saveReviewRecord($rev, $loc);
                    $totalReviewsSynced++;
                }
                $processedLocations++;
            } catch (\Exception $e) {
                Log::error("Error syncing GBP reviews for Account {$accId}, Location {$locId}: " . $e->getMessage());
                $errors[] = "Location {$loc['centre']} ({$locId}): " . $e->getMessage();
            }

            usleep(200000); // 200ms delay between locations
        }

        $nextOffset = ($limit > 0 && ($offset + $limit) < $totalLocations) ? ($offset + $limit) : null;

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'              => 'success',
                'message'             => "Successfully synced {$totalReviewsSynced} live reviews across {$processedLocations} locations.",
                'synced_reviews'      => $totalReviewsSynced,
                'processed_locations' => $processedLocations,
                'total_locations'     => $totalLocations,
                'next_offset'         => $nextOffset,
                'errors'              => $errors,
            ]);
        }

        $msg = "Successfully synced {$totalReviewsSynced} live Google reviews across {$processedLocations} locations!";
        if ($nextOffset) {
            $msg .= " Next batch available at offset {$nextOffset}.";
        }

        return redirect()->route('admin-reviews')->with('message', $msg);
    }

    /**
     * Sync a single location's reviews on demand
     */
    public function syncLocation(Request $request, $locationId)
    {
        $locations = $this->getLocations();
        $targetLoc = null;

        foreach ($locations as $l) {
            if ($l['location_id'] == $locationId) {
                $targetLoc = $l;
                break;
            }
        }

        if (!$targetLoc) {
            return redirect()->back()->withErrors(['error' => "Location ID {$locationId} not found in locations list."]);
        }

        $accessToken = $this->getAccessToken();
        if (empty($accessToken)) {
            return redirect()->route('admin-google-auth');
        }

        $reviews = $this->fetchReviewsForLocation($targetLoc['account_id'], $locationId, $accessToken);
        $count = 0;
        foreach ($reviews as $rv) {
            $this->saveReviewRecord($rv, $targetLoc);
            $count++;
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'   => 'success',
                'message'  => "Synced {$count} reviews for {$targetLoc['centre']}",
                'count'    => $count,
                'location' => $targetLoc,
            ]);
        }

        return redirect()->back()->with('message', "Synced {$count} reviews for {$targetLoc['centre']}!");
    }
    public function syncFromSheet(Request $request)
    {
        $locations = $this->getLocations();
        $locMap = [];
        foreach ($locations as $loc) {
            $locMap[$loc['location_id']] = $loc;
        }

        $limit  = (int)$request->input('limit', 1000);
        $offset = (int)$request->input('offset', 0);

        $csvPath = base_path('sheet_reviews.csv');
        $csvHandle = null;

        if (file_exists($csvPath)) {
            $csvHandle = fopen($csvPath, 'r');
        } else {
            $sheetUrl = "https://docs.google.com/spreadsheets/d/" . self::SHEET_ID . "/export?format=csv&gid=" . self::GID_REVIEWS;
            $tmpFile = tempnam(sys_get_temp_dir(), 'reviews_');
            file_put_contents($tmpFile, file_get_contents($sheetUrl));
            $csvHandle = fopen($tmpFile, 'r');
        }

        if (!$csvHandle) {
            return response()->json(['status' => 'error', 'message' => 'Unable to read Reviews sheet data.'], 500);
        }

        fgetcsv($csvHandle); // Skip header

        $currentRow = 0;
        $synced = 0;
        $skipped = 0;

        while ($currentRow < $offset && ($row = fgetcsv($csvHandle)) !== false) {
            $currentRow++;
        }

        while (($limit === 0 || $synced < $limit) && ($row = fgetcsv($csvHandle)) !== false) {
            $currentRow++;
            if (empty($row[2])) {
                $skipped++;
                continue;
            }

            $locId = trim($row[1] ?? '');
            $locTarget = $locMap[$locId] ?? [
                'centre'      => trim($row[0] ?? ''),
                'location_id' => $locId,
                'place_id'    => null,
            ];

            $reviewData = [
                'centre'              => trim($row[0] ?? ''),
                'location_id'         => $locId,
                'google_review_id'    => trim($row[2] ?? ''),
                'author_name'         => trim($row[3] ?? 'Google User'),
                'rating'              => (float)($row[4] ?? 5),
                'review_text'         => trim($row[5] ?? ''),
                'comment'             => trim($row[5] ?? ''),
                'review_time'         => trim($row[6] ?? ''),
                'response_from_owner' => trim($row[8] ?? ''),
                'response_time'       => trim($row[9] ?? ''),
            ];

            try {
                $this->saveReviewRecord($reviewData, $locTarget);
                $synced++;
            } catch (\Exception $e) {
                $skipped++;
            }
        }

        $hasMore = !feof($csvHandle);
        fclose($csvHandle);

        $nextOffset = $hasMore ? ($offset + $synced) : null;

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'      => 'success',
                'message'     => "Successfully synced {$synced} reviews from Google Sheet.",
                'synced'      => $synced,
                'offset'      => $offset,
                'next_offset' => $nextOffset,
                'has_more'    => $hasMore,
            ]);
        }

        return redirect()->route('admin-reviews')->with('message', "Successfully synced {$synced} reviews from Google Sheet! (Processed up to row {$currentRow})");
    }

    /**
     * Admin Reviews Dashboard
     */
    public function index(Request $request)
    {
        $token = $this->getAccessToken();
        $isConnected = !empty($token);

        $locations = $this->getLocations();
        $accounts = self::$accountIds;

        $stats = [
            'total_reviews'   => Review::where('source', 'google')->count(),
            'avg_rating'      => round((float)Review::where('source', 'google')->avg('rating'), 1),
            'five_star'       => Review::where('source', 'google')->where('rating', '>=', 4.5)->count(),
            'four_star'       => Review::where('source', 'google')->whereBetween('rating', [3.5, 4.49])->count(),
            'with_comments'   => Review::where('source', 'google')->whereNotNull('comment')->where('comment', '!=', '')->count(),
            'total_locations' => count($locations),
            'total_accounts'  => count($accounts),
        ];

        $query = Review::with(['center', 'course'])->where('source', 'google');

        if ($request->has('rating') && $request->rating != '') {
            $query->where('rating', (float)$request->rating);
        }

        if ($request->has('center_id') && $request->center_id != '') {
            $query->where('center_id', $request->center_id);
        }

        if ($request->has('search') && $request->search != '') {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('author_name', 'like', "%{$term}%")
                  ->orWhere('comment', 'like', "%{$term}%")
                  ->orWhere('review_text', 'like', "%{$term}%");
            });
        }

        $reviews = $query->orderBy('review_time', 'desc')->paginate(25);
        $centers = Center::select('id', 'name', 'place_id')->orderBy('name', 'asc')->get();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'is_connected' => $isConnected,
                'stats'        => $stats,
                'reviews'      => $reviews,
                'locations'    => $locations,
            ]);
        }

        return view('administrator.reviews.index', compact('isConnected', 'stats', 'reviews', 'locations', 'accounts', 'centers'));
    }

    /**
     * Fetch all Google My Business (GBP) Local Posts for a single location using GBP API v4.
     */
    public function fetchPostsForLocation($accountId, $locationId, $accessToken)
    {
        $posts = [];
        $rawResponses = [];
        $nextPageToken = '';

        do {
            $url = "https://mybusiness.googleapis.com/v4/accounts/{$accountId}/locations/{$locationId}/localPosts?pageSize=100"
                 . ($nextPageToken ? '&pageToken=' . urlencode($nextPageToken) : '');

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json',
                'Accept: application/json',
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            $data = json_decode($result, true) ?: [];

            $rawResponses[] = [
                'http_code'  => $httpCode,
                'url'        => $url,
                'response'   => $data,
                'curl_error' => $curlError ?: null,
            ];

            if ($httpCode !== 200) {
                Log::warning("GBP LocalPosts API HTTP {$httpCode} for Account {$accountId}, Location {$locationId}: " . substr($result, 0, 250));
                break;
            }

            if (!empty($data['localPosts'])) {
                foreach ($data['localPosts'] as $post) {
                    $mediaList = [];
                    if (!empty($post['media'])) {
                        foreach ($post['media'] as $m) {
                            $mediaList[] = [
                                'media_format' => $m['mediaFormat'] ?? 'PHOTO',
                                'google_url'   => $m['googleUrl'] ?? null,
                            ];
                        }
                    }

                    $posts[] = [
                        'post_id'        => basename($post['name'] ?? ''),
                        'name'           => $post['name'] ?? '',
                        'language_code'  => $post['languageCode'] ?? 'en',
                        'summary'        => $post['summary'] ?? '',
                        'topic_type'     => $post['topicType'] ?? 'STANDARD',
                        'state'          => $post['state'] ?? 'LIVE',
                        'create_time'    => $post['createTime'] ?? null,
                        'update_time'    => $post['updateTime'] ?? null,
                        'search_url'     => $post['searchUrl'] ?? null,
                        'call_to_action' => $post['callToAction'] ?? null,
                        'event'          => $post['event'] ?? null,
                        'offer'          => $post['offer'] ?? null,
                        'media'          => $mediaList,
                        'raw'            => $post,
                    ];
                }
            }

            $nextPageToken = $data['nextPageToken'] ?? '';
            if ($nextPageToken) {
                usleep(300000); // 300ms delay between pages
            }

        } while ($nextPageToken);

        return [
            'posts'         => $posts,
            'raw_responses' => $rawResponses,
        ];
    }

    /**
     * Save or update a single Google My Business Local Post with relation to Center via place_id.
     */
    public function savePost($data, $placeId = null, $locationId = null)
    {
        $postId = $data['post_id'] ?? basename($data['name'] ?? '');
        if (empty($postId)) {
            return null;
        }

        $placeId = $placeId ?: ($data['place_id'] ?? null);

        // Resolve Center via place_id
        $center = null;
        if (!empty($placeId)) {
            $center = Center::where('place_id', $placeId)->first();
        }
        if (!$center && !empty($data['centre'])) {
            $center = Center::where('name', 'like', '%' . $data['centre'] . '%')->first();
            if ($center && empty($center->place_id) && !empty($placeId)) {
                $center->place_id = $placeId;
                $center->save();
            }
        }

        $centerId = $center ? $center->id : ($data['center_id'] ?? null);

        // Parse timestamps
        $createTime = null;
        if (!empty($data['create_time'])) {
            try {
                $createTime = Carbon::parse($data['create_time']);
            } catch (\Exception $e) {
                $createTime = now();
            }
        }

        $updateTime = null;
        if (!empty($data['update_time'])) {
            try {
                $updateTime = Carbon::parse($data['update_time']);
            } catch (\Exception $e) {
                $updateTime = null;
            }
        }

        // Call to action
        $cta = $data['call_to_action'] ?? null;
        $ctaType = null;
        $ctaUrl = null;
        if (!empty($cta) && is_array($cta)) {
            $ctaType = $cta['actionType'] ?? null;
            $ctaUrl  = $cta['url'] ?? null;
        }

        // Featured image from media
        $media = $data['media'] ?? [];
        $featuredImage = null;
        if (!empty($media) && is_array($media) && count($media) > 0) {
            $featuredImage = $media[0]['google_url'] ?? null;
        }

        // Fallback search_url if Google API did not return one
        $searchUrl = $data['search_url'] ?? null;
        if (empty($searchUrl)) {
            $centreName = $center ? $center->name : ($data['centre'] ?? 'ICA Edu Skills');
            if (!empty($placeId)) {
                $searchUrl = "https://www.google.com/maps/search/?api=1&query=" . urlencode($centreName) . "&query_place_id=" . urlencode($placeId);
            } else {
                $searchUrl = "https://www.google.com/maps/search/?api=1&query=" . urlencode($centreName);
            }
        }

        return Post::updateOrCreate(
            ['post_id' => $postId],
            [
                'google_post_id'  => $postId,
                'name'            => $data['name'] ?? null,
                'account_id'      => $data['account_id'] ?? null,
                'location_id'     => $locationId ?: ($data['location_id'] ?? null),
                'place_id'        => $placeId,
                'center_id'       => $centerId,
                'centre_title'    => $center ? $center->name : ($data['centre'] ?? null),
                'language_code'   => $data['language_code'] ?? 'en',
                'summary'         => $data['summary'] ?? '',
                'topic_type'      => $data['topic_type'] ?? 'STANDARD',
                'state'           => $data['state'] ?? 'LIVE',
                'search_url'      => $searchUrl,
                'call_to_action'  => $cta,
                'cta_action_type' => $ctaType,
                'cta_url'         => $ctaUrl,
                'event'           => $data['event'] ?? null,
                'offer'           => $data['offer'] ?? null,
                'media'           => $media,
                'featured_image'  => $featuredImage,
                'create_time'     => $createTime,
                'update_time'     => $updateTime,
                'raw'             => $data['raw'] ?? $data,
                'source'          => 'google',
                'status'          => 1,
            ]
        );
    }

    /**
     * Sync Google My Business (GBP) Local Posts same like reviews.
     * Inserts/updates posts into the posts table with relation to centers via place_id.
     * Displays all output directly in dd($response).
     */
    public function syncPosts(Request $request)
    {
        $accessToken = $request->input('access_token') ?: $this->getAccessToken();
        $locations = $this->getLocations();

        if (empty($accessToken)) {
            $response = [
                'status'          => 'error',
                'message'         => 'Not authenticated with Google. Access token is missing or expired.',
                'auth_url'        => route('admin-google-auth'),
                'total_locations' => count($locations),
                'hint'            => 'Authenticate via /administrator/reviews/auth, or pass ?access_token=YOUR_TOKEN as a query parameter.',
            ];
            dd($response);
        }

        $filterAccountId  = $request->input('account_id');
        $filterLocationId = $request->input('location_id') ?: $request->route('locationId');

        if ($filterAccountId) {
            $locations = array_values(array_filter($locations, fn($l) => $l['account_id'] == $filterAccountId));
        }
        if ($filterLocationId) {
            $locations = array_values(array_filter($locations, fn($l) => $l['location_id'] == $filterLocationId));
        }

        $offset = (int)$request->input('offset', 0);
        $limit  = (int)$request->input('limit', 0);

        $locationsToProcess = ($limit > 0) ? array_slice($locations, $offset, $limit) : $locations;

        $totalLocations     = count($locations);
        $processedLocations = 0;
        $allPosts           = [];
        $savedPostCount     = 0;
        $locationsSummary   = [];
        $rawResponses       = [];
        $errors             = [];

        foreach ($locationsToProcess as $loc) {
            $accId = $loc['account_id'];
            $locId = $loc['location_id'];
            $centreTitle = $loc['centre'] ?? 'Unknown Centre';

            try {
                $fetchResult = $this->fetchPostsForLocation($accId, $locId, $accessToken);
                $posts = $fetchResult['posts'];
                $postCount = count($posts);

                if (!empty($fetchResult['raw_responses'])) {
                    $rawResponses[$locId] = $fetchResult['raw_responses'];
                }

                foreach ($posts as &$post) {
                    $post['account_id']  = $accId;
                    $post['location_id'] = $locId;
                    $post['centre']      = $centreTitle;
                    $post['place_id']    = $loc['place_id'] ?? null;

                    // Insert or update into Post model with relation to Center via place_id
                    try {
                        $savedPost = $this->savePost($post, $loc['place_id'] ?? null, $locId);
                        if ($savedPost) {
                            $savedPostCount++;
                            $post['saved_post_id']      = $savedPost->id;
                            $post['matched_center_id']  = $savedPost->center_id;
                        }
                    } catch (\Exception $e) {
                        Log::warning("Could not persist GMB Post {$post['post_id']}: " . $e->getMessage());
                    }

                    $allPosts[] = $post;
                }
                unset($post);

                $locationsSummary[] = [
                    'account_id'  => $accId,
                    'location_id' => $locId,
                    'centre'      => $centreTitle,
                    'place_id'    => $loc['place_id'] ?? null,
                    'posts_count' => $postCount,
                ];

                $processedLocations++;
            } catch (\Exception $e) {
                Log::error("Error syncing GBP posts for Account {$accId}, Location {$locId}: " . $e->getMessage());
                $errors[] = [
                    'account_id'  => $accId,
                    'location_id' => $locId,
                    'centre'      => $centreTitle,
                    'error'       => $e->getMessage(),
                ];
            }

            usleep(200000); // 200ms delay between locations
        }

        $response = [
            'status'              => empty($errors) ? 'success' : 'partial_success',
            'message'             => "Fetched " . count($allPosts) . " GMB posts across {$processedLocations} locations. Inserted/Updated: {$savedPostCount}.",
            'total_locations'     => $totalLocations,
            'processed_locations' => $processedLocations,
            'total_posts_found'   => count($allPosts),
            'total_posts_saved'   => $savedPostCount,
            'filters_applied'     => [
                'account_id'  => $filterAccountId,
                'location_id' => $filterLocationId,
                'offset'      => $offset,
                'limit'       => $limit,
            ],
            'posts'               => $allPosts,
            'locations_summary'   => $locationsSummary,
            'raw_responses'       => $rawResponses,
            'errors'              => $errors,
        ];

        if ($request->has('dd') || $request->has('debug')) {
            dd($response);
        }

        return redirect()->route('admin-gmb-posts')->with('message', "Fetched " . count($allPosts) . " GMB posts across {$processedLocations} locations. Inserted/Updated: {$savedPostCount}.");
    }

    /**
     * Admin Google My Business (GMB) Posts Dashboard & Listing
     */
    public function adminGmbPosts(Request $request)
    {
        $token = $this->getAccessToken();
        $isConnected = !empty($token);

        $locations = $this->getLocations();
        $accounts = self::$accountIds;

        $stats = [
            'total_posts'     => 0,
            'active_posts'    => 0,
            'total_offers'    => 0,
            'total_events'    => 0,
            'total_standard'  => 0,
            'total_locations' => count($locations),
            'total_accounts'  => count($accounts),
        ];

        $centers = collect();
        $posts = null;

        try {
            $stats['total_posts']    = Post::count();
            $stats['active_posts']   = Post::where('status', 1)->count();
            $stats['total_offers']   = Post::where('topic_type', 'OFFER')->count();
            $stats['total_events']   = Post::where('topic_type', 'EVENT')->count();
            $stats['total_standard'] = Post::where('topic_type', 'STANDARD')->count();

            $query = Post::with('center');

            if ($request->filled('topic_type') && strtolower($request->topic_type) !== 'all') {
                $query->where('topic_type', strtoupper($request->topic_type));
            }

            if ($request->filled('center_id')) {
                $query->where(function ($q) use ($request) {
                    $q->where('center_id', $request->center_id)
                      ->orWhere('place_id', $request->center_id);
                });
            }

            if ($request->filled('status')) {
                $query->where('status', (int)$request->status);
            }

            if ($request->filled('search')) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->where('summary', 'like', "%{$term}%")
                      ->orWhere('centre_title', 'like', "%{$term}%")
                      ->orWhere('post_id', 'like', "%{$term}%")
                      ->orWhere('account_id', 'like', "%{$term}%")
                      ->orWhere('location_id', 'like', "%{$term}%")
                      ->orWhereHas('center', function ($cq) use ($term) {
                          $cq->where('name', 'like', "%{$term}%")
                            ->orWhere('title', 'like', "%{$term}%");
                      });
                });
            }

            $dbPosts = $query->latest('create_time')->latest('id')->paginate(20);

            if ($dbPosts->total() > 0 || $request->hasAny(['search', 'topic_type', 'center_id', 'status'])) {
                $posts = $dbPosts;
            }

            $centers = Center::select('id', 'name', 'place_id')->orderBy('name', 'asc')->get();
        } catch (\Exception $e) {
            Log::warning("adminGmbPosts DB query notice: " . $e->getMessage());
        }

        if (empty($posts)) {
            // Provide sample posts paginator if table is empty or DB offline
            $posts = get_sample_gmb_posts(20);
            $stats['total_posts'] = $posts->total();
            $stats['active_posts'] = $posts->total();
            $stats['total_offers'] = 2;
            $stats['total_events'] = 2;
            $stats['total_standard'] = 2;
        }

        return view('administrator.posts.index', compact('isConnected', 'stats', 'posts', 'locations', 'accounts', 'centers'));
    }

    public function bulkPostOnGoogle(Request $request)
    {

    }

    /**
     * Toggle post active/hidden status
     */
    public function togglePostStatus(Request $request, $id)
    {
        try {
            $post = Post::findOrFail($id);
            $post->status = $post->status == 1 ? 0 : 1;
            $post->save();

            $statusText = $post->status == 1 ? 'activated' : 'hidden';
            return redirect()->back()->with('message', "Post #{$post->id} has been {$statusText} successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Unable to update post status: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete post record and remove from Google Business Profile if live
     */
    public function deletePost(Request $request, $id)
    {
        try {
            $post = Post::findOrFail($id);
            $token = $this->getAccessToken();
            $resourceName = $post->name;

            if (empty($resourceName) && !empty($post->account_id) && !empty($post->location_id)) {
                $gId = $post->google_post_id ?: $post->post_id;
                if ($gId && !str_starts_with($gId, 'draft_')) {
                    $resourceName = "accounts/{$post->account_id}/locations/{$post->location_id}/localPosts/{$gId}";
                }
            }

            if (!empty($token) && !empty($resourceName) && !str_starts_with($resourceName, 'draft_')) {
                $apiUrl = "https://mybusiness.googleapis.com/v4/" . ltrim($resourceName, '/');
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $apiUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Authorization: Bearer ' . $token,
                    'Content-Type: application/json',
                    'Accept: application/json',
                ]);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                curl_exec($ch);
                curl_close($ch);
            }

            $post->delete();

            return redirect()->back()->with('message', "Post #{$id} has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Unable to delete post: ' . $e->getMessage()]);
        }
    }
}
