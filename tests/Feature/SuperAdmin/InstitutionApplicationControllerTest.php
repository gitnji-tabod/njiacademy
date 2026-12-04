<?php

namespace Tests\Feature\SuperAdmin;

use App\Models\InstitutionApplication;
use App\Models\PlatformRoleAssignment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\FoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionApplicationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_review_a_submitted_application(): void
    {
        $this->seed(FoundationSeeder::class);
        $admin = $this->createSuperAdmin();
        $applicant = User::factory()->create([
            'name' => 'Applicant User',
            'email' => 'applicant@example.test',
        ]);
        $application = InstitutionApplication::query()->create([
            'applicant_user_id' => $applicant->id,
            'institution_name' => 'Nji Applied College',
            'legal_name' => 'Nji Applied College Ltd',
            'registration_number' => 'REG-NJI-900',
            'contact_email' => 'college@example.test',
            'application_notes' => "Application for institutional access. <script>alert('xss')</script>",
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('super-admin.applications.show', $application))
            ->assertOk()
            ->assertViewIs('pages.super-admin.applications.show')
            ->assertSee('Nji Applied College')
            ->assertSee('Application for institutional access. &lt;script&gt;alert(&#039;xss&#039;)&lt;/script&gt;', false)
            ->assertDontSee("<script>alert('xss')</script>", false)
            ->assertSee('Approve application');
    }

    public function test_approval_creates_institution_membership_and_audit_record(): void
    {
        $this->seed(FoundationSeeder::class);
        $admin = $this->createSuperAdmin();
        $applicant = User::factory()->create();
        $application = InstitutionApplication::query()->create([
            'applicant_user_id' => $applicant->id,
            'institution_name' => 'Nji Approved College',
            'contact_email' => 'approved@example.test',
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->post(route('super-admin.applications.approve', $application));

        $application->refresh();
        $this->assertSame('approved', $application->status);
        $this->assertNotNull($application->institution_id);
        $this->assertSame($admin->id, $application->reviewed_by);
        $this->assertDatabaseHas('institutions', [
            'id' => $application->institution_id,
            'name' => 'Nji Approved College',
            'approved_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('institution_memberships', [
            'institution_id' => $application->institution_id,
            'user_id' => $applicant->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'event_key' => 'institution.application.approved',
            'subject_id' => $application->id,
            'actor_user_id' => $admin->id,
        ]);
        $response->assertRedirect(route('super-admin.applications.show', $application))
            ->assertSessionHas('status', 'Institution application approved and recorded.');
    }

    public function test_users_without_super_admin_access_are_forbidden_from_approving_applications(): void
    {
        $this->seed(FoundationSeeder::class);
        $user = User::factory()->create();
        $applicant = User::factory()->create();
        $application = InstitutionApplication::query()->create([
            'applicant_user_id' => $applicant->id,
            'institution_name' => 'Restricted Application',
            'contact_email' => 'restricted@example.test',
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('super-admin.applications.approve', $application))
            ->assertForbidden();

        $application->refresh();
        $this->assertSame('submitted', $application->status);
        $this->assertNull($application->institution_id);
    }

    private function createSuperAdmin(): User
    {
        $admin = User::factory()->create();
        $role = Role::query()->where('key', 'super_admin')->firstOrFail();

        PlatformRoleAssignment::query()->create([
            'user_id' => $admin->id,
            'role_id' => $role->id,
        ]);

        return $admin;
    }
}
