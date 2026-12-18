<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\HasCustomFields;
use App\Traits\LogsActivity;
class Location extends Model
{
    use HasFactory, SoftDeletes, HasUuids, HasCustomFields, LogsActivity;
    protected $table = 'locations';
    protected $primaryKey = 'id';
    protected $fillable = [
        'uuid',
        'name',
        'title',
        'slug',
        'banner_image',
        'excerpt',
        'overview',
        'course_demand',
        'opportunities',
        'insights',
        'activities',
        'course_id',
        'course_type_id',
        'city_id',
        'template',
        'enable_otp',
        'meta_title',
        'meta_description',
        'schema',
        'robots',
        'status',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
