<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'partnership_programme_id', 'partnership_cohort_id', 'user_id', 'partner_institution_id',
    'submitted_by', 'source', 'status', 'enrolled_at',
])]
class PartnershipEnrolment extends Model
{
    protected function casts(): array
    {
        return ['enrolled_at' => 'datetime'];
    }

    public function partnershipProgramme(): BelongsTo
    {
        return $this->belongsTo(PartnershipProgramme::class);
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(PartnershipCohort::class, 'partnership_cohort_id');
    }

    public function learner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function partnerInstitution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'partner_institution_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function courseEnrolments(): HasMany
    {
        return $this->hasMany(PartnershipCourseEnrolment::class);
    }
}
