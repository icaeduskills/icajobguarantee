<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployabilityTestAttempt extends Model
{
    use HasFactory;

    protected $table = 'employability_test_attempts';

    protected $fillable = [
        'employability_test_id',
        'candidate_name',
        'candidate_email',
        'candidate_phone',
        'user_id',
        'start_time',
        'end_time',
        'time_taken',
        'total_score',
        'percentage',
        'status',
        'answers_data',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'answers_data' => 'array',
        'total_score' => 'decimal:2',
        'percentage' => 'decimal:2',
    ];

    public function test()
    {
        return $this->belongsTo(EmployabilityTest::class, 'employability_test_id');
    }
}
