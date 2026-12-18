<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pincode extends Model
{
    use HasFactory;
    protected $table = 'pincodes';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id', 'city_id', 'center_id', 'name', 'created_at', 'updated_at',
    ];

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    public function center()
    {
        return $this->belongsTo(Center::class, 'center_id', 'id')->withTrashed();
    }
}
