<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
class Center extends Model
{
    use HasFactory, SoftDeletes, HasUuids, HasCustomFields, LogsActivity;
    protected $table = 'centers';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'code',
        'name',
        'title',
        'slug',
        'banner_image',
        'featured_image',
        'excerpt',
        'description',
        'highlights',
        'email',
        'mobile',
        'whatsapp',
        'address',
        'gmap_location',
        'place_id',
        'review_widget',
        'courses',
        'state_id',
        'city_id',
        'district',
        'pincode',
        'center_pincode',
        'lat',
        'lng',
        'tags',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'enquiry_form_status',
        'status',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Relationship: GMB Posts associated with this Center via place_id
     */
    public function posts()
    {
        return $this->hasMany(Post::class, 'place_id', 'place_id');
    }

    /**
     * Relationship: Google Reviews associated with this Center via place_id
     */
    public function reviews()
    {
        return $this->hasMany(Review::class, 'place_id', 'place_id');
    }
}
