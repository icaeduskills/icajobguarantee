<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
class Placement extends Model
{
    use HasFactory, HasUuids, SoftDeletes, LogsActivity, HasCustomFields;
    protected $table = 'placements';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'featured_image',
        'name',
        'course_id',
        'dasignation',
        'placed_at',
        'joining_salary',
        'center_id',
        'status',
        'created_at',
    ];
    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
