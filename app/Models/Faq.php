<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
class Faq extends Model
{
    use HasFactory, HasUuids, SoftDeletes, LogsActivity, HasCustomFields;
    protected $table = 'faqs';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'question',
        'answer',
        'category_id',
        'model',
        'model_id',
        'status',
        'created_at'
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function categories()
    {
        $categoryIds = is_array($this->category_id) 
            ? $this->category_id 
            : json_decode($this->category_id ?? '[]', true);

        if (empty($categoryIds) || !is_array($categoryIds)) {
            return collect();
        }

        return FaqCategory::whereIn('id', $categoryIds)->get();
    }

    public function getCategoriesAttribute()
    {
        return $this->categories();
    }
}