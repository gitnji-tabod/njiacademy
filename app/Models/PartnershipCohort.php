<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'partnership_programme_id', 'academic_year_id', 'name', 'code', 'status', 'starts_on', 'ends_on',
])]
class PartnershipCohort extends Model
{
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function partnershipProgramme(): BelongsTo
    {
        return $this->belongsTo(PartnershipProgramme::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function enrolments(): HasMany
    {
        return $this->hasMany(PartnershipEnrolment::class);
    }

    public function tutorAssignments(): HasMany
    {
        return $this->hasMany(PlatformTutorAssignment::class);
    }
}
