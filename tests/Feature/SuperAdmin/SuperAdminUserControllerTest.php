<?php

namespace Tests\Feature\SuperAdmin;

use App\Models\Institution;
use App\Models\InstitutionMembership;
use App\Models\InstitutionRoleAssignment;
use App\Models\PlatformRoleAssignment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\FoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminUserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_without_super_admin_access_are_forbidden_from_user_directory(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('super-admin.users.index'))
            ->assertForbidden();
    }

    public function test_directory_filters_by_active_role_and_renders_user_assignments(): void
    {
        $this->seed(FoundationSeeder::class);
        $admin = $this->createSuperAdmin();
        $learner = User::factory()->create([
            'name' => 'Nji Learner',
            'email' => 'learner@example.test',
        ]);
        PlatformRoleAssignment::query()->create([
            'user_id' => $learner->id,
            'role_id' => Role::query()->where('key', 'student')->firstOrFail()->id,
        ]);
        User::factory()->create([
            'name' => 'Other Account',
            'email' => 'other@example.test',
        ]);

        $this->actingAs($admin)
            ->get(route('super-admin.users.index', [
                'q' => 'learner',
                'role' => 'student',
                'status' => 'active',
            ]))
            ->assertOk()
            ->assertViewIs('pages.super-admin.users.index')
            ->assertSee('Nji Learner')
            ->assertSee('Student')
            ->assertDontSee('Other Account');
    }

    public function test_user_profile_escapes_account_name_and_shows_identity_details(): void
    {
        $this->seed(FoundationSeeder::class);
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create([
            'name' => '<script>alert(1)</script>',
            'email' => 'safe@example.test',
        ]);
        $institution = Institution::query()->create([
            'created_by' => $admin->id,
            'name' => 'Nji College',
            'slug' => 'nji-college',
            'contact_email' => 'contact@nji.example',
            'status' => 'active',
        ]);
        InstitutionMembership::query()->create([
            'institution_id' => $institution->id,
            'user_id' => $user->id,
            'status' => 'active',
            'joined_at' => now(),
        ]);
        InstitutionRoleAssignment::query()->create([
            'institution_id' => $institution->id,
            'user_id' => $user->id,
            'role_id' => Role::query()->where('key', 'institution_student')->firstOrFail()->id,
        ]);

        $this->actingAs($admin)
            ->get(route('super-admin.users.show', $user))
            ->assertOk()
            ->assertViewIs('pages.super-admin.users.show')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('Nji College')
            ->assertSee('Institution student');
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
