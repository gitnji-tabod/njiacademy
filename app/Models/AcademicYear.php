<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'starts_on', 'ends_on', 'status'])]
class AcademicYear extends Model
{
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function semesters(): HasMany
    {
        return $this->hasMany(Semester::class);
    }

    public function courseMappings(): HasMany
    {
        return $this->hasMany(ProgrammeCourse::class);
    }

    public function institutionEnrolments(): HasMany
    {
        return $this->hasMany(InstitutionEnrolment::class);
    }

    public function courseOfferings(): HasMany
    {
        return $this->hasMany(InstitutionCourseOffering::class);
    }

    public function partnershipCohorts(): HasMany
    {
        return $this->hasMany(PartnershipCohort::class);
    }
}
