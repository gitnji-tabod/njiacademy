<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id', 'lesson_quiz_id', 'question_id', 'source_attempt_id',
    'last_attempt_id', 'status', 'resolved_at',
])]
class QuizRetryItem extends Model
{
    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(LessonQuiz::class, 'lesson_quiz_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function sourceAttempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class, 'source_attempt_id');
    }

    public function lastAttempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class, 'last_attempt_id');
    }
}
