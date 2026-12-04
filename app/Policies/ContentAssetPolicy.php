<?php

namespace App\Policies;

use App\Models\ContentAsset;
use App\Models\Institution;
use App\Models\User;
use App\Services\Learning\CourseAccessService;

class ContentAssetPolicy
{
    public function __construct(private CourseAccessService $courseAccess) {}

    public function view(User $user, ContentAsset $asset): bool
    {
        if ($user->hasPlatformPermission('content.manage')) {
            return true;
        }

        if ($asset->owner_institution_id !== null
            && $user->hasInstitutionPermission($asset->owner_institution_id, 'content.manage')) {
            return true;
        }

        return $this->courseAccess->canAccessAsset($user, $asset);
    }

    public function create(User $user, ?Institution $institution = null): bool
    {
        return $user->hasPlatformPermission('content.manage')
            || ($institution !== null
                && $user->hasInstitutionPermission($institution->id, 'content.manage'));
    }

    public function update(User $user, ContentAsset $asset): bool
    {
        return $user->hasPlatformPermission('content.manage')
            || ($asset->owner_institution_id !== null
                && $user->hasInstitutionPermission($asset->owner_institution_id, 'content.manage'));
    }

    public function delete(User $user, ContentAsset $asset): bool
    {
        return $this->update($user, $asset);
    }
}
