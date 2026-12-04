<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'department_id', 'owner_institution_id', 'created_by', 'code', 'slug',
    'name', 'description', 'learning_objectives', 'credit_value', 'status', 'published_at',
])]
class Course extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function ownerInstitution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'owner_institution_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class);
    }

    public function courseMappings(): HasMany
    {
        return $this->hasMany(ProgrammeCourse::class);
    }

    public function institutionOfferings(): HasMany
    {
        return $this->hasMany(InstitutionCourseOffering::class);
    }

    public function partnershipEnrolments(): HasMany
    {
        return $this->hasMany(PartnershipCourseEnrolment::class);
    }

    public function productItems(): HasMany
    {
        return $this->hasMany(ProductItem::class);
    }

    public function entitlements(): HasMany
    {
        return $this->hasMany(Entitlement::class);
    }
}
