<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
class Adspage extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasCustomFields, LogsActivity;
    protected $table = 'adpages';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'course_type_id',
        'course_id',
        'center_id',
        'name',
        'slug',
        'email',
        'mobile',
        'banner_image',
        'description',
        'template',
        'store_area',
        'whatsapp_campaign_name',
        'whatsapp_batch_name',
        'whatsapp_template_name',
        'email_template',
        'title',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'lead_type',
        'status',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Get the specific EmployabilityTest IDs assigned to this Adspage via HasCustomFields.
     */
    public function getEmployabilityTestIds(): array
    {
        return $this->getRelatedCustomFieldIds(
            EmployabilityTest::class,
            ['employability', 'employability_tests', 'employability_test', 'employability_test_ids', 'employability_test_id']
        );
    }

    /**
     * Get the specific EmployabilityQuestionSet IDs assigned to this Adspage via HasCustomFields.
     */
    public function getEmployabilityQuestionSetIds(): array
    {
        return $this->getRelatedCustomFieldIds(
            EmployabilityQuestionSet::class,
            ['ad_question_set', 'ad_question_sets', 'employability_question_sets', 'employability_question_set', 'question_sets', 'question_set', 'question_set_ids', 'question_set_id']
        );
    }

    /**
     * Retrieve active EmployabilityTest records and their Question Sets scoped to this Adspage's custom fields.
     */
    public function getEmployabilityTestsWithQuestionSets()
    {
        $selectedTestIds = $this->getEmployabilityTestIds();
        $selectedSetIds = $this->getEmployabilityQuestionSetIds();

        // When only question sets are configured, infer their parent employability tests
        if (empty($selectedTestIds) && !empty($selectedSetIds)) {
            $selectedTestIds = EmployabilityQuestionSet::whereIn('id', $selectedSetIds)
                ->pluck('employability_test_id')
                ->unique()
                ->values()
                ->all();
        }

        $hasExplicitTestFilter = !empty($selectedTestIds);
        $hasExplicitSetFilter = !empty($selectedSetIds);

        $query = EmployabilityTest::where('status', 'active')
            ->withCount('questions')
            ->with(['questionSets' => function ($q) use ($hasExplicitSetFilter, $selectedSetIds) {
                if ($hasExplicitSetFilter) {
                    $q->whereIn('id', $selectedSetIds);
                }
                $q->withCount('questions')
                    ->withSum('questions', 'marks')
                    ->orderBy('sort_order', 'asc');
            }]);

        if ($hasExplicitTestFilter) {
            $query->whereIn('id', $selectedTestIds);
        } else {
            $query->latest();
        }

        $tests = $query->get();

        if ($hasExplicitTestFilter) {
            $tests = $tests->sortBy(function ($test) use ($selectedTestIds) {
                $pos = array_search($test->id, $selectedTestIds, true);
                return $pos === false ? PHP_INT_MAX : $pos;
            })->values();
        }

        return $tests;
    }
}