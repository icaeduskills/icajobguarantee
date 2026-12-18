<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
class Tag extends Model
{
    use HasFactory, SoftDeletes, HasUuids, LogsActivity, HasCustomFields;
    protected $table = 'tags';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'excerpt',
        'description',
        'short_description',
        'banner_image',
        'featured_image',
        'enable_otp',
        'title',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'status',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
