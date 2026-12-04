<?php

namespace Tests\Feature\SuperAdmin;

use App\Models\Institution;
use App\Models\InstitutionLicence;
use App\Models\PlatformRoleAssignment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\FoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminInstitutionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_directory_filters_institutions_by_current_licence(): void
    {
        $this->seed(FoundationSeeder::class);
        $admin = $this->createSuperAdmin();
        $licensedInstitution = $this->createInstitution($admin, 'Licensed College', 'licensed-college');
        $this->createInstitution($admin, 'Unlicensed College', 'unlicensed-college');

        InstitutionLicence::query()->create([
            'institution_id' => $licensedInstitution->id,
            'licence_key' => 'LIC-NJI-TEST',
            'status' => 'active',
            'starts_on' => today()->subDay(),
            'ends_on' => today()->addDays(30),
            'seat_limit' => 80,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('super-admin.institutions.index', ['licence' => 'active']))
            ->assertOk()
            ->assertViewIs('pages.super-admin.institutions.index')
            ->assertSee('Licensed College')
            ->assertSee('Current')
            ->assertDontSee('Unlicensed College');
    }

    public function test_institution_profile_renders_licence_and_empty_operational_sections(): void
    {
        $this->seed(FoundationSeeder::class);
        $admin = $this->createSuperAdmin();
        $institution = $this->createInstitution($admin, 'Nji <script>alert(1)</script> College', 'nji-partner-college');
        InstitutionLicence::query()->create([
            'institution_id' => $institution->id,
            'licence_key' => 'LIC-NJI-DETAIL',
            'status' => 'active',
            'starts_on' => today()->subDay(),
            'ends_on' => today()->addDays(30),
            'seat_limit' => 120,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('super-admin.institutions.show', $institution))
            ->assertOk()
            ->assertViewIs('pages.super-admin.institutions.show')
            ->assertSee('Nji &lt;script&gt;alert(1)&lt;/script&gt; College', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('LIC-NJI-DETAIL')
            ->assertSee('No course offerings configured.')
            ->assertSee('No members found.');
    }

    private function createInstitution(User $creator, string $name, string $slug): Institution
    {
        return Institution::query()->create([
            'created_by' => $creator->id,
            'name' => $name,
            'slug' => $slug,
            'contact_email' => $slug.'@example.test',
            'status' => 'active',
        ]);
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
