<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;

class Testimonial extends Model
{
    use HasFactory, HasUuids, SoftDeletes, LogsActivity, HasCustomFields;
    protected $table = 'testimonials';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'featured_image',
        'name',
        'course_id',
        'center_id',
        'dasignation',
        'placed_at',
        'comment',
        'video',
        'status',
        'created_at'
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}