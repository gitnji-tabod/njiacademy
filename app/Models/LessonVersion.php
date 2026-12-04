<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['lesson_id', 'created_by', 'version', 'body', 'status', 'published_at'])]
class LessonVersion extends Model
{
    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function publications(): HasMany
    {
        return $this->hasMany(ContentPublication::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ContentReview::class);
    }
}
