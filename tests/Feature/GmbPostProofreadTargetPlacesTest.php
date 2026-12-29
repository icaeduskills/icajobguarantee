<?php

namespace Tests\Feature;

use App\Http\Controllers\Administrator\GmbPostController;
use App\Models\Center;
use App\Models\Post;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class GmbPostProofreadTargetPlacesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([
            \App\Http\Middleware\AdminAccessMiddleware::class,
            \Illuminate\Auth\Middleware\Authenticate::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        ]);

        // Bind a controller double that never calls external Google APIs or sheets
        $this->app->bind(GmbPostController::class, function () {
            return new class extends GmbPostController {
                public function getAccessToken()
                {
                    return null;
                }

                public function getLocations($fresh = false)
                {
                    return [
                        [
                            'account_id'  => '110709603325754724713',
                            'location_id' => 'loc_kolkata_1',
                            'centre'      => 'ICA Kolkata Lake Town',
                            'place_id'    => 'ChIJKolkataPlace',
                            'status'      => 'VERIFIED',
                            'city'        => 'Kolkata',
                            'maps_url'    => 'https://maps.google.com/?cid=111',
                        ],
                        [
                            'account_id'  => '103085443156475688190',
                            'location_id' => 'loc_delhi_2',
                            'centre'      => 'ICA Delhi South Ext',
                            'place_id'    => 'ChIJDelhiPlace',
                            'status'      => 'VERIFIED',
                            'city'        => 'Delhi',
                            'maps_url'    => 'https://maps.google.com/?cid=222',
                        ],
                        [
                            'account_id'  => '101534329995617777482',
                            'location_id' => 'loc_mumbai_3',
                            'centre'      => 'ICA Mumbai Andheri',
                            'place_id'    => 'ChIJMumbaiPlace',
                            'status'      => 'VERIFIED',
                            'city'        => 'Mumbai',
                            'maps_url'    => 'https://maps.google.com/?cid=333',
                        ],
                    ];
                }
            };
        });

        Schema::dropIfExists('posts');
        Schema::dropIfExists('centers');
        Schema::dropIfExists('custom_field_values');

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
    }

    private function seedCenters(): array
    {
        $c1 = Center::create([
            'name'     => 'ICA Edu Skills - Kolkata',
            'slug'     => 'ica-kolkata',
            'place_id' => 'ChIJKolkataPlace',
            'city'     => 'Kolkata',
        ]);

        $c2 = Center::create([
            'name'     => 'ICA Edu Skills - Delhi',
            'slug'     => 'ica-delhi',
            'place_id' => 'ChIJDelhiPlace',
            'city'     => 'Delhi',
        ]);

        return [$c1, $c2];
    }

    public function test_group_draft_target_places_can_add_and_remove_places_on_save(): void
    {
        [$c1, $c2] = $this->seedCenters();

        $post = Post::create([
            'post_id'      => 'draft_group_100',
            'topic_type'   => 'STANDARD',
            'state'        => 'DRAFT',
            'status'       => 0,
            'summary'      => 'Initial summary',
            'centre_title' => "2 Business Places ({$c1->name} + 1 more)",
            'center_id'    => $c1->id,
            'place_id'     => $c1->place_id,
            'raw'          => [
                'is_group'       => true,
                'target_places'  => [(string) $c1->id, (string) $c2->id],
                'places_count'   => 2,
                'places_details' => [
                    ['identifier' => (string) $c1->id, 'center_id' => $c1->id, 'place_id' => $c1->place_id, 'centre_title' => $c1->name],
                    ['identifier' => (string) $c2->id, 'center_id' => $c2->id, 'place_id' => $c2->place_id, 'centre_title' => $c2->name],
                ],
            ],
            'source' => 'admin_draft',
        ]);

        // Remove Kolkata ($c1), keep Delhi ($c2), add Mumbai Google location ('ChIJMumbaiPlace')
        $response = $this->put(route('admin-update-post', $post->id), [
            'places_submitted' => '1',
            'places'           => [(string) $c2->id, 'ChIJMumbaiPlace'],
            'topic_type'       => 'STANDARD',
            'summary'          => 'Updated summary for Delhi & Mumbai',
            'cta_action_type'  => 'LEARN_MORE',
            'cta_url'          => 'https://www.icajobguarantee.com/courses',
            'status'           => '0',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $post->refresh();
        $this->assertTrue($post->is_group);
        $this->assertSame(2, $post->places_count);
        $this->assertSame([(string) $c2->id, 'ChIJMumbaiPlace'], $post->target_places);
        $this->assertSame($c2->id, (int) $post->center_id);
        $this->assertSame('ChIJDelhiPlace', $post->place_id);
        $this->assertSame('2 Business Places (ICA Edu Skills - Delhi + 1 more)', $post->centre_title);
        $this->assertSame('Updated summary for Delhi & Mumbai', $post->summary);
    }

    public function test_group_draft_can_be_reduced_to_single_place(): void
    {
        [$c1, $c2] = $this->seedCenters();

        $post = Post::create([
            'post_id'      => 'draft_group_101',
            'topic_type'   => 'STANDARD',
            'state'        => 'DRAFT',
            'status'       => 0,
            'summary'      => 'Group draft',
            'centre_title' => "2 Business Places ({$c1->name} + 1 more)",
            'center_id'    => $c1->id,
            'place_id'     => $c1->place_id,
            'raw'          => [
                'is_group'      => true,
                'target_places' => [(string) $c1->id, (string) $c2->id],
                'places_count'  => 2,
            ],
            'source' => 'admin_draft',
        ]);

        $response = $this->put(route('admin-update-post', $post->id), [
            'places_submitted' => '1',
            'places'           => [(string) $c2->id],
            'topic_type'       => 'STANDARD',
            'summary'          => 'Now single place draft',
            'status'           => '0',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $post->refresh();
        $this->assertFalse($post->is_group);
        $this->assertSame(1, $post->places_count);
        $this->assertSame([(string) $c2->id], $post->target_places);
        $this->assertSame('ICA Edu Skills - Delhi', $post->centre_title);
        $this->assertSame($c2->id, (int) $post->center_id);
        $this->assertSame('ChIJDelhiPlace', $post->place_id);
    }

    public function test_single_draft_can_add_more_places_and_publish_live(): void
    {
        [$c1, $c2] = $this->seedCenters();

        $post = Post::create([
            'post_id'      => 'draft_single_102',
            'topic_type'   => 'STANDARD',
            'state'        => 'DRAFT',
            'status'       => 0,
            'summary'      => 'Single draft',
            'centre_title' => $c1->name,
            'center_id'    => $c1->id,
            'place_id'     => $c1->place_id,
            'raw'          => [
                'is_group'      => false,
                'target_places' => [(string) $c1->id],
                'places_count'  => 1,
            ],
            'source' => 'admin_draft',
        ]);

        // Add $c2 and Mumbai, then publish live
        $response = $this->put(route('admin-update-post', $post->id), [
            'places_submitted' => '1',
            'places'           => [(string) $c1->id, (string) $c2->id, 'ChIJMumbaiPlace'],
            'topic_type'       => 'STANDARD',
            'summary'          => 'Published to 3 places',
            'publish_now'      => '1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        // Master draft should be soft-deleted and 3 live posts created
        $this->assertSoftDeleted('posts', ['id' => $post->id]);
        $livePosts = Post::where('state', 'LIVE')->where('status', 1)->get();
        $this->assertCount(3, $livePosts);
        $this->assertEqualsCanonicalizing(
            ['ChIJKolkataPlace', 'ChIJDelhiPlace', 'ChIJMumbaiPlace'],
            $livePosts->pluck('place_id')->all()
        );
    }

    public function test_empty_places_submission_fails_validation_and_preserves_existing_places(): void
    {
        [$c1, $c2] = $this->seedCenters();

        $post = Post::create([
            'post_id'      => 'draft_group_103',
            'topic_type'   => 'STANDARD',
            'state'        => 'DRAFT',
            'status'       => 0,
            'summary'      => 'Existing summary',
            'centre_title' => "2 Business Places ({$c1->name} + 1 more)",
            'center_id'    => $c1->id,
            'place_id'     => $c1->place_id,
            'raw'          => [
                'is_group'      => true,
                'target_places' => [(string) $c1->id, (string) $c2->id],
                'places_count'  => 2,
            ],
            'source' => 'admin_draft',
        ]);

        $response = $this->put(route('admin-update-post', $post->id), [
            'places_submitted' => '1',
            'places'           => [],
            'topic_type'       => 'STANDARD',
            'summary'          => 'Should not overwrite',
            'status'           => '0',
        ]);

        $response->assertSessionHasErrors('places');
        $post->refresh();
        $this->assertSame(2, $post->places_count);
        $this->assertSame('Existing summary', $post->summary);
    }

    public function test_live_google_synced_post_keeps_original_and_publishes_newly_added_places(): void
    {
        [$c1, $c2] = $this->seedCenters();

        $post = Post::create([
            'post_id'        => '987654321',
            'google_post_id' => '987654321',
            'name'           => 'accounts/110709603325754724713/locations/loc_kolkata_1/localPosts/987654321',
            'account_id'     => '110709603325754724713',
            'location_id'    => 'loc_kolkata_1',
            'topic_type'     => 'STANDARD',
            'state'          => 'LIVE',
            'status'         => 1,
            'summary'        => 'Synced live post',
            'centre_title'   => $c1->name,
            'center_id'      => $c1->id,
            'place_id'       => $c1->place_id,
            'search_url'     => 'https://search.google.com/local/posts?q=test',
            'raw'            => [
                'name' => 'accounts/110709603325754724713/locations/loc_kolkata_1/localPosts/987654321',
            ],
            'source'         => 'google',
        ]);

        $response = $this->put(route('admin-update-post', $post->id), [
            'places_submitted' => '1',
            'places'           => [(string) $c1->id, (string) $c2->id],
            'topic_type'       => 'STANDARD',
            'summary'          => 'Synced live post',
            'publish_now'      => '1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $post->refresh();
        // Original synced post stays intact & non-deleted for $c1
        $this->assertNull($post->deleted_at);
        $this->assertSame('ChIJKolkataPlace', $post->place_id);
        $this->assertTrue($post->is_google_synced);

        // Exactly 1 new live post created for $c2 (total 2 live posts)
        $livePosts = Post::where('state', 'LIVE')->where('status', 1)->get();
        $this->assertCount(2, $livePosts);
        $this->assertEqualsCanonicalizing(
            ['ChIJKolkataPlace', 'ChIJDelhiPlace'],
            $livePosts->pluck('place_id')->all()
        );
    }

    public function test_live_google_synced_post_clears_stale_google_identifiers_when_place_replaced(): void
    {
        [$c1, $c2] = $this->seedCenters();

        $post = Post::create([
            'post_id'        => '111222333',
            'google_post_id' => '111222333',
            'name'           => 'accounts/110709603325754724713/locations/loc_kolkata_1/localPosts/111222333',
            'account_id'     => '110709603325754724713',
            'location_id'    => 'loc_kolkata_1',
            'topic_type'     => 'STANDARD',
            'state'          => 'LIVE',
            'status'         => 1,
            'summary'        => 'Synced live post',
            'centre_title'   => $c1->name,
            'center_id'      => $c1->id,
            'place_id'       => $c1->place_id,
            'search_url'     => 'https://search.google.com/local/posts?q=old',
            'raw'            => [
                'name' => 'accounts/110709603325754724713/locations/loc_kolkata_1/localPosts/111222333',
            ],
            'source'         => 'google',
        ]);

        // Replace Kolkata with Delhi and save as draft
        $response = $this->put(route('admin-update-post', $post->id), [
            'places_submitted' => '1',
            'places'           => [(string) $c2->id],
            'topic_type'       => 'STANDARD',
            'summary'          => 'Moved to Delhi',
            'status'           => '0',
        ]);

        $response->assertRedirect();
        $post->refresh();

        $this->assertNull($post->name);
        $this->assertFalse($post->is_google_synced);
        $this->assertSame('admin_draft', $post->source);
        $this->assertSame('ChIJDelhiPlace', $post->place_id);
        $this->assertStringContainsString('cid=222', $post->search_url);
    }

    public function test_bulk_draft_edited_via_proofread_then_published_via_single_publish_endpoint(): void
    {
        [$c1, $c2] = $this->seedCenters();

        $createRes = $this->post(route('admin-gmb-posts-bulk-draft'), [
            'places'     => [(string) $c1->id],
            'topic_type' => 'STANDARD',
            'summary'    => 'Draft created for 1 center',
        ]);
        $createRes->assertRedirect();
        $createRes->assertSessionHasNoErrors();

        $draft = Post::firstOrFail();
        $this->assertFalse($draft->is_group);
        $this->assertSame(1, $draft->places_count);

        // Add $c2 and Mumbai via Proofread & Save Draft
        $updateRes = $this->put(route('admin-update-post', $draft->id), [
            'places_submitted' => '1',
            'places'           => [(string) $c1->id, (string) $c2->id, 'ChIJMumbaiPlace'],
            'topic_type'       => 'STANDARD',
            'summary'          => 'Expanded to 3 places',
            'status'           => '0',
        ]);
        $updateRes->assertRedirect();
        $updateRes->assertSessionHasNoErrors();

        $draft->refresh();
        $this->assertTrue($draft->is_group);
        $this->assertSame(3, $draft->places_count);

        // Publish using the single-button publish endpoint
        $pubRes = $this->post(route('admin-publish-post-to-google', $draft->id));
        $pubRes->assertRedirect();

        $this->assertSoftDeleted('posts', ['id' => $draft->id]);
        $livePosts = Post::where('state', 'LIVE')->where('status', 1)->get();
        $this->assertCount(3, $livePosts);
        $this->assertEqualsCanonicalizing(
            ['ChIJKolkataPlace', 'ChIJDelhiPlace', 'ChIJMumbaiPlace'],
            $livePosts->pluck('place_id')->all()
        );
    }

    public function test_posts_index_view_renders_editable_target_places_in_proofread_modal(): void
    {
        [$c1, $c2] = $this->seedCenters();
        $longCenter = Center::create([
            'name'     => 'ICA Edu Skills - Very Long Training Center Name Without Truncation In Modal',
            'slug'     => 'ica-long-name',
            'place_id' => 'ChIJLongPlaceName',
            'city'     => 'Kolkata',
        ]);

        Post::create([
            'post_id'      => 'draft_group_render_1',
            'topic_type'   => 'STANDARD',
            'state'        => 'DRAFT',
            'status'       => 0,
            'summary'      => 'Render test post',
            'centre_title' => "2 Business Places ({$longCenter->name} + 1 more)",
            'center_id'    => $longCenter->id,
            'place_id'     => $longCenter->place_id,
            'raw'          => [
                'is_group'       => true,
                'target_places'  => [(string) $longCenter->id, (string) $c2->id],
                'places_count'   => 2,
                'places_details' => [
                    ['identifier' => (string) $longCenter->id, 'center_id' => $longCenter->id, 'place_id' => $longCenter->place_id, 'centre_title' => $longCenter->name],
                    ['identifier' => (string) $c2->id, 'center_id' => $c2->id, 'place_id' => $c2->place_id, 'centre_title' => $c2->name],
                ],
            ],
            'source' => 'admin_draft',
        ]);

        foreach (['media', 'course_type', 'courses', 'settings'] as $tbl) {
            Schema::dropIfExists($tbl);
        }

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

        $response = $this->get(route('admin-gmb-posts'));
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('id="proofreadPostModal"', $html);
        $this->assertStringContainsString('name="places_submitted" value="1"', $html);
        $this->assertStringContainsString('id="proofreadPlacesCheckboxContainer"', $html);
        $this->assertStringContainsString('id="proofreadPlacesBadgesContainer"', $html);
        $this->assertStringContainsString('id="proofreadPlaceSearchInput"', $html);
        $this->assertStringContainsString('id="proofreadPlaceZoneFilter"', $html);
        $this->assertStringContainsString('class="fw-semibold text-dark text-wrap text-break"', $html);
        $this->assertStringContainsString('function updateProofreadPlacesUI()', $html);
    }
}
