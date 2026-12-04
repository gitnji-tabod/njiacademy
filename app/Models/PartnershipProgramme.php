<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['partnership_id', 'programme_id', 'status', 'starts_on', 'ends_on'])]
class PartnershipProgramme extends Model
{
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function partnership(): BelongsTo
    {
        return $this->belongsTo(Partnership::class);
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function cohorts(): HasMany
    {
        return $this->hasMany(PartnershipCohort::class);
    }

    public function enrolments(): HasMany
    {
        return $this->hasMany(PartnershipEnrolment::class);
    }
}
