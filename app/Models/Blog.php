<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;

class Blog extends Model
{
     use HasFactory, HasUuids, LogsActivity, HasCustomFields;
     protected $fillable = [
        'uuid',
        'title',
        'excerpt',
        'featured_image',
        'date',
        'link',
        'author',
        'categories',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getCategoryListAttribute()
    {
        if (empty($this->categories)) {
            return collect();
        }
        $catIds = json_decode($this->categories, true);
        if (!is_array($catIds) || empty($catIds)) {
            return collect();
        }
        return Category::whereIn('id', $catIds)->get();
    }
}
