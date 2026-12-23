<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MockTest extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'exam_category',
        'subject',
        'topic',
        'duration_minutes',
        'total_questions',
        'total_marks',
        'marks_per_question',
        'negative_marks',
        'is_published',
        'published_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'total_marks' => 'decimal:2',
            'marks_per_question' => 'decimal:2',
            'negative_marks' => 'decimal:2',
        ];
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(
            Question::class,
            'mock_test_questions'
        )->withPivot([
            'id',
            'question_order',
            'marks',
            'negative_marks',
        ])->withTimestamps()
            ->orderByPivot('question_order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(TestAttempt::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
