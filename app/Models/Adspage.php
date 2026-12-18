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
}