<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Webinar extends Model
{
    use HasFactory;
    protected $table = 'webinars';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','name','email','phone','pincode','order_id','payment_id','payment_mode','status','response','created_at'
    ];
}
