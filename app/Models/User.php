<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = [
        'account_status' => 'active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activated_at' => 'datetime',
            'suspended_at' => 'datetime',
        ];
    }

    public function platformRoleAssignments(): HasMany
    {
        return $this->hasMany(PlatformRoleAssignment::class);
    }

    public function institutionRoleAssignments(): HasMany
    {
        return $this->hasMany(InstitutionRoleAssignment::class);
    }

    public function institutionMemberships(): HasMany
    {
        return $this->hasMany(InstitutionMembership::class);
    }

    public function institutions(): BelongsToMany
    {
        return $this->belongsToMany(Institution::class, 'institution_memberships')
            ->withPivot(['status', 'joined_at', 'left_at'])
            ->withTimestamps();
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function tutorProfile(): HasOne
    {
        return $this->hasOne(TutorProfile::class);
    }

    public function entitlements(): HasMany
    {
        return $this->hasMany(Entitlement::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function learningProgress(): HasMany
    {
        return $this->hasMany(LearningProgress::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function quizRetryItems(): HasMany
    {
        return $this->hasMany(QuizRetryItem::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function offlineDevices(): HasMany
    {
        return $this->hasMany(OfflineDevice::class);
    }

    public function tutorAssignments(): HasMany
    {
        return $this->hasMany(TutorAssignment::class, 'tutor_id');
    }

    public function tutorContracts(): HasMany
    {
        return $this->hasMany(TutorContract::class, 'tutor_id');
    }

    public function tutorPayouts(): HasMany
    {
        return $this->hasMany(TutorPayout::class, 'tutor_id');
    }

    public function courseOfferingTutors(): HasMany
    {
        return $this->hasMany(CourseOfferingTutor::class);
    }

    public function hasPlatformRole(string $roleKey): bool
    {
        if (! $this->isAccountActive()) {
            return false;
        }

        return $this->platformRoleAssignments()
            ->whereNull('revoked_at')
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->whereHas('role', fn ($query) => $query->where('key', $roleKey)->where('scope', 'platform'))
            ->exists();
    }

    public function hasInstitutionRole(int $institutionId, string $roleKey): bool
    {
        if (! $this->isAccountActive()) {
            return false;
        }

        return $this->institutionMemberships()
            ->where('institution_id', $institutionId)
            ->where('status', 'active')
            ->whereHas('institution', fn ($query) => $query->where('status', 'active'))
            ->exists()
            && $this->institutionRoleAssignments()
                ->where('institution_id', $institutionId)
                ->whereNull('revoked_at')
                ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->whereHas('role', fn ($query) => $query->where('key', $roleKey)->where('scope', 'institution'))
                ->exists();
    }

    public function hasPlatformPermission(string $permissionKey): bool
    {
        if (! $this->isAccountActive()) {
            return false;
        }

        return $this->platformRoleAssignments()
            ->whereNull('revoked_at')
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->whereHas('role.permissions', fn ($query) => $query->where('permissions.key', $permissionKey))
            ->exists();
    }

    public function hasInstitutionPermission(int $institutionId, string $permissionKey): bool
    {
        if (! $this->isAccountActive()) {
            return false;
        }

        return $this->institutionMemberships()
            ->where('institution_id', $institutionId)
            ->where('status', 'active')
            ->whereHas('institution', fn ($query) => $query->where('status', 'active'))
            ->exists()
            && $this->institutionRoleAssignments()
                ->where('institution_id', $institutionId)
                ->whereNull('revoked_at')
                ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->whereHas('role.permissions', fn ($query) => $query->where('permissions.key', $permissionKey))
                ->exists();
    }

    public function hasPermission(string $permissionKey): bool
    {
        return $this->hasPlatformRole('super_admin') || $this->hasPlatformPermission($permissionKey);
    }

    public function isAccountActive(): bool
    {
        return $this->account_status === 'active' && $this->suspended_at === null;
    }
}
