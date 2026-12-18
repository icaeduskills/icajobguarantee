<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployabilityTest extends Model
{
    use HasFactory;

    protected $table = 'employability_tests';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'instructions',
        'total_marks',
        'total_time_limit',
        'pass_marks',
        'negative_marks_per_question',
        'randomize_questions',
        'prevent_copy_paste',
        'prevent_right_click',
        'prevent_dev_tools',
        'status',
    ];

    protected $casts = [
        'total_marks' => 'decimal:2',
        'pass_marks' => 'decimal:2',
        'negative_marks_per_question' => 'decimal:2',
        'randomize_questions' => 'boolean',
        'prevent_copy_paste' => 'boolean',
        'prevent_right_click' => 'boolean',
        'prevent_dev_tools' => 'boolean',
    ];

    public function questionSets()
    {
        return $this->hasMany(EmployabilityQuestionSet::class, 'employability_test_id')->orderBy('sort_order', 'asc');
    }

    public function questions()
    {
        return $this->hasMany(EmployabilityQuestion::class, 'employability_test_id')->orderBy('sort_order', 'asc');
    }

    public function attempts()
    {
        return $this->hasMany(EmployabilityTestAttempt::class, 'employability_test_id');
    }
}
