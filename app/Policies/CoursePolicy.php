<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\Institution;
use App\Models\User;
use App\Services\Learning\CourseAccessService;

class CoursePolicy
{
    public function __construct(private CourseAccessService $courseAccess) {}

    public function viewAny(User $user): bool
    {
        return $user->isAccountActive();
    }

    public function view(User $user, Course $course): bool
    {
        if ($user->hasPlatformPermission('content.manage')) {
            return true;
        }

        if ($course->owner_institution_id !== null
            && ($user->hasInstitutionPermission($course->owner_institution_id, 'content.manage')
                || $user->hasInstitutionPermission($course->owner_institution_id, 'courses.manage'))) {
            return true;
        }

        return $course->status === 'published'
            && $course->published_at !== null
            && $course->published_at->isPast()
            && $this->courseAccess->canAccess($user, $course);
    }

    public function create(User $user, ?Institution $institution = null): bool
    {
        if ($user->hasPlatformPermission('courses.manage')
            || $user->hasPlatformPermission('content.manage')) {
            return true;
        }

        return $institution !== null
            && $user->hasInstitutionPermission($institution->id, 'courses.manage');
    }

    public function update(User $user, Course $course): bool
    {
        if ($user->hasPlatformPermission('courses.manage')
            || $user->hasPlatformPermission('content.manage')) {
            return true;
        }

        return $course->owner_institution_id !== null
            && $user->hasInstitutionPermission($course->owner_institution_id, 'courses.manage');
    }

    public function delete(User $user, Course $course): bool
    {
        return $this->update($user, $course);
    }
}
