<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;
    protected $table = 'cities';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id', 'name', 'state_id', 'slug',
    ];

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id', 'id');
    }

    public function pincodes()
    {
        return $this->hasMany(Pincode::class, 'city_id', 'id');
    }
}
