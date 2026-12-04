<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'institution_course_offering_id', 'institution_enrolment_id', 'user_id',
    'enrolled_by', 'status', 'enrolled_at', 'completed_at',
])]
class InstitutionCourseEnrolment extends Model
{
    protected function casts(): array
    {
        return [
            'enrolled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function offering(): BelongsTo
    {
        return $this->belongsTo(InstitutionCourseOffering::class, 'institution_course_offering_id');
    }

    public function institutionEnrolment(): BelongsTo
    {
        return $this->belongsTo(InstitutionEnrolment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function enroller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enrolled_by');
    }
}
