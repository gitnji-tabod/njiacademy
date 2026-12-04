<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'sort_order'])]
class Level extends Model
{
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
}
