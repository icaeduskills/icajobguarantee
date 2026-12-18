<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Contact extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    protected $table = 'contacts';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'email',
        'mobile',
        'message',
        'created_at'
    ];
    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
