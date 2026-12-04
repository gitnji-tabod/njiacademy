<?php

namespace Tests\Feature\Services\Institutions;

use App\Models\Institution;
use App\Models\InstitutionApplication;
use App\Models\PlatformRoleAssignment;
use App\Models\Role;
use App\Models\User;
use App\Services\Institutions\InstitutionApplicationApprovalService;
use Database\Seeders\FoundationSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionApplicationApprovalServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_approving_an_application_creates_the_institution_and_applicant_admin_membership(): void
    {
        $this->seed(FoundationSeeder::class);

        $applicant = User::factory()->create();
        $reviewer = User::factory()->create();
        $adminRole = Role::query()->where('key', 'super_admin')->firstOrFail();

        PlatformRoleAssignment::create([
            'user_id' => $reviewer->id,
            'role_id' => $adminRole->id,
        ]);
        self::assertTrue($reviewer->hasPlatformRole('super_admin'));
        self::assertTrue($reviewer->hasPlatformPermission('institutions.review'));

        $application = InstitutionApplication::create([
            'applicant_user_id' => $applicant->id,
            'institution_name' => 'Nji Partner College',
            'contact_email' => 'contact@nji-partner.example',
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        $institution = app(InstitutionApplicationApprovalService::class)
            ->approve($application, $reviewer);

        $this->assertDatabaseHas('institutions', [
            'id' => $institution->id,
            'created_by' => $applicant->id,
            'approved_by' => $reviewer->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('institution_memberships', [
            'institution_id' => $institution->id,
            'user_id' => $applicant->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('institution_role_assignments', [
            'institution_id' => $institution->id,
            'user_id' => $applicant->id,
            'role_id' => Role::query()->where('key', 'institution_admin')->value('id'),
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'event_key' => 'institution.application.approved',
            'institution_id' => $institution->id,
        ]);

        self::assertSame('approved', $application->fresh()->status);
        self::assertSame(1, Institution::query()->count());
    }

    public function test_unprivileged_users_cannot_approve_applications(): void
    {
        $applicant = User::factory()->create();
        $reviewer = User::factory()->create();
        $application = InstitutionApplication::create([
            'applicant_user_id' => $applicant->id,
            'institution_name' => 'Unapproved College',
            'contact_email' => 'contact@unapproved.example',
            'status' => 'submitted',
        ]);

        try {
            app(InstitutionApplicationApprovalService::class)->approve($application, $reviewer);
        } catch (AuthorizationException) {
            self::assertSame('submitted', $application->fresh()->status);
            self::assertSame(0, Institution::query()->count());

            return;
        }

        self::fail('An unprivileged user approved an institution application.');
    }
}
