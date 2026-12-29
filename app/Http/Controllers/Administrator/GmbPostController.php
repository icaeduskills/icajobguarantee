<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Center;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class GmbPostController extends ReviewController
{
    /**
     * Automatically route bulk publishes above this place count to the scheduled task pipeline.
     */
    public const SCHEDULE_PLACE_THRESHOLD = 5;

    /**
     * Default number of places processed per scheduled batch run.
     */
    public const SCHEDULE_BATCH_SIZE = 10;

    /**
     * Admin GMB Posts Dashboard & Listing
     */
    public function index(Request $request)
    {
        $token = $this->getAccessToken();
        $isConnected = !empty($token);

        $locations = $this->getLocations();
        $accounts = self::$accountIds;

        // Statistics
        $stats = [
            'total_posts'     => 0,
            'active_posts'    => 0,
            'draft_posts'     => 0,
            'scheduled_posts' => 0,
            'total_offers'    => 0,
            'total_events'    => 0,
            'total_standard'  => 0,
            'total_locations' => count($locations),
            'total_accounts'  => count($accounts),
        ];

        $centers = collect();
        $posts = null;

        try {
            $stats['total_posts']     = Post::count();
            $stats['active_posts']    = Post::where('status', 1)->whereNotIn('state', ['DRAFT', 'SCHEDULED'])->count();
            $stats['draft_posts']     = Post::where(function ($q) {
                $q->where('state', 'DRAFT')
                  ->orWhere(function ($sq) {
                      $sq->where('status', 0)->where('state', '!=', 'SCHEDULED');
                  });
            })->count();
            $stats['scheduled_posts'] = Post::where('state', 'SCHEDULED')->count();
            $stats['total_offers']    = Post::where('topic_type', 'OFFER')->count();
            $stats['total_events']    = Post::where('topic_type', 'EVENT')->count();
            $stats['total_standard']  = Post::where('topic_type', 'STANDARD')->count();

            $query = Post::with('center');

            // Quick Filter Tabs (drafts, scheduled, published, offers, events)
            $tab = $request->input('tab');
            if ($tab === 'drafts') {
                $query->where(function ($q) {
                    $q->where('state', 'DRAFT')
                      ->orWhere(function ($sq) {
                          $sq->where('status', 0)->where('state', '!=', 'SCHEDULED');
                      });
                });
            } elseif ($tab === 'scheduled') {
                $query->where('state', 'SCHEDULED');
            } elseif ($tab === 'published') {
                $query->where('status', 1)->whereNotIn('state', ['DRAFT', 'SCHEDULED']);
            } elseif ($tab === 'offers') {
                $query->where('topic_type', 'OFFER');
            } elseif ($tab === 'events') {
                $query->where('topic_type', 'EVENT');
            }

            // Filter by topic type
            if ($request->filled('topic_type') && strtolower($request->topic_type) !== 'all') {
                $query->where('topic_type', strtoupper($request->topic_type));
            }

            // Filter by Center
            if ($request->filled('center_id')) {
                $query->where(function ($q) use ($request) {
                    $q->where('center_id', $request->center_id)
                      ->orWhere('place_id', $request->center_id);
                });
            }

            // Filter by Status / State
            if ($request->filled('status')) {
                if ($request->status === 'scheduled') {
                    $query->where('state', 'SCHEDULED');
                } elseif ($request->status === 'draft') {
                    $query->where(function ($q) {
                        $q->where('state', 'DRAFT')
                          ->orWhere(function ($sq) {
                              $sq->where('status', 0)->where('state', '!=', 'SCHEDULED');
                          });
                    });
                } else {
                    $query->where('status', (int)$request->status);
                    if ((int)$request->status === 1) {
                        $query->whereNotIn('state', ['DRAFT', 'SCHEDULED']);
                    }
                }
            }

            // Search filter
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

            if ($dbPosts->total() > 0 || $request->hasAny(['search', 'topic_type', 'center_id', 'status', 'tab'])) {
                $posts = $dbPosts;

                // Auto-heal any loaded post whose search_url is empty in the database
                foreach ($dbPosts as $p) {
                    if (empty($p->getAttributes()['search_url'])) {
                        try {
                            $p->search_url = $this->generateGoogleSearchUrl($p);
                            $p->save();
                        } catch (\Exception $e) {
                            // Non-fatal if offline/read-only
                        }
                    }
                }
            }

            $centers = Center::select('id', 'name', 'place_id', 'city', 'state_id')->orderBy('name', 'asc')->get();
        } catch (\Exception $e) {
            Log::warning("GmbPostController DB query notice: " . $e->getMessage());
        }

        // Fallback sample posts if database table is empty or offline
        if (empty($posts)) {
            $posts = get_sample_gmb_posts(20);
            $stats['total_posts'] = $posts->total();
            $stats['active_posts'] = $posts->total();
            $stats['draft_posts'] = 0;
            $stats['total_offers'] = 2;
            $stats['total_events'] = 2;
            $stats['total_standard'] = 2;
        }

        // Build unified Business Places list for the Bulk Post Popup
        $businessPlaces = $this->buildBusinessPlacesList($centers, $locations);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'is_connected'    => $isConnected,
                'stats'           => $stats,
                'posts'           => $posts,
                'locations'       => $locations,
                'business_places' => $businessPlaces,
            ]);
        }

        return view('administrator.posts.index', compact(
            'isConnected',
            'stats',
            'posts',
            'locations',
            'accounts',
            'centers',
            'businessPlaces'
        ));
    }

    /**
     * Build unified list of business places from Centers DB table & Google Locations
     */
    private function buildBusinessPlacesList($centers, $locations)
    {
        $places = [];
        $addedKeys = [];

        // 1. Add Centers from Database
        if ($centers && $centers->count() > 0) {
            foreach ($centers as $c) {
                $key = $c->place_id ?: ('center_' . $c->id);
                if (!isset($addedKeys[$key])) {
                    $places[] = [
                        'type'        => 'center',
                        'id'          => $c->id,
                        'place_id'    => $c->place_id,
                        'name'        => $c->name,
                        'city'        => $c->city ?: 'Kolkata',
                        'zone'        => 'ICA Center',
                        'account_id'  => null,
                        'location_id' => null,
                    ];
                    $addedKeys[$key] = true;
                }
            }
        }

        // 2. Add or complement with Google Sheet / GBP Locations
        if (!empty($locations) && is_array($locations)) {
            foreach ($locations as $loc) {
                $placeId = $loc['place_id'] ?? '';
                $key = $placeId ?: ('loc_' . ($loc['location_id'] ?? ''));

                if (!empty($key) && !isset($addedKeys[$key])) {
                    $accId = $loc['account_id'] ?? '';
                    $zoneName = self::$accountIds[$accId] ?? 'Google Profile';

                    $places[] = [
                        'type'        => 'gmb_location',
                        'id'          => null,
                        'place_id'    => $placeId,
                        'name'        => $loc['centre'] ?? 'ICA Center',
                        'city'        => $loc['city'] ?? '',
                        'zone'        => $zoneName,
                        'account_id'  => $accId,
                        'location_id' => $loc['location_id'] ?? '',
                    ];
                    $addedKeys[$key] = true;
                }
            }
        }

        // Fallback sample places if empty
        if (empty($places)) {
            $places = [
                ['type' => 'center', 'id' => 2, 'place_id' => 'ChIJDelhiCenterSample', 'name' => 'ICA Edu Skills - Delhi South Ext', 'city' => 'Delhi', 'zone' => 'ICA North Zone', 'account_id' => null, 'location_id' => null],
                ['type' => 'center', 'id' => 3, 'place_id' => 'ChIJMumbaiCenterSample', 'name' => 'ICA Edu Skills - Mumbai Andheri', 'city' => 'Mumbai', 'zone' => 'ICA West Zone', 'account_id' => null, 'location_id' => null],
                ['type' => 'center', 'id' => 4, 'place_id' => 'ChIJBengaluruCenterSample', 'name' => 'ICA Edu Skills - Bengaluru Center', 'city' => 'Bengaluru', 'zone' => 'ICA South Zone', 'account_id' => null, 'location_id' => null],
                ['type' => 'center', 'id' => 5, 'place_id' => 'ChIJPuneCenterSample', 'name' => 'ICA Edu Skills - Pune Shivaji Nagar', 'city' => 'Pune', 'zone' => 'ICA West Zone', 'account_id' => null, 'location_id' => null],
            ];
        }

        return $places;
    }

    /**
     * Create Bulk GMB Posts as DRAFT for all selected business places
     */
    public function bulkCreateDraft(Request $request)
    {
        $request->validate([
            'places'     => 'required|array|min:1',
            'topic_type' => 'required|in:STANDARD,OFFER,EVENT',
            'summary'    => 'required|string|max:3000',
        ], [
            'places.required' => 'Please select at least one business place / center.',
            'summary.required' => 'Please enter post summary / body text.',
        ]);

        $selectedPlaces = $request->input('places', []);
        $topicType      = strtoupper($request->input('topic_type', 'STANDARD'));
        $summary        = trim($request->input('summary'));

        // Handle Image Upload or Image URL
        $featuredImage = null;
        if ($request->hasFile('featured_image_file')) {
            $file = $request->file('featured_image_file');
            $uploadFolder = public_path('upload/' . date('Y-m-d'));
            if (!File::isDirectory($uploadFolder)) {
                File::makeDirectory($uploadFolder, 0755, true, true);
            }
            $filename = 'gmb_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadFolder, $filename);
            $featuredImage = url('public/upload/' . date('Y-m-d') . '/' . $filename);
        } elseif ($request->filled('featured_image_url')) {
            $featuredImage = trim($request->input('featured_image_url'));
        }

        // Call to action
        $ctaActionType = $request->input('cta_action_type');
        $ctaUrl        = $this->sanitizePublicUrl($request->input('cta_url'), '/courses');
        $callToAction  = null;
        if ($ctaActionType && $ctaActionType !== 'NONE') {
            $callToAction = [
                'actionType' => $ctaActionType,
                'url'        => $ctaUrl,
            ];
        }

        // Special Offer payload
        $offerData = null;
        if ($topicType === 'OFFER') {
            $offerData = [
                'couponCode'      => trim($request->input('coupon_code', '')),
                'redeemOnlineUrl' => $ctaUrl ?: url('/courses'),
                'termsConditions' => trim($request->input('terms_conditions', '')),
                'validFrom'       => $request->input('offer_valid_from'),
                'validTo'         => $request->input('offer_valid_to'),
            ];
        }

        // Special Event payload
        $eventData = null;
        if ($topicType === 'EVENT') {
            $eventData = [
                'title'    => trim($request->input('event_title', 'Special Workshop / Event')),
                'schedule' => [
                    'startDate' => $request->input('event_start_date'),
                    'endDate'   => $request->input('event_end_date'),
                ],
            ];
        }

        $resolved = $this->resolveSelectedPlaces($selectedPlaces);
        $resolvedPlaces = $resolved['places'];
        $selectedPlaces = $resolved['identifiers'];

        $placesCount = count($resolvedPlaces);
        if ($placesCount === 0) {
            return redirect()->back()->withErrors(['error' => 'Please select at least one valid business place / center.']);
        }

        $isGroup = ($placesCount > 1);

        if ($isGroup) {
            $firstTitle = $resolvedPlaces[0]['centre_title'];
            $displayTitle = "{$placesCount} Business Places ({$firstTitle} + " . ($placesCount - 1) . " more)";
            $uniquePostId = 'draft_group_' . time() . '_' . Str::lower(Str::random(8));
        } else {
            $displayTitle = $resolvedPlaces[0]['centre_title'];
            $uniquePostId = 'draft_' . time() . '_' . Str::lower(Str::random(8));
        }

        $firstPlace = $resolvedPlaces[0];
        $initialSearchUrl = $this->generateGoogleSearchUrl((object)[
            'place_id'     => $firstPlace['place_id'],
            'centre_title' => $firstPlace['centre_title'],
            'center_id'    => $firstPlace['center_id'],
        ]);

        $rawPayload = $this->buildPlacesRawPayload($resolvedPlaces, $selectedPlaces);

        try {
            Post::create([
                'post_id'         => $uniquePostId,
                'google_post_id'  => $uniquePostId,
                'topic_type'      => $topicType,
                'state'           => 'DRAFT',
                'status'          => 0, // 0 = draft / proofreading pending
                'summary'         => $summary,
                'centre_title'    => $displayTitle,
                'center_id'       => $firstPlace['center_id'],
                'place_id'        => $firstPlace['place_id'],
                'account_id'      => $firstPlace['account_id'],
                'location_id'     => $firstPlace['location_id'],
                'search_url'      => $initialSearchUrl,
                'featured_image'  => $featuredImage,
                'media'           => $featuredImage ? [['media_format' => 'PHOTO', 'google_url' => $featuredImage]] : [],
                'call_to_action'  => $callToAction,
                'cta_action_type' => $ctaActionType && $ctaActionType !== 'NONE' ? $ctaActionType : null,
                'cta_url'         => $ctaUrl,
                'offer'           => $offerData,
                'event'           => $eventData,
                'raw'             => $rawPayload,
                'source'          => 'admin_draft',
                'create_time'     => Carbon::now(),
            ]);

            $msg = "Successfully created Draft post for {$placesCount} business place(s)! You can now proofread it once and publish directly across all selected Google Business Profiles.";
            return redirect()->route('admin-gmb-posts', ['tab' => 'drafts'])->with('message', $msg);
        } catch (\Exception $e) {
            Log::error("Failed to create draft GMB post: " . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Failed to create draft GMB post: ' . $e->getMessage()]);
        }
    }

    /**
     * Bulk Publish selected posts or all draft posts (syncs with Google GBP API if connected)
     */
    public function bulkPublish(Request $request)
    {
        $selectedIds = $request->input('selected_posts', []);
        $publishAllDrafts = $request->boolean('all_drafts', false);

        try {
            $query = Post::query();

            if ($publishAllDrafts) {
                $query->where(function ($q) {
                    $q->where('state', 'DRAFT')
                      ->orWhere(function ($sq) {
                          $sq->where('status', 0)->where('state', '!=', 'SCHEDULED');
                      });
                });
            } elseif (!empty($selectedIds)) {
                $query->whereIn('id', $selectedIds);
            } else {
                return redirect()->back()->withErrors(['error' => 'Please select at least one post to publish.']);
            }

            $postsToPublish = $query->get();
            if ($postsToPublish->isEmpty()) {
                return redirect()->back()->withErrors(['error' => 'No matching posts found to publish.']);
            }

            $accessToken = $this->getAccessToken();
            $isConnected = !empty($accessToken);

            $singlePostsCount = $postsToPublish->filter(fn ($p) => !($p->is_group && $p->places_count > 1))->count();
            $scheduleSingles = $this->shouldScheduleBatch($singlePostsCount, $request);

            $publishedGbpCount = 0;
            $localCount        = 0;
            $scheduledPosts    = 0;
            $scheduledPlaces   = 0;
            $gbpErrors         = [];

            foreach ($postsToPublish as $post) {
                if (strtoupper((string) $post->state) === 'SCHEDULED') {
                    $scheduledPosts++;
                    $scheduledPlaces += max(1, (int) ($post->raw['scheduled_total'] ?? $post->places_count));
                    continue;
                }

                // If this is a grouped draft post, schedule large batches or publish small ones directly
                if ($post->is_group && $post->places_count > 1) {
                    if ($this->shouldScheduleBatch((int) $post->places_count, $request)) {
                        $scheduled = $this->schedulePostForPublishing($post);
                        $scheduledPosts++;
                        $scheduledPlaces += (int) ($scheduled->raw['scheduled_total'] ?? $post->places_count);
                        continue;
                    }

                    $groupRes = $this->publishGroupedPostToGoogle($post, $accessToken);
                    $localCount += $groupRes['total'];
                    $publishedGbpCount += $groupRes['google_count'];
                    if (!empty($groupRes['google_errors'])) {
                        $gbpErrors = array_merge($gbpErrors, $groupRes['google_errors']);
                    }
                    continue;
                }

                if ($scheduleSingles) {
                    $this->schedulePostForPublishing($post);
                    $scheduledPosts++;
                    $scheduledPlaces++;
                    continue;
                }

                // If Google Account is connected, attempt to publish directly to Google Business Profile!
                if ($isConnected) {
                    $gbpResult = $this->sendPostToGoogle($post, $accessToken);
                    if ($gbpResult['success']) {
                        $publishedGbpCount++;
                    } else {
                        $gbpErrors[] = ($post->centre_title ?: 'Center') . ': ' . ($gbpResult['error'] ?? 'API Error');
                    }
                }

                // Ensure search_url is never null
                if (empty($post->search_url) || !str_contains($post->search_url, 'http')) {
                    $post->search_url = $this->generateGoogleSearchUrl($post);
                }

                $post->state       = 'LIVE';
                $post->status      = 1;
                $post->update_time = Carbon::now();
                $post->save();

                $localCount++;
            }

            if ($scheduledPosts > 0 && $localCount === 0) {
                $msg = "Scheduled {$scheduledPosts} post batch(es) ({$scheduledPlaces} total business places) for background publishing via Laravel's scheduled task so the request will not time out.";
                return redirect()->route('admin-gmb-posts', ['tab' => 'scheduled'])->with('message', $msg);
            }

            $msg = "Successfully published {$localCount} post(s) live.";
            if ($scheduledPosts > 0) {
                $msg .= " Additionally scheduled {$scheduledPosts} large batch(es) ({$scheduledPlaces} places) for background publishing.";
            }
            if ($isConnected) {
                if ($publishedGbpCount > 0) {
                    $msg .= " ({$publishedGbpCount} posted directly to Google Business Profile!).";
                }
                if (!empty($gbpErrors)) {
                    $msg .= " Note: Some posts could not be synced to Google: " . implode('; ', array_slice($gbpErrors, 0, 2)) . " (fallback search links were generated).";
                }
            } else {
                $msg .= " (Note: Google Account is disconnected, so posts were published on the web portal with Google Maps links. Please connect your Google account in the top bar to push posts directly to Google Business Profile).";
            }

            return redirect()->route('admin-gmb-posts', $scheduledPosts > 0 ? ['tab' => 'scheduled'] : [])->with('message', $msg);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Error publishing posts: ' . $e->getMessage()]);
        }
    }

    /**
     * Unified Bulk Actions handler (publish, draft, delete)
     */
    public function bulkAction(Request $request)
    {
        $action = $request->input('action');
        $selectedIds = $request->input('selected_posts', []);

        if (empty($selectedIds)) {
            return redirect()->back()->withErrors(['error' => 'Please select at least one post to perform this action.']);
        }

        try {
            if ($action === 'publish') {
                return $this->bulkPublish($request);
            } elseif ($action === 'draft') {
                $count = Post::whereIn('id', $selectedIds)->update([
                    'state'       => 'DRAFT',
                    'status'      => 0,
                    'update_time' => Carbon::now(),
                ]);
                $msg = "Successfully marked {$count} post(s) as Draft.";
            } elseif ($action === 'delete') {
                $postsToDelete = Post::whereIn('id', $selectedIds)->get();
                $deletedGoogleCount = 0;
                $accessToken = $this->getAccessToken();

                foreach ($postsToDelete as $p) {
                    $isGooglePost = (!empty($p->name) && str_contains($p->name, 'localPosts'))
                        || (!empty($p->google_post_id) && !str_starts_with($p->google_post_id, 'draft_'))
                        || ($p->source === 'google')
                        || ($p->is_google_synced);

                    if ($isGooglePost && !empty($accessToken)) {
                        $delRes = $this->deletePostFromGoogle($p, $accessToken);
                        if ($delRes['success']) {
                            $deletedGoogleCount++;
                        }
                    }

                    $p->delete();
                }

                $msg = "Successfully deleted " . count($postsToDelete) . " post(s).";
                if ($deletedGoogleCount > 0) {
                    $msg .= " ({$deletedGoogleCount} post(s) also automatically removed from live Google Business Profile).";
                }
            } else {
                return redirect()->back()->withErrors(['error' => 'Invalid bulk action selected.']);
            }

            return redirect()->back()->with('message', $msg);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Bulk action failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Resolve selected business place identifiers into normalized place detail arrays.
     */
    protected function resolveSelectedPlaces(array $selectedPlaces, array $existingDetails = []): array
    {
        $allCenters = Center::all()->keyBy('id');
        $allCentersByPlace = $allCenters
            ->filter(fn ($c) => !empty($c->place_id))
            ->keyBy('place_id');
        $locationsList = $this->getLocations();
        $locationsByPlace = collect($locationsList)
            ->filter(fn ($l) => !empty($l['place_id']))
            ->keyBy('place_id');
        $locationsByLocationId = collect($locationsList)
            ->filter(fn ($l) => !empty($l['location_id']))
            ->keyBy('location_id');

        $existingByIdentifier = [];
        $existingByCenterId = [];
        $existingByPlaceId = [];
        foreach ($existingDetails as $detail) {
            if (!is_array($detail)) {
                continue;
            }
            if (isset($detail['identifier']) && $detail['identifier'] !== '') {
                $existingByIdentifier[(string) $detail['identifier']] = $detail;
            }
            if (!empty($detail['center_id'])) {
                $existingByCenterId[(int) $detail['center_id']] = $detail;
            }
            if (!empty($detail['place_id'])) {
                $existingByPlaceId[(string) $detail['place_id']] = $detail;
            }
        }

        $resolvedPlaces = [];
        $identifiers = [];
        $seenKeys = [];

        foreach ($selectedPlaces as $placeIdentifier) {
            if (is_null($placeIdentifier) || trim((string) $placeIdentifier) === '') {
                continue;
            }

            $rawId = trim((string) $placeIdentifier);
            $centerId = null;
            $placeId = null;
            $centreTitle = null;
            $accountId = null;
            $locationId = null;

            if (is_numeric($rawId)) {
                $centerId = (int) $rawId;
                if (isset($allCenters[$centerId])) {
                    $c = $allCenters[$centerId];
                    $placeId = $c->place_id ?: null;
                    $centreTitle = $c->name;
                } elseif (isset($existingByCenterId[$centerId])) {
                    $prev = $existingByCenterId[$centerId];
                    $placeId = $prev['place_id'] ?? null;
                    $centreTitle = $prev['centre_title'] ?? null;
                    $accountId = $prev['account_id'] ?? null;
                    $locationId = $prev['location_id'] ?? null;
                }
            } elseif (str_starts_with($rawId, 'loc:')) {
                $locKey = substr($rawId, 4);
                $locationId = $locKey;
                if (isset($locationsByLocationId[$locKey])) {
                    $loc = $locationsByLocationId[$locKey];
                    $placeId = $loc['place_id'] ?? null;
                    $centreTitle = $loc['centre'] ?? null;
                    $accountId = $loc['account_id'] ?? null;
                    if (!empty($placeId) && isset($allCentersByPlace[$placeId])) {
                        $centerId = $allCentersByPlace[$placeId]->id;
                        $centreTitle = $allCentersByPlace[$placeId]->name;
                    }
                } elseif (isset($existingByIdentifier[$rawId])) {
                    $prev = $existingByIdentifier[$rawId];
                    $centerId = $prev['center_id'] ?? null;
                    $placeId = $prev['place_id'] ?? null;
                    $centreTitle = $prev['centre_title'] ?? null;
                    $accountId = $prev['account_id'] ?? null;
                }
            } else {
                $placeId = $rawId;
                if (isset($allCentersByPlace[$placeId])) {
                    $c = $allCentersByPlace[$placeId];
                    $centerId = $c->id;
                    $centreTitle = $c->name;
                } elseif (isset($locationsByPlace[$placeId])) {
                    $loc = $locationsByPlace[$placeId];
                    $centreTitle = $loc['centre'] ?? 'ICA Center';
                    $accountId = $loc['account_id'] ?? null;
                    $locationId = $loc['location_id'] ?? null;
                } elseif (isset($existingByPlaceId[$placeId])) {
                    $prev = $existingByPlaceId[$placeId];
                    $centerId = $prev['center_id'] ?? null;
                    $centreTitle = $prev['centre_title'] ?? null;
                    $accountId = $prev['account_id'] ?? null;
                    $locationId = $prev['location_id'] ?? null;
                } elseif (isset($existingByIdentifier[$rawId])) {
                    $prev = $existingByIdentifier[$rawId];
                    $centerId = $prev['center_id'] ?? null;
                    $placeId = $prev['place_id'] ?? $rawId;
                    $centreTitle = $prev['centre_title'] ?? null;
                    $accountId = $prev['account_id'] ?? null;
                    $locationId = $prev['location_id'] ?? null;
                }
            }

            if (empty($accountId) || empty($locationId)) {
                if (!empty($placeId) && isset($locationsByPlace[$placeId])) {
                    $accountId = $accountId ?: ($locationsByPlace[$placeId]['account_id'] ?? null);
                    $locationId = $locationId ?: ($locationsByPlace[$placeId]['location_id'] ?? null);
                }
            }

            if (!$centreTitle && isset($existingByIdentifier[$rawId]['centre_title'])) {
                $centreTitle = $existingByIdentifier[$rawId]['centre_title'];
            }

            $dedupeKey = $centerId
                ? 'center_' . $centerId
                : ($placeId ? 'place_' . $placeId : ($locationId ? 'loc_' . $locationId : 'id_' . $rawId));

            if (isset($seenKeys[$dedupeKey])) {
                continue;
            }
            $seenKeys[$dedupeKey] = true;

            $canonicalIdentifier = $centerId ? (string) $centerId : ($placeId ?: $rawId);
            $identifiers[] = $canonicalIdentifier;
            $resolvedPlaces[] = [
                'identifier'   => $canonicalIdentifier,
                'center_id'    => $centerId,
                'place_id'     => $placeId,
                'centre_title' => $centreTitle ?: 'ICA Edu Skills',
                'account_id'   => $accountId,
                'location_id'  => $locationId,
            ];
        }

        return [
            'places'      => $resolvedPlaces,
            'identifiers' => $identifiers,
        ];
    }

    /**
     * Build the raw JSON payload tracking target business places on a Post.
     */
    protected function buildPlacesRawPayload(array $resolvedPlaces, array $selectedIdentifiers, array $baseRaw = [], bool $preserveGoogleFields = false): array
    {
        $placesCount = count($resolvedPlaces);
        $firstTitle = $resolvedPlaces[0]['centre_title'] ?? 'ICA Edu Skills';

        $payload = $preserveGoogleFields ? $baseRaw : [];
        $payload['is_group'] = ($placesCount > 1);
        $payload['target_places'] = array_values($selectedIdentifiers);
        $payload['places_count'] = $placesCount;
        $payload['places_details'] = array_values($resolvedPlaces);
        $payload['first_place_name'] = $firstTitle;

        if (!$preserveGoogleFields) {
            unset($payload['name'], $payload['searchUrl']);
        }

        return $payload;
    }

    /**
     * Check whether a resolved place detail matches the given post location identifiers.
     */
    protected function isPlaceMatchingPost(array $placeDetail, $centerId, $placeId, $locationId): bool
    {
        if (!empty($placeId) && !empty($placeDetail['place_id']) && $placeDetail['place_id'] === $placeId) {
            return true;
        }
        if (!empty($centerId) && !empty($placeDetail['center_id']) && (int) $placeDetail['center_id'] === (int) $centerId) {
            return true;
        }
        if (!empty($locationId) && !empty($placeDetail['location_id']) && $placeDetail['location_id'] === $locationId) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether publishing should be queued into the scheduled background task.
     */
    protected function shouldScheduleBatch(int $placesCount, ?Request $request = null): bool
    {
        if ($placesCount > self::SCHEDULE_PLACE_THRESHOLD) {
            return true;
        }

        if ($request && ($request->boolean('schedule') || $request->boolean('schedule_publish'))) {
            return $placesCount >= 1;
        }

        return false;
    }

    /**
     * Extract normalized target place details from an existing Post record.
     */
    protected function extractPlacesDetailsFromPost(Post $post): array
    {
        $raw = is_array($post->raw) ? $post->raw : json_decode($post->raw ?? '[]', true);
        $placesDetails = $raw['places_details'] ?? [];

        if (empty($placesDetails)) {
            $targetPlaces = $raw['target_places'] ?? [];
            if (empty($targetPlaces)) {
                $targetPlaces = array_filter([$post->center_id ?: $post->place_id]);
            }

            if (!empty($targetPlaces)) {
                $placesDetails = $this->resolveSelectedPlaces($targetPlaces)['places'];
            }
        }

        if (empty($placesDetails)) {
            $placesDetails[] = [
                'identifier'   => $post->place_id ?: $post->center_id,
                'center_id'    => $post->center_id,
                'place_id'     => $post->place_id,
                'centre_title' => $post->centre_title ?: 'ICA Edu Skills',
                'account_id'   => $post->account_id,
                'location_id'  => $post->location_id,
            ];
        }

        return array_values($placesDetails);
    }

    /**
     * Queue a Post (single or multi-place group) for background publishing via Laravel Scheduler.
     */
    public function schedulePostForPublishing(Post $post, ?array $placesDetails = null): Post
    {
        $raw = is_array($post->raw) ? $post->raw : (json_decode($post->raw ?? '[]', true) ?: []);
        $placesDetails = $placesDetails !== null ? array_values($placesDetails) : $this->extractPlacesDetailsFromPost($post);
        $identifiers = array_values(array_map(
            fn ($p) => (string) ($p['identifier'] ?? $p['center_id'] ?? $p['place_id'] ?? ''),
            $placesDetails
        ));
        $total = count($placesDetails);
        $firstPlace = $placesDetails[0] ?? [];

        $payload = $this->buildPlacesRawPayload($placesDetails, $identifiers, $raw, false);
        $payload['schedule_status'] = 'pending';
        $payload['scheduled_at'] = Carbon::now()->toDateTimeString();
        $payload['scheduled_total'] = $total;
        $payload['scheduled_processed'] = 0;
        $payload['scheduled_google_count'] = 0;
        $payload['scheduled_failed_count'] = 0;
        $payload['batch_token'] = (string) Str::uuid();
        $payload['pending_places'] = $total > 1 ? $placesDetails : [];
        $payload['completed_places'] = [];
        $payload['failed_places'] = [];
        $payload['last_run_at'] = null;
        $payload['last_error'] = null;

        $post->state = 'SCHEDULED';
        $post->status = 0;
        $post->update_time = Carbon::now();
        if (!empty($firstPlace)) {
            $post->center_id = $firstPlace['center_id'] ?? $post->center_id;
            $post->place_id = $firstPlace['place_id'] ?? $post->place_id;
            $post->account_id = $firstPlace['account_id'] ?? $post->account_id;
            $post->location_id = $firstPlace['location_id'] ?? $post->location_id;
            $post->centre_title = $total > 1
                ? "{$total} Business Places (" . ($firstPlace['centre_title'] ?? 'ICA Edu Skills') . " + " . ($total - 1) . " more)"
                : ($firstPlace['centre_title'] ?? $post->centre_title);
        }
        $post->raw = $payload;
        $post->save();

        return $post;
    }

    /**
     * Create a dedicated scheduled batch post for newly added places on an existing live post.
     */
    protected function scheduleAdditionalPlacesBatch(Post $templatePost, array $placesDetails): Post
    {
        $firstPlace = $placesDetails[0] ?? [];
        $total = count($placesDetails);
        $uniquePostId = 'scheduled_group_' . time() . '_' . Str::lower(Str::random(8));

        $batchPost = Post::create([
            'post_id'         => $uniquePostId,
            'google_post_id'  => $uniquePostId,
            'topic_type'      => $templatePost->topic_type,
            'state'           => 'SCHEDULED',
            'status'          => 0,
            'summary'         => $templatePost->summary,
            'centre_title'    => $total > 1
                ? "{$total} Business Places (" . ($firstPlace['centre_title'] ?? 'ICA Edu Skills') . " + " . ($total - 1) . " more)"
                : ($firstPlace['centre_title'] ?? 'ICA Edu Skills'),
            'center_id'       => $firstPlace['center_id'] ?? null,
            'place_id'        => $firstPlace['place_id'] ?? null,
            'account_id'      => $firstPlace['account_id'] ?? null,
            'location_id'     => $firstPlace['location_id'] ?? null,
            'search_url'      => $this->generateGoogleSearchUrl((object)[
                'place_id'     => $firstPlace['place_id'] ?? null,
                'centre_title' => $firstPlace['centre_title'] ?? 'ICA Edu Skills',
                'center_id'    => $firstPlace['center_id'] ?? null,
            ]),
            'featured_image'  => $templatePost->featured_image,
            'media'           => $templatePost->media,
            'call_to_action'  => $templatePost->call_to_action,
            'cta_action_type' => $templatePost->cta_action_type,
            'cta_url'         => $templatePost->cta_url,
            'offer'           => $templatePost->offer,
            'event'           => $templatePost->event,
            'source'          => 'admin_draft',
            'create_time'     => Carbon::now(),
            'update_time'     => Carbon::now(),
        ]);

        return $this->schedulePostForPublishing($batchPost, $placesDetails);
    }

    /**
     * Publish a grouped draft post directly to all of its targeted Google Business Profiles
     */
    public function publishGroupedPostToGoogle(Post $post, $accessToken = null)
    {
        $accessToken = $accessToken ?: $this->getAccessToken();
        $placesDetails = $this->extractPlacesDetailsFromPost($post);

        $res = $this->publishPlacesListToGoogle($post, $placesDetails, $accessToken);

        // Delete the master draft group post now that live records have been created and published
        try {
            $post->delete();
        } catch (\Exception $e) {}

        return $res;
    }

    /**
     * Create and publish a single child Post record from a template Post and place detail.
     */
    protected function publishSinglePlaceFromTemplate(Post $templatePost, array $pDetail, ?string $accessToken = null, ?string $batchToken = null): array
    {
        $isConnected = !empty($accessToken);
        $uniquePostId = 'live_' . time() . '_' . Str::lower(Str::random(8));
        $plId   = $pDetail['place_id'] ?? null;
        $cTitle = $pDetail['centre_title'] ?? 'ICA Edu Skills';
        $cId    = $pDetail['center_id'] ?? null;
        $aId    = $pDetail['account_id'] ?? null;
        $lId    = $pDetail['location_id'] ?? null;

        $initialSearchUrl = $this->generateGoogleSearchUrl((object)[
            'place_id'     => $plId,
            'centre_title' => $cTitle,
            'center_id'    => $cId,
        ]);

        $newPost = Post::create([
            'post_id'         => $uniquePostId,
            'google_post_id'  => $uniquePostId,
            'topic_type'      => $templatePost->topic_type,
            'state'           => 'LIVE',
            'status'          => 1,
            'summary'         => $templatePost->summary,
            'centre_title'    => $cTitle,
            'center_id'       => $cId,
            'place_id'        => $plId,
            'account_id'      => $aId,
            'location_id'     => $lId,
            'search_url'      => $initialSearchUrl,
            'featured_image'  => $templatePost->featured_image,
            'media'           => $templatePost->media,
            'call_to_action'  => $templatePost->call_to_action,
            'cta_action_type' => $templatePost->cta_action_type,
            'cta_url'         => $templatePost->cta_url,
            'offer'           => $templatePost->offer,
            'event'           => $templatePost->event,
            'raw'             => $batchToken ? ['batch_token' => $batchToken] : null,
            'source'          => 'admin_publish',
            'create_time'     => Carbon::now(),
            'update_time'     => Carbon::now(),
        ]);

        $googleSuccess = false;
        $errorMsg = null;

        if ($isConnected) {
            $gbpResult = $this->sendPostToGoogle($newPost, $accessToken);
            if ($gbpResult['success']) {
                $googleSuccess = true;
            } else {
                $errorMsg = $gbpResult['error'] ?? 'API Notice';
            }
        }

        // Ensure search_url is never null
        if (empty($newPost->getAttributes()['search_url']) || !str_contains((string) $newPost->getAttributes()['search_url'], 'http')) {
            $newPost->search_url = $this->generateGoogleSearchUrl($newPost);
            $newPost->save();
        }

        return [
            'post'           => $newPost,
            'google_success' => $googleSuccess,
            'error'          => $errorMsg,
        ];
    }

    /**
     * Create and publish live Post records for each place detail in the provided list.
     */
    protected function publishPlacesListToGoogle(Post $templatePost, array $placesDetails, $accessToken = null): array
    {
        $accessToken = $accessToken ?: $this->getAccessToken();

        $createdPosts = [];
        $publishedGbpCount = 0;
        $gbpErrors = [];

        foreach ($placesDetails as $pDetail) {
            $cTitle = $pDetail['centre_title'] ?? 'ICA Edu Skills';
            try {
                $res = $this->publishSinglePlaceFromTemplate($templatePost, $pDetail, $accessToken);
                $createdPosts[] = $res['post'];
                if ($res['google_success']) {
                    $publishedGbpCount++;
                } elseif (!empty($res['error'])) {
                    $gbpErrors[] = "{$cTitle}: {$res['error']}";
                }
            } catch (\Exception $e) {
                Log::error("Failed creating live post for center {$cTitle}: " . $e->getMessage());
            }
        }

        return [
            'success'       => true,
            'total'         => count($createdPosts),
            'google_count'  => $publishedGbpCount,
            'google_errors' => $gbpErrors,
            'posts'         => $createdPosts,
        ];
    }

    /**
     * Process scheduled posts in safe time-bounded chunks (used by Artisan scheduler and manual batch endpoint).
     */
    public function processScheduledPosts(int $batchSize = self::SCHEDULE_BATCH_SIZE, int $maxSeconds = 25, ?int $onlyPostId = null): array
    {
        $lock = Cache::lock('gmb_process_scheduled_posts_lock', max(55, $maxSeconds + 30));
        if (!$lock->get()) {
            return [
                'locked'           => true,
                'processed'        => 0,
                'google_synced'    => 0,
                'failed'           => 0,
                'completed_jobs'   => 0,
                'remaining_posts'  => Post::where('state', 'SCHEDULED')->count(),
                'remaining_places' => 0,
                'errors'           => [],
                'message'          => 'Another scheduled batch is currently running.',
            ];
        }

        try {
            $startedAt = microtime(true);
            $query = Post::where('state', 'SCHEDULED');
            if ($onlyPostId) {
                $query->where('id', $onlyPostId);
            }

            $scheduledPosts = $query->orderBy('id', 'asc')->get();
            $processedInRun = 0;
            $googleSyncedInRun = 0;
            $failedInRun = 0;
            $completedJobs = 0;
            $errors = [];

            if ($scheduledPosts->isNotEmpty()) {
                $accessToken = $this->getAccessToken();

                foreach ($scheduledPosts as $scheduledPost) {
                    if ($processedInRun >= $batchSize || ($processedInRun > 0 && (microtime(true) - $startedAt) >= $maxSeconds)) {
                        break;
                    }

                    $post = Post::find($scheduledPost->id);
                    if (!$post || strtoupper((string) $post->state) !== 'SCHEDULED') {
                        continue;
                    }

                    $raw = is_array($post->raw) ? $post->raw : (json_decode($post->raw ?? '[]', true) ?: []);
                    if (($raw['schedule_status'] ?? '') === 'paused') {
                        continue;
                    }

                    $isGroupQueue = array_key_exists('pending_places', $raw) && (
                        !empty($raw['pending_places']) || !empty($raw['is_group']) || ((int) ($raw['scheduled_total'] ?? 0) > 1)
                    );

                    // Single-post scheduled item
                    if (!$isGroupQueue) {
                        $googleOk = false;
                        if (!empty($accessToken)) {
                            $gbpRes = $this->sendPostToGoogle($post, $accessToken);
                            if ($gbpRes['success']) {
                                $googleOk = true;
                                $googleSyncedInRun++;
                            } else {
                                $failedInRun++;
                                $errText = $gbpRes['error'] ?? 'API Notice';
                                $errors[] = ($post->centre_title ?: 'Center') . ': ' . $errText;
                                $raw['last_error'] = $errText;
                            }
                        }

                        if (empty($post->getAttributes()['search_url']) || !str_contains((string) $post->getAttributes()['search_url'], 'http')) {
                            $post->search_url = $this->generateGoogleSearchUrl($post);
                        }

                        $raw = is_array($post->raw) ? $post->raw : $raw;
                        $raw['schedule_status'] = 'completed';
                        $raw['scheduled_processed'] = 1;
                        $raw['scheduled_google_count'] = $googleOk ? 1 : 0;
                        $raw['last_run_at'] = Carbon::now()->toDateTimeString();
                        $raw['completed_at'] = Carbon::now()->toDateTimeString();

                        $post->state = 'LIVE';
                        $post->status = 1;
                        $post->raw = $raw;
                        $post->update_time = Carbon::now();
                        $post->save();

                        $processedInRun++;
                        $completedJobs++;
                        continue;
                    }

                    // Multi-place scheduled group item
                    $pendingPlaces = array_values($raw['pending_places'] ?? []);
                    if (empty($pendingPlaces)) {
                        $raw['schedule_status'] = 'completed';
                        $raw['completed_at'] = Carbon::now()->toDateTimeString();
                        $post->raw = $raw;
                        $post->save();
                        $post->delete();
                        $completedJobs++;
                        continue;
                    }

                    $completedPlaces = is_array($raw['completed_places'] ?? null) ? $raw['completed_places'] : [];
                    $failedPlaces = is_array($raw['failed_places'] ?? null) ? $raw['failed_places'] : [];
                    $batchToken = $raw['batch_token'] ?? ($raw['batch_token'] = (string) Str::uuid());

                    $raw['schedule_status'] = 'processing';
                    $post->raw = $raw;
                    $post->save();

                    while (!empty($pendingPlaces) && $processedInRun < $batchSize) {
                        if ($processedInRun > 0 && (microtime(true) - $startedAt) >= $maxSeconds) {
                            break;
                        }

                        $pDetail = array_shift($pendingPlaces);
                        $placeTitle = $pDetail['centre_title'] ?? 'ICA Edu Skills';

                        try {
                            $res = $this->publishSinglePlaceFromTemplate($post, $pDetail, $accessToken, $batchToken);
                            $raw['scheduled_processed'] = (int) ($raw['scheduled_processed'] ?? 0) + 1;

                            if ($res['google_success']) {
                                $googleSyncedInRun++;
                                $raw['scheduled_google_count'] = (int) ($raw['scheduled_google_count'] ?? 0) + 1;
                                $completedPlaces[] = [
                                    'centre_title'  => $placeTitle,
                                    'place_id'      => $pDetail['place_id'] ?? null,
                                    'google_synced' => true,
                                ];
                            } elseif (!empty($accessToken) && !empty($res['error'])) {
                                $failedInRun++;
                                $raw['scheduled_failed_count'] = (int) ($raw['scheduled_failed_count'] ?? 0) + 1;
                                $raw['last_error'] = "{$placeTitle}: {$res['error']}";
                                $errors[] = $raw['last_error'];
                                $failedPlaces[] = [
                                    'centre_title' => $placeTitle,
                                    'place_id'     => $pDetail['place_id'] ?? null,
                                    'error'        => $res['error'],
                                ];
                            } else {
                                $completedPlaces[] = [
                                    'centre_title'  => $placeTitle,
                                    'place_id'      => $pDetail['place_id'] ?? null,
                                    'google_synced' => false,
                                ];
                            }
                        } catch (\Throwable $e) {
                            $failedInRun++;
                            $raw['scheduled_processed'] = (int) ($raw['scheduled_processed'] ?? 0) + 1;
                            $raw['scheduled_failed_count'] = (int) ($raw['scheduled_failed_count'] ?? 0) + 1;
                            $raw['last_error'] = "{$placeTitle}: {$e->getMessage()}";
                            $errors[] = $raw['last_error'];
                            $failedPlaces[] = [
                                'centre_title' => $placeTitle,
                                'place_id'     => $pDetail['place_id'] ?? null,
                                'error'        => $e->getMessage(),
                            ];
                            Log::error("Scheduled GMB publish error for {$placeTitle}: " . $e->getMessage());
                        }

                        // Persist after each place so progress is never lost if interrupted
                        $raw['pending_places'] = array_values($pendingPlaces);
                        $raw['completed_places'] = $completedPlaces;
                        $raw['failed_places'] = $failedPlaces;
                        $raw['last_run_at'] = Carbon::now()->toDateTimeString();
                        $post->raw = $raw;
                        $post->update_time = Carbon::now();
                        $post->save();

                        $processedInRun++;
                    }

                    if (empty($pendingPlaces)) {
                        $raw['schedule_status'] = 'completed';
                        $raw['completed_at'] = Carbon::now()->toDateTimeString();
                        $post->raw = $raw;
                        $post->save();
                        $post->delete();
                        $completedJobs++;
                    } else {
                        $raw['schedule_status'] = 'pending';
                        $post->raw = $raw;
                        $post->save();
                    }
                }
            }

            $remainingPostsCollection = Post::where('state', 'SCHEDULED')->get();
            $remainingPlaces = 0;
            foreach ($remainingPostsCollection as $remPost) {
                $remRaw = is_array($remPost->raw) ? $remPost->raw : (json_decode($remPost->raw ?? '[]', true) ?: []);
                if (array_key_exists('pending_places', $remRaw) && is_array($remRaw['pending_places'])) {
                    $remainingPlaces += count($remRaw['pending_places']);
                } else {
                    $remainingPlaces += 1;
                }
            }

            return [
                'locked'           => false,
                'processed'        => $processedInRun,
                'google_synced'    => $googleSyncedInRun,
                'failed'           => $failedInRun,
                'completed_jobs'   => $completedJobs,
                'remaining_posts'  => $remainingPostsCollection->count(),
                'remaining_places' => $remainingPlaces,
                'errors'           => array_slice($errors, 0, 5),
                'message'          => "Processed {$processedInRun} place(s). Remaining: {$remainingPlaces} place(s) across {$remainingPostsCollection->count()} scheduled batch(es).",
            ];
        } finally {
            $lock->release();
        }
    }

    /**
     * Trigger a single safe background-style batch from the admin UI or AJAX progress runner.
     */
    public function processScheduledBatch(Request $request)
    {
        @set_time_limit(120);

        $onlyPostId = $request->input('post_id') ? (int) $request->input('post_id') : null;
        $batchSize = max(1, min(20, (int) $request->input('batch', self::SCHEDULE_BATCH_SIZE)));

        $result = $this->processScheduledPosts($batchSize, 20, $onlyPostId);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($result);
        }

        if (!empty($result['locked'])) {
            return redirect()->back()->with('message', $result['message']);
        }

        $msg = "Processed {$result['processed']} place(s)";
        if ($result['google_synced'] > 0) {
            $msg .= " ({$result['google_synced']} pushed to Google Business Profile)";
        }
        $msg .= ". Remaining scheduled: {$result['remaining_places']} place(s) across {$result['remaining_posts']} batch(es).";
        if (!empty($result['errors'])) {
            $msg .= ' Notices: ' . implode('; ', array_slice($result['errors'], 0, 2));
        }

        $targetTab = ($result['remaining_posts'] ?? 0) > 0 ? 'scheduled' : 'published';
        return redirect()->route('admin-gmb-posts', ['tab' => $targetTab])->with('message', $msg);
    }

    /**
     * Cancel a scheduled batch and move remaining unpublished places back to Draft.
     */
    public function cancelScheduledPost(Request $request, $id)
    {
        try {
            $post = Post::find($id);
            if (!$post) {
                $post = Post::where('post_id', $id)->orWhere('google_post_id', $id)->orWhere('uuid', $id)->first();
            }

            if (!$post || strtoupper((string) $post->state) !== 'SCHEDULED') {
                return redirect()->route('admin-gmb-posts')->withErrors(['error' => "Scheduled post #{$id} was not found or already completed."]);
            }

            $raw = is_array($post->raw) ? $post->raw : (json_decode($post->raw ?? '[]', true) ?: []);
            $pendingPlaces = is_array($raw['pending_places'] ?? null) ? array_values($raw['pending_places']) : [];

            if (!empty($pendingPlaces)) {
                $identifiers = array_values(array_map(
                    fn ($p) => (string) ($p['identifier'] ?? $p['center_id'] ?? $p['place_id'] ?? ''),
                    $pendingPlaces
                ));
                $count = count($pendingPlaces);
                $firstPlace = $pendingPlaces[0];

                $post->raw = $this->buildPlacesRawPayload($pendingPlaces, $identifiers, $raw, false);
                $post->centre_title = $count > 1
                    ? "{$count} Business Places (" . ($firstPlace['centre_title'] ?? 'ICA Edu Skills') . " + " . ($count - 1) . " more)"
                    : ($firstPlace['centre_title'] ?? $post->centre_title);
                $post->center_id = $firstPlace['center_id'] ?? $post->center_id;
                $post->place_id = $firstPlace['place_id'] ?? $post->place_id;
                $post->account_id = $firstPlace['account_id'] ?? $post->account_id;
                $post->location_id = $firstPlace['location_id'] ?? $post->location_id;
            } else {
                unset(
                    $raw['schedule_status'],
                    $raw['scheduled_at'],
                    $raw['scheduled_total'],
                    $raw['scheduled_processed'],
                    $raw['scheduled_google_count'],
                    $raw['scheduled_failed_count'],
                    $raw['batch_token'],
                    $raw['pending_places'],
                    $raw['completed_places'],
                    $raw['failed_places'],
                    $raw['last_run_at'],
                    $raw['last_error']
                );
                $post->raw = $raw;
            }

            $post->state = 'DRAFT';
            $post->status = 0;
            $post->update_time = Carbon::now();
            $post->save();

            return redirect()->route('admin-gmb-posts', ['tab' => 'drafts'])->with('message', "Scheduled job for Post #{$post->id} cancelled and remaining places returned to Draft.");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Unable to cancel scheduled post: ' . $e->getMessage()]);
        }
    }

    /**
     * Publish a single post directly to Google Business Profile on demand
     */
    public function publishSingleToGoogle(Request $request, $id)
    {
        try {
            $post = Post::find($id);
            if (!$post) {
                $post = Post::where('post_id', $id)->orWhere('google_post_id', $id)->orWhere('uuid', $id)->first();
            }
            if (!$post) {
                $post = Post::withTrashed()->where('id', $id)->orWhere('post_id', $id)->orWhere('google_post_id', $id)->first();
            }

            if (!$post) {
                return redirect()->route('admin-gmb-posts')->withErrors(['error' => "Post #{$id} was not found in the database."]);
            }

            if (strtoupper((string) $post->state) === 'SCHEDULED') {
                return redirect()->route('admin-gmb-posts', ['tab' => 'scheduled'])->with('message', "Post #{$post->id} is already queued in Scheduled Tasks for background publishing.");
            }

            $accessToken = $this->getAccessToken();

            // If this is a grouped draft post, schedule large batches to prevent 503 timeouts or publish small batches immediately
            if ($post->is_group && $post->places_count > 1) {
                if ($this->shouldScheduleBatch((int) $post->places_count, $request)) {
                    $this->schedulePostForPublishing($post);
                    $msg = "Post #{$post->id} ({$post->places_count} business places) has been scheduled for background publishing! Laravel's scheduled task will publish them in safe batches of " . self::SCHEDULE_BATCH_SIZE . " places per minute without timing out.";
                    if (empty($accessToken)) {
                        $msg .= " (Note: Google account is currently disconnected; connect Google before the batch runs to sync directly to GBP).";
                    }
                    return redirect()->route('admin-gmb-posts', ['tab' => 'scheduled'])->with('message', $msg);
                }

                $groupRes = $this->publishGroupedPostToGoogle($post, $accessToken);
                $msg = "Group post successfully published live across all {$groupRes['total']} Google Business Profiles!";
                if (!empty($accessToken)) {
                    if ($groupRes['google_count'] > 0) {
                        $msg .= " ({$groupRes['google_count']} posted directly to Google Business Profile!).";
                    }
                    if (!empty($groupRes['google_errors'])) {
                        $msg .= " Note: Some sync notices: " . implode('; ', array_slice($groupRes['google_errors'], 0, 2));
                    }
                } else {
                    $msg .= " (Note: Google account is disconnected; posts were published on website portal with Google search links).";
                }
                return redirect()->route('admin-gmb-posts', ['tab' => 'published'])->with('message', $msg);
            }

            // Ensure search_url is generated so it is never null
            if (empty($post->search_url) || !str_contains($post->search_url, 'http')) {
                $post->search_url = $this->generateGoogleSearchUrl($post);
            }

            if (empty($accessToken)) {
                $post->state = 'LIVE';
                $post->status = 1;
                $post->save();

                return redirect()->back()->withErrors([
                    'error' => "Google account is currently not connected! The post is now published on your website portal (Search link: {$post->search_url}). To push directly to your live Google Business Profile, please click 'Connect Google Account' at the top of the page."
                ]);
            }

            $res = $this->sendPostToGoogle($post, $accessToken);

            if (empty($post->search_url) || !str_contains($post->search_url, 'http')) {
                $post->search_url = $this->generateGoogleSearchUrl($post);
            }
            $post->state  = 'LIVE';
            $post->status = 1;
            $post->save();

            if ($res['success']) {
                $liveUrl = $post->search_url ?: ($res['search_url'] ?? 'Available');
                return redirect()->back()->with('message', "Post #{$id} has been published directly to Google Business Profile! Live link: {$liveUrl}");
            }

            $errMsg = $res['error'] ?? 'Google API error';
            return redirect()->back()->withErrors(['error' => "Google Business Profile sync notice: {$errMsg}. (Post updated locally with fallback Google link: {$post->search_url})."]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Publish failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Send / Publish a single post directly to Google Business Profile API v4
     */
    public function sendPostToGoogle(Post $post, $accessToken = null)
    {
        $accessToken = $accessToken ?: $this->getAccessToken();
        if (empty($accessToken)) {
            return [
                'success' => false,
                'error'   => 'Google account is not connected or access token is missing.',
            ];
        }

        // Ensure account_id and location_id are resolved
        $locations = $this->getLocations();
        $this->resolvePostLocationAndAccount($post, $locations);

        if (empty($post->account_id) || empty($post->location_id)) {
            return [
                'success' => false,
                'error'   => "Google Account ID or Location ID not found for '{$post->centre_title}'.",
            ];
        }

        $accountId  = $post->account_id;
        $locationId = $post->location_id;
        $apiUrl     = "https://mybusiness.googleapis.com/v4/accounts/{$accountId}/locations/{$locationId}/localPosts";

        // Build fully validated Google LocalPost payload
        $payload = $this->buildLocalPostPayload($post);

        // Attempt 1: Execute primary post request to Google
        $res = $this->executeGbpCurlPost($apiUrl, $payload, $accessToken);
        $httpCode = $res['http_code'];
        $data     = $res['data'];

        if ($httpCode === 200 || $httpCode === 201) {
            $post->name           = $data['name'] ?? $post->name;
            $post->google_post_id = basename($data['name'] ?? $post->post_id);
            $post->post_id        = $post->google_post_id ?: $post->post_id;
            $post->search_url     = $data['searchUrl'] ?? $this->generateGoogleSearchUrl($post);
            $post->state          = $data['state'] ?? 'LIVE';
            $post->status         = 1;
            $post->raw            = $data;
            $post->update_time    = Carbon::now();
            $post->save();

            return [
                'success'    => true,
                'search_url' => $post->search_url,
                'data'       => $data,
            ];
        }

        // Extract detailed error description from Google's response
        $errMsg = $this->parseGoogleErrorDetails($data, $res['curl_err'], $httpCode);
        Log::warning("Google GBP LocalPost API Error for Account {$accountId}, Location {$locationId} (HTTP {$httpCode}): " . $res['response']);

        // Attempt 2: Smart Auto-Fallback Retry
        // If Google returned 400 Bad Request (often due to rejected local image, invalid CTA URL, or offer/event schedule mismatch),
        // automatically retry with a clean, verified STANDARD post payload.
        if ($httpCode === 400) {
            $retryPayload = [
                'languageCode' => 'en-US',
                'summary'      => mb_substr(trim($post->summary ?: 'Special update from ICA Edu Skills.'), 0, 1490),
                'topicType'    => 'STANDARD',
            ];

            // If CTA was set and not NONE/CALL, provide safe production URL
            $actType = strtoupper($post->cta_action_type ?: '');
            if (!empty($actType) && $actType !== 'NONE') {
                if ($actType === 'CALL') {
                    $retryPayload['callToAction'] = ['actionType' => 'CALL'];
                } else {
                    $validActions = ['BOOK', 'ORDER', 'SHOP', 'LEARN_MORE', 'SIGN_UP'];
                    $actType = in_array($actType, $validActions) ? $actType : 'LEARN_MORE';
                    $retryPayload['callToAction'] = [
                        'actionType' => $actType,
                        'url'        => 'https://www.icajobguarantee.com/courses',
                    ];
                }
            }

            // Only attach media in retry if it is an absolute valid public HTTPS URL
            $imgUrl = $post->featured_image;
            if ($this->isValidPublicImageUrl($imgUrl)) {
                $retryPayload['media'] = [
                    [
                        'mediaFormat' => 'PHOTO',
                        'sourceUrl'   => $imgUrl,
                    ]
                ];
            }

            $retryRes = $this->executeGbpCurlPost($apiUrl, $retryPayload, $accessToken);
            if ($retryRes['http_code'] === 200 || $retryRes['http_code'] === 201) {
                $rData = $retryRes['data'];
                $post->name           = $rData['name'] ?? $post->name;
                $post->google_post_id = basename($rData['name'] ?? $post->post_id);
                $post->post_id        = $post->google_post_id ?: $post->post_id;
                $post->search_url     = $rData['searchUrl'] ?? $this->generateGoogleSearchUrl($post);
                $post->state          = $rData['state'] ?? 'LIVE';
                $post->status         = 1;
                $post->raw            = $rData;
                $post->update_time    = Carbon::now();
                $post->save();

                return [
                    'success'    => true,
                    'search_url' => $post->search_url,
                    'data'       => $rData,
                    'note'       => 'Post successfully published live to Google Business Profile (auto-optimized for Google requirements).',
                ];
            }
        }

        // Ensure search_url is always populated even on error
        if (empty($post->search_url) || !str_contains($post->search_url, 'http')) {
            $post->search_url = $this->generateGoogleSearchUrl($post);
            try {
                $post->save();
            } catch (\Exception $e) {}
        }

        return [
            'success'   => false,
            'http_code' => $httpCode,
            'error'     => $errMsg,
            'response'  => $data,
        ];
    }

    /**
     * Execute HTTP POST to Google Business Profile API
     */
    protected function executeGbpCurlPost($apiUrl, array $payload, $accessToken)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        $data = json_decode($response, true) ?: [];

        return [
            'http_code' => $httpCode,
            'response'  => $response,
            'data'      => $data,
            'curl_err'  => $curlErr,
        ];
    }

    /**
     * Construct a strictly valid Google My Business LocalPost payload
     */
    protected function buildLocalPostPayload(Post $post)
    {
        $topicType = strtoupper($post->topic_type ?: 'STANDARD');
        if (!in_array($topicType, ['STANDARD', 'EVENT', 'OFFER', 'ALERT'])) {
            $topicType = 'STANDARD';
        }

        $summary = trim($post->summary ?: 'Special update from ICA Edu Skills.');
        if (mb_strlen($summary) > 1500) {
            $summary = mb_substr($summary, 0, 1495) . '...';
        }

        $payload = [
            'languageCode' => 'en-US',
            'summary'      => $summary,
            'topicType'    => $topicType,
        ];

        // Call to Action: Google GBP accepts CTA for STANDARD, EVENT, ALERT (NOT OFFER)
        $actType = strtoupper($post->cta_action_type ?: '');
        if ($topicType !== 'OFFER' && !empty($actType) && $actType !== 'NONE') {
            if ($actType === 'CALL') {
                $payload['callToAction'] = ['actionType' => 'CALL'];
            } else {
                $validActions = ['BOOK', 'ORDER', 'SHOP', 'LEARN_MORE', 'SIGN_UP'];
                $actType = in_array($actType, $validActions) ? $actType : 'LEARN_MORE';
                $payload['callToAction'] = [
                    'actionType' => $actType,
                    'url'        => $this->sanitizePublicUrl($post->cta_url, '/courses'),
                ];
            }
        }

        // Media: Google only accepts public, accessible image URL (max 1 photo)
        $imgUrl = $post->featured_image;
        if (empty($imgUrl) && !empty($post->media) && is_array($post->media)) {
            $imgUrl = $post->media[0]['google_url'] ?? ($post->media[0]['sourceUrl'] ?? null);
        }

        if ($this->isValidPublicImageUrl($imgUrl)) {
            $payload['media'] = [
                [
                    'mediaFormat' => 'PHOTO',
                    'sourceUrl'   => $imgUrl,
                ]
            ];
        }

        // Special Event OR Offer: both require an event object with schedule in Google GBP v4
        $now = Carbon::now();
        if ($topicType === 'EVENT' || $topicType === 'OFFER') {
            $rawEvent = $post->getAttributes()['event'] ?? ($post->event ?? null);
            $ev = is_array($rawEvent) ? $rawEvent : (is_string($rawEvent) ? json_decode($rawEvent, true) : []);
            $eventTitle = !empty($ev['title']) ? trim($ev['title']) : ($topicType === 'OFFER' ? 'Special Discount / Offer' : 'Workshop & Seminar');

            $st = $now->copy();
            $et = $now->copy()->addDays(7);

            $sched = $ev['schedule'] ?? [];
            if (!empty($sched['startDate'])) {
                try { $st = Carbon::parse($sched['startDate']); } catch (\Exception $e) {}
            }
            if (!empty($sched['endDate'])) {
                try { $et = Carbon::parse($sched['endDate']); } catch (\Exception $e) {}
            }
            if ($et->lt($st)) {
                $et = $st->copy()->addDays(1);
            }

            $payload['event'] = [
                'title'    => mb_substr($eventTitle, 0, 80),
                'schedule' => [
                    'startDate' => [
                        'year'  => (int)$st->year,
                        'month' => (int)$st->month,
                        'day'   => (int)$st->day,
                    ],
                    'endDate'   => [
                        'year'  => (int)$et->year,
                        'month' => (int)$et->month,
                        'day'   => (int)$et->day,
                    ],
                ],
            ];
        }

        // Special Offer payload
        if ($topicType === 'OFFER') {
            $rawOffer = $post->getAttributes()['offer'] ?? ($post->offer ?? null);
            $offer = is_array($rawOffer) ? $rawOffer : (is_string($rawOffer) ? json_decode($rawOffer, true) : []);
            $offerPayload = [];
            if (!empty($offer['couponCode'])) {
                $offerPayload['couponCode'] = trim($offer['couponCode']);
            }
            if (!empty($offer['redeemOnlineUrl']) || !empty($post->cta_url)) {
                $offerPayload['redeemOnlineUrl'] = $this->sanitizePublicUrl($offer['redeemOnlineUrl'] ?? $post->cta_url, '/courses');
            }
            if (!empty($offer['termsConditions'])) {
                $offerPayload['termsConditions'] = trim($offer['termsConditions']);
            }

            if (!empty($offerPayload)) {
                $payload['offer'] = $offerPayload;
            }
        }

        return $payload;
    }

    /**
     * Ensure a URL is a valid, secure public URL for Google Business Profile API
     */
    protected function sanitizePublicUrl($url, $defaultPath = '/courses')
    {
        $productionBase = 'https://www.icajobguarantee.com';

        if (empty($url) || !is_string($url)) {
            return $productionBase . $defaultPath;
        }

        $url = trim($url);

        // If it starts with localhost, 127.0.0.1, or local domain, rewrite to production base
        if (preg_match('/^https?:\/\/(localhost|127\.0\.0\.1|192\.168\.|10\.|.*\.test|.*\.local)/i', $url)) {
            $parsed = parse_url($url);
            $path = $parsed['path'] ?? $defaultPath;
            $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
            return $productionBase . $path . $query;
        }

        // If it's a relative path, prefix with production base
        if (str_starts_with($url, '/')) {
            return $productionBase . $url;
        }

        // Ensure https or http scheme
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . $url;
        }

        return filter_var($url, FILTER_VALIDATE_URL) ? $url : ($productionBase . $defaultPath);
    }

    /**
     * Check if an image URL is publicly accessible for Google API
     */
    protected function isValidPublicImageUrl($url)
    {
        if (empty($url) || !is_string($url)) {
            return false;
        }

        $url = trim($url);

        // Reject localhost, local IPs, and fake domains
        if (preg_match('/localhost|127\.0\.0\.1|192\.168\.|10\.|172\.(1[6-9]|2[0-9]|3[0-1])|\.test|\.local|\.example/i', $url)) {
            return false;
        }

        // Must be http:// or https://
        if (!preg_match('/^https?:\/\//i', $url)) {
            return false;
        }

        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Parse structured error details returned by Google My Business API
     */
    protected function parseGoogleErrorDetails($data, $curlErr, $httpCode)
    {
        $baseMsg = $data['error']['message'] ?? $curlErr ?? ("Google API HTTP " . $httpCode);
        $reasons = [];

        if (!empty($data['error']['details']) && is_array($data['error']['details'])) {
            foreach ($data['error']['details'] as $detail) {
                if (!empty($detail['fieldViolations']) && is_array($detail['fieldViolations'])) {
                    foreach ($detail['fieldViolations'] as $fv) {
                        $reasons[] = ($fv['field'] ?? 'field') . ': ' . ($fv['description'] ?? '');
                    }
                }
                if (!empty($detail['errorDetails']) && is_array($detail['errorDetails'])) {
                    foreach ($detail['errorDetails'] as $ed) {
                        $reasons[] = ($ed['field'] ?? '') . ': ' . ($ed['message'] ?? '');
                    }
                }
            }
        }

        if (!empty($reasons)) {
            return $baseMsg . ' (' . implode('; ', $reasons) . ')';
        }

        return $baseMsg;
    }

    /**
     * Resolve account_id and location_id from locations master list
     */
    public function resolvePostLocationAndAccount(Post $post, $locations = null)
    {
        if (!empty($post->account_id) && !empty($post->location_id)) {
            return;
        }

        $locations = $locations ?: $this->getLocations();

        // 1. Match by place_id
        if (!empty($post->place_id)) {
            foreach ($locations as $loc) {
                if (!empty($loc['place_id']) && $loc['place_id'] === $post->place_id) {
                    $post->account_id   = $loc['account_id'];
                    $post->location_id  = $loc['location_id'];
                    $post->centre_title = $post->centre_title ?: ($loc['centre'] ?? null);
                    return;
                }
            }
        }

        // 2. Match by center_id
        if (!empty($post->center_id)) {
            $c = Center::find($post->center_id);
            if ($c && !empty($c->place_id)) {
                $post->place_id = $c->place_id;
                foreach ($locations as $loc) {
                    if (!empty($loc['place_id']) && $loc['place_id'] === $c->place_id) {
                        $post->account_id   = $loc['account_id'];
                        $post->location_id  = $loc['location_id'];
                        $post->centre_title = $post->centre_title ?: $c->name;
                        return;
                    }
                }
            }
        }

        // 3. Match by centre_title
        if (!empty($post->centre_title)) {
            $cleanTitle = strtolower(trim(preg_replace('/^(ICA Edu Skills)\s*\|\s*/i', '', $post->centre_title)));
            foreach ($locations as $loc) {
                $locCentre = strtolower($loc['centre'] ?? '');
                if ($cleanTitle && (strpos($locCentre, $cleanTitle) !== false || strpos($cleanTitle, $locCentre) !== false)) {
                    $post->account_id  = $loc['account_id'];
                    $post->location_id = $loc['location_id'];
                    $post->place_id    = $post->place_id ?: ($loc['place_id'] ?? null);
                    return;
                }
            }
        }

        // 4. Default to first location if available
        if (empty($post->account_id) && !empty($locations[0]['account_id'])) {
            $post->account_id  = $locations[0]['account_id'];
            $post->location_id = $locations[0]['location_id'];
            $post->place_id    = $post->place_id ?: ($locations[0]['place_id'] ?? null);
        }
    }

    /**
     * Generate a valid Google Search / Maps URL fallback so search_url is never null
     */
    public function generateGoogleSearchUrl($post)
    {
        if (!empty($post->search_url) && str_contains($post->search_url, 'search.google.com/local/posts')) {
            return $post->search_url;
        }

        $placeId = is_object($post) ? ($post->place_id ?? null) : null;
        $title   = is_object($post) ? ($post->centre_title ?? null) : null;

        // 1. Look up in locations list for maps_url
        if (!empty($placeId)) {
            $locations = $this->getLocations();
            foreach ($locations as $loc) {
                if (!empty($loc['place_id']) && $loc['place_id'] === $placeId && !empty($loc['maps_url'])) {
                    return $loc['maps_url'];
                }
            }
        }

        // 2. Fallback to Google Place / Search URL
        $query = $title ?: 'ICA Edu Skills';
        if (!empty($placeId)) {
            return "https://www.google.com/maps/search/?api=1&query=" . urlencode($query) . "&query_place_id=" . urlencode($placeId);
        }

        return "https://www.google.com/maps/search/?api=1&query=" . urlencode($query);
    }

    /**
     * Update/Proofread a single Post record
     */
    public function update(Request $request, $id)
    {
        if ($request->boolean('places_submitted')) {
            $request->validate([
                'places'  => 'required|array|min:1',
                'summary' => 'required|string|max:3000',
            ], [
                'places.required'  => 'Please select at least one target business place.',
                'places.min'       => 'Please select at least one target business place.',
                'summary.required' => 'Please enter post summary / body text.',
            ]);
        }

        try {
            // Find post by primary ID, post_id, google_post_id, or uuid (even if soft-deleted)
            $post = Post::find($id);
            if (!$post) {
                $post = Post::where('post_id', $id)->orWhere('google_post_id', $id)->orWhere('uuid', $id)->first();
            }
            if (!$post) {
                $post = Post::withTrashed()->where('id', $id)->orWhere('post_id', $id)->orWhere('google_post_id', $id)->first();
            }

            if (!$post) {
                return redirect()->route('admin-gmb-posts')->withErrors([
                    'error' => "Post #{$id} was not found. It may have already been published or deleted."
                ]);
            }

            // If accessed via GET, redirect back to dashboard
            if ($request->isMethod('GET') && !$request->hasAny(['summary', 'topic_type', 'publish_now', 'status'])) {
                return redirect()->route('admin-gmb-posts')->with('message', "Viewing post #{$post->id}: {$post->centre_title}. Use the Proofread button in the table to edit.");
            }

            $wasLive         = ($post->status == 1 && strtoupper((string) $post->state) !== 'DRAFT');
            $wasGoogleSynced = $post->is_google_synced;
            $origCenterId    = $post->center_id;
            $origPlaceId     = $post->place_id;
            $origLocationId  = $post->location_id;
            $origRaw         = is_array($post->raw) ? $post->raw : (json_decode($post->raw ?? '[]', true) ?: []);
            $origContentSig  = json_encode([
                'topic_type'      => strtoupper((string) $post->topic_type),
                'summary'         => trim((string) $post->summary),
                'featured_image'  => (string) $post->featured_image,
                'cta_action_type' => (string) $post->cta_action_type,
                'cta_url'         => (string) $post->cta_url,
            ]);

            $topicType = strtoupper($request->input('topic_type', $post->topic_type));
            $summary   = trim($request->input('summary', $post->summary));

            // Image handling
            $featuredImage = $post->featured_image;
            if ($request->hasFile('featured_image_file')) {
                $file = $request->file('featured_image_file');
                $uploadFolder = public_path('upload/' . date('Y-m-d'));
                if (!File::isDirectory($uploadFolder)) {
                    File::makeDirectory($uploadFolder, 0755, true, true);
                }
                $filename = 'gmb_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadFolder, $filename);
                $featuredImage = url('public/upload/' . date('Y-m-d') . '/' . $filename);
            } elseif ($request->filled('featured_image_url')) {
                $featuredImage = trim($request->input('featured_image_url'));
            }

            // CTA
            $ctaActionType = $request->input('cta_action_type', $post->cta_action_type);
            $ctaUrl        = $this->sanitizePublicUrl($request->input('cta_url', $post->cta_url), '/courses');
            $callToAction  = null;
            if ($ctaActionType && $ctaActionType !== 'NONE') {
                $callToAction = [
                    'actionType' => $ctaActionType,
                    'url'        => $ctaUrl,
                ];
            }

            // Offer
            $offerData = $post->offer;
            if ($topicType === 'OFFER') {
                $offerData = [
                    'couponCode'      => trim($request->input('coupon_code', $offerData['couponCode'] ?? '')),
                    'redeemOnlineUrl' => $ctaUrl ?: url('/courses'),
                    'termsConditions' => trim($request->input('terms_conditions', $offerData['termsConditions'] ?? '')),
                    'validFrom'       => $request->input('offer_valid_from', $offerData['validFrom'] ?? null),
                    'validTo'         => $request->input('offer_valid_to', $offerData['validTo'] ?? null),
                ];
            }

            // Event
            $eventData = $post->event;
            if ($topicType === 'EVENT') {
                $eventData = [
                    'title'    => trim($request->input('event_title', $eventData['title'] ?? 'Workshop / Event')),
                    'schedule' => [
                        'startDate' => $request->input('event_start_date', $eventData['schedule']['startDate'] ?? null),
                        'endDate'   => $request->input('event_end_date', $eventData['schedule']['endDate'] ?? null),
                    ],
                ];
            }

            $publishNow = $request->has('publish_now') || ($request->input('status') == 1);
            $status     = $publishNow ? 1 : 0;
            $state      = ($status == 1) ? 'LIVE' : 'DRAFT';

            $placesEdited = $request->boolean('places_submitted') || $request->has('places');
            $resolvedPlaces = [];
            $selectedIdentifiers = [];
            $matchingOriginalPlace = null;
            $additionalPlaces = [];

            if ($placesEdited) {
                $existingDetails = is_array($origRaw['places_details'] ?? null) ? $origRaw['places_details'] : [];
                $resolved = $this->resolveSelectedPlaces($request->input('places', []), $existingDetails);
                $resolvedPlaces = $resolved['places'];
                $selectedIdentifiers = $resolved['identifiers'];

                if (empty($resolvedPlaces)) {
                    return redirect()->back()->withInput()->withErrors(['error' => 'Please select at least one valid target business place.']);
                }

                foreach ($resolvedPlaces as $pDetail) {
                    if ($matchingOriginalPlace === null && $this->isPlaceMatchingPost($pDetail, $origCenterId, $origPlaceId, $origLocationId)) {
                        $matchingOriginalPlace = $pDetail;
                    } else {
                        $additionalPlaces[] = $pDetail;
                    }
                }
            }

            $post->topic_type      = $topicType;
            $post->summary         = $summary;
            $post->featured_image  = $featuredImage;
            if ($featuredImage) {
                $post->media = [['media_format' => 'PHOTO', 'google_url' => $featuredImage]];
            }
            $post->call_to_action  = $callToAction;
            $post->cta_action_type = $ctaActionType && $ctaActionType !== 'NONE' ? $ctaActionType : null;
            $post->cta_url         = $ctaUrl;
            $post->offer           = $offerData;
            $post->event           = $eventData;
            $post->status          = $status;
            $post->state           = $state;
            $post->update_time     = Carbon::now();

            $newContentSig = json_encode([
                'topic_type'      => strtoupper((string) $post->topic_type),
                'summary'         => trim((string) $post->summary),
                'featured_image'  => (string) $post->featured_image,
                'cta_action_type' => (string) $post->cta_action_type,
                'cta_url'         => (string) $post->cta_url,
            ]);

            // Keep an already-synced live single Google post anchored to its original place and only publish newly added places
            if ($placesEdited && $publishNow && count($resolvedPlaces) > 1 && $wasLive && $wasGoogleSynced && $matchingOriginalPlace !== null) {
                $post->centre_title = $matchingOriginalPlace['centre_title'];
                $post->center_id    = $matchingOriginalPlace['center_id'];
                $post->place_id     = $matchingOriginalPlace['place_id'];
                $post->account_id   = $matchingOriginalPlace['account_id'];
                $post->location_id  = $matchingOriginalPlace['location_id'];
                $post->raw          = $this->buildPlacesRawPayload([$matchingOriginalPlace], [$matchingOriginalPlace['identifier']], $origRaw, true);
                if (empty($post->getAttributes()['search_url']) || !str_contains((string) $post->getAttributes()['search_url'], 'http')) {
                    $post->search_url = $this->generateGoogleSearchUrl($post);
                }
                $post->save();

                $accessToken = $this->getAccessToken();
                $googleCount = 0;
                $gbpErrors = [];

                if (!empty($accessToken) && $newContentSig !== $origContentSig) {
                    $origRes = $this->sendPostToGoogle($post, $accessToken);
                    if ($origRes['success']) {
                        $googleCount++;
                    } else {
                        $gbpErrors[] = "{$post->centre_title}: " . ($origRes['error'] ?? 'API Notice');
                    }
                }

                if ($this->shouldScheduleBatch(count($additionalPlaces), $request)) {
                    $this->scheduleAdditionalPlacesBatch($post, $additionalPlaces);
                    $msg = "Original post updated and " . count($additionalPlaces) . " newly added place(s) scheduled for background publishing!";
                    return redirect()->route('admin-gmb-posts', ['tab' => 'scheduled'])->with('message', $msg);
                }

                $additionalRes = $this->publishPlacesListToGoogle($post, $additionalPlaces, $accessToken);
                $totalPublished = 1 + $additionalRes['total'];
                $googleCount += $additionalRes['google_count'];
                $gbpErrors = array_merge($gbpErrors, $additionalRes['google_errors']);

                $msg = "Post updated and published across {$totalPublished} Google Business Profiles ({$additionalRes['total']} newly added)!";
                if (!empty($accessToken)) {
                    if ($googleCount > 0) {
                        $msg .= " ({$googleCount} pushed to Google Business Profile!).";
                    }
                    if (!empty($gbpErrors)) {
                        $msg .= " Note: Some sync notices: " . implode('; ', array_slice($gbpErrors, 0, 2));
                    }
                } else {
                    $msg .= " (Note: Google account is disconnected; posts were published on website portal with Google search links. Connect Google in top bar to sync directly to GBP).";
                }

                return redirect()->route('admin-gmb-posts', ['tab' => 'published'])->with('message', $msg);
            }

            if ($placesEdited) {
                $placesCount = count($resolvedPlaces);
                $isGroupPlaces = ($placesCount > 1);
                $firstPlace = $resolvedPlaces[0];
                $keepSingleGoogleSync = (!$isGroupPlaces && $matchingOriginalPlace !== null && $wasGoogleSynced);

                $post->centre_title = $isGroupPlaces
                    ? "{$placesCount} Business Places ({$firstPlace['centre_title']} + " . ($placesCount - 1) . " more)"
                    : $firstPlace['centre_title'];
                $post->center_id   = $firstPlace['center_id'];
                $post->place_id    = $firstPlace['place_id'];
                $post->account_id  = $firstPlace['account_id'];
                $post->location_id = $firstPlace['location_id'];

                if ($keepSingleGoogleSync) {
                    $post->raw = $this->buildPlacesRawPayload($resolvedPlaces, $selectedIdentifiers, $origRaw, true);
                } else {
                    // Place changed or converted to a multi-place group: clear stale Google single-post identifiers
                    $post->name = null;
                    if ($post->source === 'google') {
                        $post->source = $publishNow ? 'admin_publish' : 'admin_draft';
                    }
                    if (!empty($post->google_post_id) && !str_starts_with((string) $post->google_post_id, 'draft_')) {
                        $post->google_post_id = $isGroupPlaces
                            ? ('draft_group_' . time() . '_' . Str::lower(Str::random(8)))
                            : null;
                    }
                    $post->raw = $this->buildPlacesRawPayload($resolvedPlaces, $selectedIdentifiers, $origRaw, false);
                    $post->search_url = $this->generateGoogleSearchUrl((object)[
                        'place_id'     => $firstPlace['place_id'],
                        'centre_title' => $firstPlace['centre_title'],
                        'center_id'    => $firstPlace['center_id'],
                    ]);
                }
            }

            // Ensure search_url is never null
            if (empty($post->getAttributes()['search_url']) || !str_contains((string) $post->getAttributes()['search_url'], 'http')) {
                $post->search_url = $this->generateGoogleSearchUrl($post);
            }

            $post->save();

            $isGroup = $post->is_group && $post->places_count > 1;

            if ($publishNow) {
                $accessToken = $this->getAccessToken();

                // If this is a grouped post, schedule large batches or publish small ones directly
                if ($isGroup) {
                    if ($this->shouldScheduleBatch((int) $post->places_count, $request)) {
                        $this->schedulePostForPublishing($post);
                        $msg = "Post #{$post->id} proofread and scheduled for background publishing across all {$post->places_count} selected Google Business Profiles!";
                        return redirect()->route('admin-gmb-posts', ['tab' => 'scheduled'])->with('message', $msg);
                    }

                    $groupRes = $this->publishGroupedPostToGoogle($post, $accessToken);
                    $msg = "Post proofread and successfully published live across all {$groupRes['total']} selected Google Business Profiles!";
                    if (!empty($accessToken)) {
                        if ($groupRes['google_count'] > 0) {
                            $msg .= " ({$groupRes['google_count']} posted directly to Google Business Profile!).";
                        }
                        if (!empty($groupRes['google_errors'])) {
                            $msg .= " Note: Some sync notices: " . implode('; ', array_slice($groupRes['google_errors'], 0, 2));
                        }
                    } else {
                        $msg .= " (Note: Google account is disconnected; posts were published on website portal with Google search links. Connect Google in top bar to sync directly to GBP).";
                    }

                    return redirect()->route('admin-gmb-posts', ['tab' => 'published'])->with('message', $msg);
                }

                $googleNotice = '';
                if (!empty($accessToken)) {
                    $gbpResult = $this->sendPostToGoogle($post, $accessToken);
                    if ($gbpResult['success']) {
                        $googleNotice = ' and published live directly to Google Business Profile!';
                    } else {
                        $googleNotice = ' (Published to website portal; Google GBP notice: ' . ($gbpResult['error'] ?? 'API error') . ')';
                    }
                } else {
                    $googleNotice = ' (Published to website portal. Note: Google account is disconnected; connect Google in top bar to sync directly to GBP).';
                }

                return redirect()->route('admin-gmb-posts', ['tab' => 'published'])->with('message', "Post #{$post->id} has been proofread and published live{$googleNotice}");
            }

            $groupNote = $isGroup ? " for {$post->places_count} business places" : "";
            return redirect()->back()->with('message', "Post #{$post->id} proofread changes saved to Draft{$groupNote} successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to update post: ' . $e->getMessage()]);
        }
    }

    /**
     * Toggle post status between Active / Draft
     */
    public function togglePostStatus(Request $request, $id)
    {
        try {
            $post = Post::find($id);
            if (!$post) {
                $post = Post::where('post_id', $id)->orWhere('google_post_id', $id)->orWhere('uuid', $id)->first();
            }
            if (!$post) {
                $post = Post::withTrashed()->where('id', $id)->orWhere('post_id', $id)->orWhere('google_post_id', $id)->first();
            }

            if (!$post) {
                return redirect()->route('admin-gmb-posts')->withErrors(['error' => "Post #{$id} was not found."]);
            }

            if (strtoupper((string) $post->state) === 'SCHEDULED') {
                return $this->cancelScheduledPost($request, $id);
            }

            $newStatus = ($post->status == 1) ? 0 : 1;
            $newState  = ($newStatus == 1) ? 'LIVE' : 'DRAFT';
            $accessToken = $this->getAccessToken();

            // If draft group post being toggled to active, schedule large batches or multi-publish small ones
            if ($post->status == 0 && $post->is_group && $post->places_count > 1) {
                if ($this->shouldScheduleBatch((int) $post->places_count, $request)) {
                    $this->schedulePostForPublishing($post);
                    return redirect()->route('admin-gmb-posts', ['tab' => 'scheduled'])->with('message', "Group post #{$post->id} ({$post->places_count} places) scheduled for background publishing!");
                }

                $groupRes = $this->publishGroupedPostToGoogle($post, $accessToken);
                return redirect()->route('admin-gmb-posts', ['tab' => 'published'])->with('message', "Group post published live across all {$groupRes['total']} business places!");
            }

            $googleNotice = '';
            if ($newStatus == 1) {
                if (!empty($accessToken)) {
                    $gbpResult = $this->sendPostToGoogle($post, $accessToken);
                    if ($gbpResult['success']) {
                        $googleNotice = ' and published live to Google Business Profile!';
                    } else {
                        $googleNotice = ' (Published to portal; Google notice: ' . ($gbpResult['error'] ?? 'Notice') . ')';
                    }
                }
            }

            // Ensure search_url is never null
            if (empty($post->search_url) || !str_contains($post->search_url, 'http')) {
                $post->search_url = $this->generateGoogleSearchUrl($post);
            }

            $post->status = $newStatus;
            $post->state  = $newState;
            $post->update_time = Carbon::now();
            $post->save();

            $statusText = ($newStatus == 1) ? ('published (Live)' . $googleNotice) : 'moved to Draft';
            return redirect()->back()->with('message', "Post #{$post->id} has been {$statusText} successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Unable to toggle post status: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete a single post record and automatically delete from live Google Business Profile
     */
    public function deletePost(Request $request, $id)
    {
        try {
            $post = Post::find($id);
            if (!$post) {
                $post = Post::where('post_id', $id)->orWhere('google_post_id', $id)->orWhere('uuid', $id)->first();
            }

            if (!$post) {
                return redirect()->route('admin-gmb-posts')->with('message', "Post #{$id} already deleted or not found.");
            }

            $googleMsg = '';
            $isGooglePost = (!empty($post->name) && str_contains($post->name, 'localPosts'))
                || (!empty($post->google_post_id) && !str_starts_with($post->google_post_id, 'draft_'))
                || ($post->source === 'google')
                || ($post->is_google_synced);

            if ($isGooglePost) {
                $gRes = $this->deletePostFromGoogle($post);
                if ($gRes['success']) {
                    $googleMsg = ' and automatically deleted from live Google Business Profile.';
                } else {
                    $googleMsg = ' (Google deletion notice: ' . ($gRes['error'] ?? 'API notice') . ').';
                }
            }

            $post->delete();

            return redirect()->back()->with('message', "Post #{$id} has been deleted successfully{$googleMsg}");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Unable to delete post: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete a single post directly from live Google Business Profile API v4
     */
    public function deletePostFromGoogle(Post $post, $accessToken = null)
    {
        $accessToken = $accessToken ?: $this->getAccessToken();
        if (empty($accessToken)) {
            return [
                'success' => false,
                'error'   => 'Google account is not connected.',
            ];
        }

        // Determine the Google resource name
        // Google expects: accounts/{accountId}/locations/{locationId}/localPosts/{localPostId}
        $resourceName = $post->name;

        if (empty($resourceName)) {
            $this->resolvePostLocationAndAccount($post);
            $googlePostId = $post->google_post_id ?: $post->post_id;

            if (!empty($post->account_id) && !empty($post->location_id) && !empty($googlePostId) && !str_starts_with($googlePostId, 'draft_')) {
                $resourceName = "accounts/{$post->account_id}/locations/{$post->location_id}/localPosts/{$googlePostId}";
            }
        }

        if (empty($resourceName) || str_starts_with($resourceName, 'draft_')) {
            return [
                'success' => false,
                'error'   => 'Post does not exist on Google Business Profile (draft or local only).',
            ];
        }

        $apiUrl = "https://mybusiness.googleapis.com/v4/" . ltrim($resourceName, '/');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        $data = json_decode($response, true) ?: [];

        // 200 OK means successfully deleted. 404 NOT_FOUND means it was already removed from Google.
        if ($httpCode === 200 || $httpCode === 404) {
            return [
                'success'   => true,
                'http_code' => $httpCode,
            ];
        }

        $errMsg = $this->parseGoogleErrorDetails($data, $curlErr, $httpCode);
        Log::warning("Google GBP LocalPost Delete Notice ({$apiUrl}): " . $response);

        return [
            'success'   => false,
            'http_code' => $httpCode,
            'error'     => $errMsg,
        ];
    }
}
