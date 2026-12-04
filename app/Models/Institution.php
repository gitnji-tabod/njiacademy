<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'created_by', 'approved_by', 'name', 'slug', 'legal_name', 'registration_number',
    'contact_email', 'contact_phone', 'website', 'country_code', 'status', 'approved_at',
])]
class Institution extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['approved_at' => 'datetime'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(InstitutionApplication::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(InstitutionSetting::class);
    }

    public function licences(): HasMany
    {
        return $this->hasMany(InstitutionLicence::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(InstitutionMembership::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'institution_memberships')
            ->withPivot(['status', 'joined_at', 'left_at'])
            ->withTimestamps();
    }

    public function roleAssignments(): HasMany
    {
        return $this->hasMany(InstitutionRoleAssignment::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(InstitutionInvitation::class);
    }

    public function courseOfferings(): HasMany
    {
        return $this->hasMany(InstitutionCourseOffering::class);
    }

    public function enrolments(): HasMany
    {
        return $this->hasMany(InstitutionEnrolment::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'owner_institution_id');
    }

    public function activeLicence(): HasOne
    {
        return $this->hasOne(InstitutionLicence::class)
            ->where('status', 'active')
            ->where(function ($query): void {
                $query->whereNull('starts_on')->orWhereDate('starts_on', '<=', today());
            })
            ->where(function ($query): void {
                $query->whereNull('ends_on')->orWhereDate('ends_on', '>=', today());
            });
    }
}
