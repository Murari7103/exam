<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Question extends Model
{
    protected $fillable = [
        'question_text',
        'question_image',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
        'explanation',
        'exam_category',
        'subject',
        'topic',
        'difficulty',
        'marks',
        'negative_marks',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'marks' => 'decimal:2',
            'negative_marks' => 'decimal:2',
        ];
    }

    public function mockTests(): BelongsToMany
    {
        return $this->belongsToMany(
            MockTest::class,
            'mock_test_questions'
        )->withPivot([
            'id',
            'question_order',
            'marks',
            'negative_marks',
        ])->withTimestamps();
    }
}
