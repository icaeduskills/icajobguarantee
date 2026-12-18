<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployabilityQuestionSet extends Model
{
    use HasFactory;

    protected $table = 'employability_question_sets';

    protected $fillable = [
        'employability_test_id',
        'title',
        'description',
        'set_time_limit',
        'sort_order',
    ];

    public function test()
    {
        return $this->belongsTo(EmployabilityTest::class, 'employability_test_id');
    }

    public function questions()
    {
        return $this->hasMany(EmployabilityQuestion::class, 'question_set_id')->orderBy('sort_order', 'asc');
    }
}
