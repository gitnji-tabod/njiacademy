<?php

namespace App\Services\Learning;

use App\Models\ContentAsset;
use App\Models\Course;
use App\Models\CourseOfferingTutor;
use App\Models\InstitutionCourseEnrolment;
use App\Models\PartnershipCourseEnrolment;
use App\Models\PlatformTutorAssignment;
use App\Models\User;

class CourseAccessService
{
    public function canAccess(User $user, Course $course): bool
    {
        if (! $user->isAccountActive()) {
            return false;
        }

        if ($user->hasPlatformRole('super_admin') || $user->hasPlatformPermission('content.manage')) {
            return true;
        }

        if ($course->trashed()
            || $course->status !== 'published'
            || $course->published_at === null
            || $course->published_at->isFuture()) {
            return false;
        }

        return $this->hasDirectEntitlement($user, $course)
            || $this->hasInstitutionAccess($user, $course)
            || $this->hasPartnershipAccess($user, $course)
            || $this->hasTutorAssignment($user, $course);
    }

    public function canAccessAsset(User $user, ContentAsset $asset): bool
    {
        if (! $user->isAccountActive()) {
            return false;
        }

        foreach ($asset->resources()->with('lesson.courseModule.course')->get() as $resource) {
            $course = $resource->lesson?->courseModule?->course;

            if ($course !== null && $this->canAccess($user, $course)) {
                return true;
            }
        }

        return false;
    }

    private function hasDirectEntitlement(User $user, Course $course): bool
    {
        return $user->entitlements()
            ->where('status', 'active')
            ->whereNull('revoked_at')
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->where(function ($query) use ($course): void {
                $query->where('course_id', $course->id)
                    ->orWhereHas('package.items', fn ($items) => $items->where('course_id', $course->id));
            })
            ->exists();
    }

    private function hasInstitutionAccess(User $user, Course $course): bool
    {
        return InstitutionCourseEnrolment::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('offering', function ($offering) use ($user, $course): void {
                $offering->where('course_id', $course->id)
                    ->where('status', 'active')
                    ->whereHas('institution', function ($institution) use ($user): void {
                        $institution->where('status', 'active')
                            ->whereHas('activeLicence')
                            ->whereHas('memberships', fn ($membership) => $membership
                                ->where('user_id', $user->id)
                                ->where('status', 'active'));
                    });
            })
            ->exists();
    }

    private function hasPartnershipAccess(User $user, Course $course): bool
    {
        return PartnershipCourseEnrolment::query()
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->whereHas('enrolment', function ($enrolment) use ($user): void {
                $enrolment->where('user_id', $user->id)
                    ->where('status', 'active')
                    ->where(function ($cohort): void {
                        $cohort->whereNull('partnership_cohort_id')
                            ->orWhereHas('cohort', fn ($cohortQuery) => $cohortQuery
                                ->where('status', 'active')
                                ->where(fn ($query) => $query->whereNull('starts_on')
                                    ->orWhereDate('starts_on', '<=', today()))
                                ->where(fn ($query) => $query->whereNull('ends_on')
                                    ->orWhereDate('ends_on', '>=', today())));
                    })
                    ->whereHas('partnershipProgramme', fn ($programme) => $programme
                        ->where('status', 'active')
                        ->where(fn ($query) => $query->whereNull('starts_on')
                            ->orWhereDate('starts_on', '<=', today()))
                        ->where(fn ($query) => $query->whereNull('ends_on')
                            ->orWhereDate('ends_on', '>=', today()))
                        ->whereHas('partnership', fn ($partnership) => $partnership
                            ->where('status', 'active')));
            })
            ->exists();
    }

    private function hasTutorAssignment(User $user, Course $course): bool
    {
        $hasPlatformAssignment = PlatformTutorAssignment::query()
            ->where('user_id', $user->id)
            ->where(function ($query) use ($course): void {
                $query->where('course_id', $course->id)
                    ->orWhere(function ($query) use ($course): void {
                        $query->whereNull('course_id')
                            ->whereHas(
                                'cohort.partnershipProgramme.programme.courseMappings',
                                fn ($mapping) => $mapping->where('course_id', $course->id),
                            );
                    });
            })
            ->whereNull('revoked_at')
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->whereHas('cohort', fn ($cohort) => $cohort->where('status', 'active')
                ->whereHas('partnershipProgramme', fn ($programme) => $programme
                    ->where('status', 'active')
                    ->where(fn ($query) => $query->whereNull('starts_on')
                        ->orWhereDate('starts_on', '<=', today()))
                    ->where(fn ($query) => $query->whereNull('ends_on')
                        ->orWhereDate('ends_on', '>=', today()))
                    ->whereHas('partnership', fn ($partnership) => $partnership
                        ->where('status', 'active'))))
            ->exists();

        if ($hasPlatformAssignment) {
            return true;
        }

        return CourseOfferingTutor::query()
            ->where('user_id', $user->id)
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->whereHas('offering', function ($offering) use ($user, $course): void {
                $offering->where('course_id', $course->id)
                    ->where('status', 'active')
                    ->whereHas('institution', function ($institution) use ($user): void {
                        $institution->where('status', 'active')
                            ->whereHas('activeLicence')
                            ->whereHas('memberships', fn ($membership) => $membership
                                ->where('user_id', $user->id)
                                ->where('status', 'active'));
                    });
            })
            ->exists();
    }
}
