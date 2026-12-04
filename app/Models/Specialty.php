<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['programme_id', 'code', 'slug', 'name', 'description', 'is_active'])]
class Specialty extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function courseMappings(): HasMany
    {
        return $this->hasMany(ProgrammeCourse::class);
    }

    public function institutionEnrolments(): HasMany
    {
        return $this->hasMany(InstitutionEnrolment::class);
    }
}
