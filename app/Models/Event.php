<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
class Event extends Model
{
    use HasFactory, HasUuids, SoftDeletes, LogsActivity, HasCustomFields;
    protected $table = 'events';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'event_type_id',
        'name',
        'title',
        'slug',
        'center_id',
        'banner_image',
        'featured_image',
        'speaker_avatar',
        'speaker',
        'excerpt',
        'description',
        'start_date',
        'end_date',
        'venue',
        'online_link',
        'gmap',
        'interested',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'status',
        'created_at'
    ];
    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}