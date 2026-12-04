<?php

namespace App\Policies;

use App\Models\InstitutionApplication;
use App\Models\User;

class InstitutionApplicationPolicy
{
    public function approve(User $user, InstitutionApplication $application): bool
    {
        return $user->hasPlatformPermission('institutions.review')
            && $application->status === 'submitted'
            && $application->institution_id === null;
    }
}
