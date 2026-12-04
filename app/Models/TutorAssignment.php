<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tutor_id', 'tutor_contract_id', 'institution_course_offering_id',
    'platform_tutor_assignment_id', 'assigned_by', 'status', 'starts_at', 'ends_at',
])]
class TutorAssignment extends Model
{
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(TutorContract::class, 'tutor_contract_id');
    }

    public function institutionCourseOffering(): BelongsTo
    {
        return $this->belongsTo(InstitutionCourseOffering::class);
    }

    public function platformTutorAssignment(): BelongsTo
    {
        return $this->belongsTo(PlatformTutorAssignment::class);
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
