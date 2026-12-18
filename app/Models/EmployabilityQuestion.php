<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployabilityQuestion extends Model
{
    use HasFactory;

    protected $table = 'employability_questions';

    protected $fillable = [
        'employability_test_id',
        'question_set_id',
        'question',
        'question_type',
        'marks',
        'negative_marks',
        'time_limit',
        'explanation',
        'sort_order',
    ];

    protected $casts = [
        'marks' => 'decimal:2',
        'negative_marks' => 'decimal:2',
    ];

    public function test()
    {
        return $this->belongsTo(EmployabilityTest::class, 'employability_test_id');
    }

    public function questionSet()
    {
        return $this->belongsTo(EmployabilityQuestionSet::class, 'question_set_id');
    }

    public function answers()
    {
        return $this->hasMany(EmployabilityAnswer::class, 'question_id')->orderBy('sort_order', 'asc');
    }

    public function correctAnswer()
    {
        return $this->hasOne(EmployabilityAnswer::class, 'question_id')->where('is_correct', true);
    }
}
