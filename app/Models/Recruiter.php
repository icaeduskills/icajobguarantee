<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;

class Recruiter extends Model
{
    use HasFactory, LogsActivity, HasCustomFields, SoftDeletes, HasUuids;
    protected $table = 'recruiters';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'featured_image',
        'name',
        'center_id',
        'status',
        'created_at'
    ];
    
    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
