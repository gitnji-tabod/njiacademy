<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['academic_year_id', 'number', 'name', 'starts_on', 'ends_on', 'status'])]
class Semester extends Model
{
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function courseMappings(): HasMany
    {
        return $this->hasMany(ProgrammeCourse::class);
    }

    public function courseOfferings(): HasMany
    {
        return $this->hasMany(InstitutionCourseOffering::class);
    }
}
