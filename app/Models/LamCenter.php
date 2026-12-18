<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LamCenter extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'lam_centers';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'city_id',
        'center_id',
        'code',
        'status',
        'created_at',
    ];
    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
