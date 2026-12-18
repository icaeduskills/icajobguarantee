<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
class Page extends Model
{
    use HasFactory, HasUuids, SoftDeletes, LogsActivity, HasCustomFields;
    protected $table = 'pages';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'banner_image',
        'description',
        'template',
        'store_area',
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
}