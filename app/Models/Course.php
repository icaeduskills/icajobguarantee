<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
class Course extends Model
{
    use HasFactory, SoftDeletes, HasUuids, HasCustomFields, LogsActivity;
    protected $table = 'courses';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'type_id',
        'name',
        'course_erp_code',
        'title',
        'slug',
        'course_video_title',
        'course_video_link',
        'course_video_image',
        'banner_image',
        'featured_image',
        'brochure_id',
        'description',
        'excerpt',
        'offer_price',
        'price',
        'duration',
        'no_of_module',
        'highlights',
        'criteria',
        'number_of_enrolled',
        'number_of_rating',
        'tags',
        'blog',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'status',
        'created_at',
    ];

    public function category()
    {
        return $this->belongsTo(CourseType::class, 'id');
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
