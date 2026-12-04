<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'lesson_quiz_id', 'user_id', 'attempt_number', 'score_percent',
    'correct_answers', 'total_questions', 'passed', 'status', 'started_at', 'submitted_at',
])]
class QuizAttempt extends Model
{
    protected function casts(): array
    {
        return [
            'attempt_number' => 'integer',
            'score_percent' => 'integer',
            'correct_answers' => 'integer',
            'total_questions' => 'integer',
            'passed' => 'boolean',
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(LessonQuiz::class, 'lesson_quiz_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAttemptAnswer::class);
    }

    public function sourceRetryItems(): HasMany
    {
        return $this->hasMany(QuizRetryItem::class, 'source_attempt_id');
    }

    public function lastRetryItems(): HasMany
    {
        return $this->hasMany(QuizRetryItem::class, 'last_attempt_id');
    }
}
