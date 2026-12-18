<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
class FaqCategory extends Model
{
    use HasFactory, HasUuids, SoftDeletes, LogsActivity, HasCustomFields;
    protected $table = 'faq_categories';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'title',
        'slug',
        'description',
        'banner_image',
        'parent_id',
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
    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
