<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestAttemptAnswer extends Model
{
    protected $fillable = [
        'test_attempt_id',
        'question_id',
        'selected_answer',
        'is_correct',
        'is_marked_for_review',
        'marks_obtained',
        'time_taken_seconds',
    ];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'is_marked_for_review' => 'boolean',
            'marks_obtained' => 'decimal:2',
        ];
    }

    public function testAttempt()
    {
        return $this->belongsTo(TestAttempt::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
