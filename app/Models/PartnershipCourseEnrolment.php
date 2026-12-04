<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'partnership_enrolment_id', 'partnership_cohort_id', 'course_id', 'assigned_by',
    'status', 'assigned_at', 'completed_at',
])]
class PartnershipCourseEnrolment extends Model
{
    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function enrolment(): BelongsTo
    {
        return $this->belongsTo(PartnershipEnrolment::class, 'partnership_enrolment_id');
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(PartnershipCohort::class, 'partnership_cohort_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
