<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
class CourseType extends Model
{
    use HasFactory, LogsActivity, HasCustomFields;
    protected $table = 'course_type';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'title',
        'slug',
        'excerpt',
        'description',
        'banner_image',
        'featured_image',
        'brochure_id',
        'parent_id',
        'status',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'created_at',
    ];


    public function course()
    {
        return $this->morphMany(Course::class, 'type_id');
    }
    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
