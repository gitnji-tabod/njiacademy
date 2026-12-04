<?php

namespace App\Services\Institutions;

use App\Models\AuditLog;
use App\Models\Institution;
use App\Models\InstitutionApplication;
use App\Models\InstitutionMembership;
use App\Models\InstitutionRoleAssignment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InstitutionApplicationApprovalService
{
    public function approve(InstitutionApplication $application, User $reviewer): Institution
    {
        Gate::forUser($reviewer)->authorize('approve', $application);

        return DB::transaction(function () use ($application, $reviewer): Institution {
            $application = InstitutionApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->getKey());

            if ($application->status !== 'submitted' || $application->institution_id !== null) {
                throw ValidationException::withMessages([
                    'application' => 'Only a submitted application can be approved.',
                ]);
            }

            $applicant = $application->applicant;

            if (! $applicant->isAccountActive()) {
                throw ValidationException::withMessages([
                    'application' => 'The applicant account must be active before approval.',
                ]);
            }

            $adminRole = Role::query()
                ->where('key', 'institution_admin')
                ->where('scope', 'institution')
                ->firstOrFail();

            $slug = Str::slug($application->institution_name) ?: 'institution';
            $institution = Institution::create([
                'created_by' => $applicant->id,
                'approved_by' => $reviewer->id,
                'name' => $application->institution_name,
                'slug' => $slug.'-'.Str::lower(Str::random(8)),
                'legal_name' => $application->legal_name,
                'registration_number' => $application->registration_number,
                'contact_email' => $application->contact_email,
                'contact_phone' => $application->contact_phone,
                'website' => $application->website,
                'status' => 'active',
                'approved_at' => now(),
            ]);

            InstitutionMembership::create([
                'institution_id' => $institution->id,
                'user_id' => $applicant->id,
                'invited_by' => $reviewer->id,
                'status' => 'active',
                'joined_at' => now(),
            ]);

            InstitutionRoleAssignment::create([
                'institution_id' => $institution->id,
                'user_id' => $applicant->id,
                'role_id' => $adminRole->id,
                'assigned_by' => $reviewer->id,
                'starts_at' => now(),
            ]);

            $application->update([
                'institution_id' => $institution->id,
                'reviewed_by' => $reviewer->id,
                'status' => 'approved',
                'reviewed_at' => now(),
            ]);

            AuditLog::create([
                'actor_user_id' => $reviewer->id,
                'institution_id' => $institution->id,
                'event_key' => 'institution.application.approved',
                'subject_type' => InstitutionApplication::class,
                'subject_id' => $application->id,
                'metadata' => ['institution_id' => $institution->id],
                'occurred_at' => now(),
            ]);

            return $institution;
        });
    }
}
