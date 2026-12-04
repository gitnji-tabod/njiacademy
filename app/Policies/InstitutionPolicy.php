<?php

namespace App\Policies;

use App\Models\Institution;
use App\Models\User;

class InstitutionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAccountActive()
            && ($user->hasPlatformPermission('institutions.view')
                || $user->institutionMemberships()->where('status', 'active')->exists());
    }

    public function view(User $user, Institution $institution): bool
    {
        return $user->hasPlatformRole('super_admin')
            || $user->hasInstitutionPermission($institution->id, 'institutions.view');
    }

    public function update(User $user, Institution $institution): bool
    {
        return $user->hasPlatformRole('super_admin')
            || $user->hasInstitutionPermission($institution->id, 'institutions.manage');
    }

    public function createInvitation(User $user, Institution $institution): bool
    {
        return $institution->status === 'active'
            && ($user->hasPlatformRole('super_admin')
                || $user->hasInstitutionPermission($institution->id, 'institutions.members.invite'));
    }
}
