<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['department_id', 'code', 'slug', 'name', 'qualification', 'description', 'is_active'])]
class Programme extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function specialties(): HasMany
    {
        return $this->hasMany(Specialty::class);
    }

    public function courseMappings(): HasMany
    {
        return $this->hasMany(ProgrammeCourse::class);
    }

    public function institutionEnrolments(): HasMany
    {
        return $this->hasMany(InstitutionEnrolment::class);
    }

    public function partnershipProgrammes(): HasMany
    {
        return $this->hasMany(PartnershipProgramme::class);
    }
}
