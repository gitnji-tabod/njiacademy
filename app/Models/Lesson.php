<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'course_module_id', 'code', 'title', 'summary', 'learning_objectives',
    'estimated_duration_minutes', 'position', 'status',
])]
class Lesson extends Model
{
    protected function casts(): array
    {
        return ['estimated_duration_minutes' => 'integer'];
    }

    public function courseModule(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(LessonVersion::class)->orderByDesc('version');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class)->orderBy('position');
    }

    public function links(): HasMany
    {
        return $this->hasMany(LessonLink::class)->orderBy('position');
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(LessonQuiz::class);
    }

    public function learningProgress(): HasMany
    {
        return $this->hasMany(LearningProgress::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }
}
