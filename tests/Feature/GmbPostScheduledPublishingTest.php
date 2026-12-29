<?php

namespace Tests\Feature;

use App\Http\Controllers\Administrator\GmbPostController;
use App\Models\Center;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class GmbPostScheduledPublishingTest extends TestCase
{
    public static array $sentPlaceIds = [];
    public static array $mockLocations = [];

    protected function setUp(): void
    {
        parent::setUp();

        self::$sentPlaceIds = [];
        self::$mockLocations = [];

        $this->withoutMiddleware([
            \App\Http\Middleware\AdminAccessMiddleware::class,
            \Illuminate\Auth\Middleware\Authenticate::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        ]);

        // Bind a controller test double so Google API calls are recorded locally without network requests
        $this->app->bind(GmbPostController::class, function () {
            return new class extends GmbPostController {
                public function getAccessToken()
                {
                    return 'test-google-token';
                }

                public function getLocations($fresh = false)
                {
                    return GmbPostScheduledPublishingTest::$mockLocations;
                }

                public function sendPostToGoogle(Post $post, $accessToken = null)
                {
                    GmbPostScheduledPublishingTest::$sentPlaceIds[] = $post->place_id;

                    $post->name = 'accounts/110709603325754724713/locations/loc_' . $post->place_id . '/localPosts/gp_' . $post->id;
                    $post->google_post_id = 'gp_' . $post->id;
                    $post->search_url = 'https://search.google.com/local/posts?q=' . urlencode((string) $post->place_id);
                    $post->state = 'LIVE';
                    $post->status = 1;
                    $post->raw = ['name' => $post->name];
                    $post->update_time = Carbon::now();
                    $post->save();

                    return [
                        'success'    => true,
                        'search_url' => $post->search_url,
                        'data'       => $post->raw,
                    ];
                }
            };
        });

        foreach (['posts', 'centers', 'custom_field_values', 'media', 'course_type', 'courses', 'settings'] as $tbl) {
            Schema::dropIfExists($tbl);
        }

        Schema::create('centers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable();
            $table->string('name');
            $table->string('title')->nullable();
            $table->string('slug')->nullable();
            $table->string('place_id')->nullable();
            $table->string('city')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        $migration = require database_path('migrations/2026_11_24_000000_create_posts_table.php');
        $migration->up();

        Schema::create('custom_field_values', function (Blueprint $table) {
            $table->id();
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->unsignedBigInteger('custom_field_id')->nullable();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('path')->nullable();
            $table->string('filename')->nullable();
            $table->timestamps();
        });

        Schema::create('course_type', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('type_id')->nullable();
            $table->string('name')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->nullable();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            'key'   => 'foundation_year',
            'value' => '1999',
        ]);
    }

    private function createGroupDraftWithPlaces(int $count): Post
    {
        $placesDetails = [];
        $identifiers = [];

        for ($i = 1; $i <= $count; $i++) {
            $placeId = 'ChIJPlace_' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
            $center = Center::create([
                'name'     => "ICA Center #{$i}",
                'slug'     => "ica-center-{$i}",
                'place_id' => $placeId,
                'city'     => 'Kolkata',
            ]);

            self::$mockLocations[] = [
                'account_id'  => '110709603325754724713',
                'location_id' => "loc_{$i}",
                'centre'      => $center->name,
                'place_id'    => $placeId,
                'status'      => 'VERIFIED',
                'city'        => 'Kolkata',
                'maps_url'    => "https://maps.google.com/?cid={$i}",
            ];

            $identifiers[] = (string) $center->id;
            $placesDetails[] = [
                'identifier'   => (string) $center->id,
                'center_id'    => $center->id,
                'place_id'     => $placeId,
                'centre_title' => $center->name,
                'account_id'   => '110709603325754724713',
                'location_id'  => "loc_{$i}",
            ];
        }

        return Post::create([
            'post_id'      => 'draft_group_bulk_' . $count,
            'topic_type'   => 'STANDARD',
            'state'        => 'DRAFT',
            'status'       => 0,
            'summary'      => "Bulk announcement for {$count} places",
            'centre_title' => "{$count} Business Places ({$placesDetails[0]['centre_title']} + " . ($count - 1) . " more)",
            'center_id'    => $placesDetails[0]['center_id'],
            'place_id'     => $placesDetails[0]['place_id'],
            'raw'          => [
                'is_group'       => true,
                'target_places'  => $identifiers,
                'places_count'   => $count,
                'places_details' => $placesDetails,
            ],
            'source' => 'admin_draft',
        ]);
    }

    public function test_publish_to_google_schedules_132_places_immediately_and_processes_in_batches(): void
    {
        $draft = $this->createGroupDraftWithPlaces(132);

        // Hitting publish-to-google/{id} must return fast without calling Google 132 times synchronously
        $response = $this->post(route('admin-publish-post-to-google', $draft->id));
        $response->assertRedirect(route('admin-gmb-posts', ['tab' => 'scheduled']));
        $response->assertSessionHasNoErrors();

        $this->assertCount(0, self::$sentPlaceIds);

        $draft->refresh();
        $this->assertSame('SCHEDULED', $draft->state);
        $this->assertSame(0, (int) $draft->status);
        $this->assertSame(132, (int) $draft->raw['scheduled_total']);
        $this->assertSame(0, (int) $draft->raw['scheduled_processed']);
        $this->assertCount(132, $draft->raw['pending_places']);

        // Batch 1: process 10 places via Artisan scheduled command
        $exit1 = Artisan::call('gmb:process-scheduled-posts', ['--batch' => 10, '--max-seconds' => 60]);
        $this->assertSame(0, $exit1);

        $draft->refresh();
        $this->assertSame('SCHEDULED', $draft->state);
        $this->assertSame(10, (int) $draft->raw['scheduled_processed']);
        $this->assertSame(10, (int) $draft->raw['scheduled_google_count']);
        $this->assertCount(122, $draft->raw['pending_places']);
        $this->assertCount(10, Post::where('state', 'LIVE')->where('status', 1)->get());

        // Batch 2: process next 50 places
        Artisan::call('gmb:process-scheduled-posts', ['--batch' => 50, '--max-seconds' => 60]);
        $draft->refresh();
        $this->assertSame(60, (int) $draft->raw['scheduled_processed']);
        $this->assertCount(72, $draft->raw['pending_places']);

        // Batch 3: process remaining 72 places
        Artisan::call('gmb:process-scheduled-posts', ['--batch' => 80, '--max-seconds' => 60]);

        $this->assertSoftDeleted('posts', ['id' => $draft->id]);
        $this->assertSame(0, Post::where('state', 'SCHEDULED')->count());

        $livePosts = Post::where('state', 'LIVE')->where('status', 1)->get();
        $this->assertCount(132, $livePosts);
        $this->assertCount(132, array_unique(self::$sentPlaceIds));
    }

    public function test_cache_lock_prevents_overlapping_scheduled_runs(): void
    {
        $draft = $this->createGroupDraftWithPlaces(10);
        $this->post(route('admin-publish-post-to-google', $draft->id));

        $lock = Cache::lock('gmb_process_scheduled_posts_lock', 60);
        $this->assertTrue($lock->get());

        try {
            /** @var GmbPostController $controller */
            $controller = app(GmbPostController::class);
            $res = $controller->processScheduledPosts(10, 25);
            $this->assertTrue($res['locked']);
            $this->assertSame(0, $res['processed']);
            $this->assertCount(0, self::$sentPlaceIds);
        } finally {
            $lock->release();
        }

        // Once lock is released, scheduled run proceeds normally
        Artisan::call('gmb:process-scheduled-posts', ['--batch' => 10, '--max-seconds' => 60]);
        $this->assertCount(10, self::$sentPlaceIds);
    }

    public function test_manual_batch_endpoint_and_scheduled_tab_view_render(): void
    {
        $draft = $this->createGroupDraftWithPlaces(15);
        $this->post(route('admin-publish-post-to-google', $draft->id));

        // Scheduled tab renders progress bar & controls cleanly
        $page = $this->get(route('admin-gmb-posts', ['tab' => 'scheduled']));
        $page->assertStatus(200);
        $html = $page->getContent();
        $this->assertStringContainsString('Scheduled Queue', $html);
        $this->assertStringContainsString('Scheduled (0 / 15)', $html);
        $this->assertStringContainsString('Run Next Batch Now', $html);
        $this->assertStringContainsString('Auto-Process All in Browser', $html);

        // Trigger 10-place batch via AJAX JSON endpoint
        $jsonRes = $this->postJson(route('admin-gmb-posts-process-scheduled'), ['batch' => 10]);
        $jsonRes->assertStatus(200)->assertJson([
            'locked'           => false,
            'processed'        => 10,
            'google_synced'    => 10,
            'remaining_posts'  => 1,
            'remaining_places' => 5,
        ]);

        // Cancel remaining 5 places back to Draft
        $cancelRes = $this->post(route('admin-gmb-posts-cancel-schedule', $draft->id));
        $cancelRes->assertRedirect(route('admin-gmb-posts', ['tab' => 'drafts']));

        $draft->refresh();
        $this->assertSame('DRAFT', $draft->state);
        $this->assertSame(0, (int) $draft->status);
        $this->assertSame(5, $draft->places_count);
        $this->assertCount(10, Post::where('state', 'LIVE')->where('status', 1)->get());
    }

    public function test_proofread_publish_and_bulk_publish_schedule_large_batches(): void
    {
        $draft = $this->createGroupDraftWithPlaces(8);

        // Proofread modal publish_now with > 5 places schedules instead of running synchronously
        $updateRes = $this->put(route('admin-update-post', $draft->id), [
            'places_submitted' => '1',
            'places'           => $draft->target_places,
            'topic_type'       => 'STANDARD',
            'summary'          => 'Updated large batch summary',
            'publish_now'      => '1',
        ]);
        $updateRes->assertRedirect(route('admin-gmb-posts', ['tab' => 'scheduled']));
        $this->assertCount(0, self::$sentPlaceIds);

        $draft->refresh();
        $this->assertSame('SCHEDULED', $draft->state);

        // Also verify bulkPublish on 7 individual drafts queues all 7 into SCHEDULED
        $singleIds = [];
        for ($i = 1; $i <= 7; $i++) {
            $p = Post::create([
                'post_id'      => "single_draft_{$i}",
                'topic_type'   => 'STANDARD',
                'state'        => 'DRAFT',
                'status'       => 0,
                'summary'      => "Single draft {$i}",
                'centre_title' => "ICA Center #{$i}",
                'center_id'    => $i,
                'place_id'     => 'ChIJPlace_' . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'source'       => 'admin_draft',
            ]);
            $singleIds[] = $p->id;
        }

        $bulkRes = $this->post(route('admin-gmb-posts-bulk-publish'), [
            'selected_posts' => $singleIds,
        ]);
        $bulkRes->assertRedirect(route('admin-gmb-posts', ['tab' => 'scheduled']));
        $this->assertSame(7, Post::whereIn('id', $singleIds)->where('state', 'SCHEDULED')->count());
        $this->assertCount(0, self::$sentPlaceIds);

        // Process all queued items (8 group places + 7 single drafts = 15 places)
        Artisan::call('gmb:process-scheduled-posts', ['--batch' => 20, '--max-seconds' => 60]);
        $this->assertSame(0, Post::where('state', 'SCHEDULED')->count());
        $this->assertCount(15, Post::where('state', 'LIVE')->where('status', 1)->get());
        $this->assertCount(15, self::$sentPlaceIds);
    }
}
