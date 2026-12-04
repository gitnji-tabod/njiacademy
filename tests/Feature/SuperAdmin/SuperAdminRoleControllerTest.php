<?php

namespace Tests\Feature\SuperAdmin;

use App\Models\PlatformRoleAssignment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\FoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminRoleControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_inspect_platform_and_institution_role_permissions(): void
    {
        $this->seed(FoundationSeeder::class);
        $admin = User::factory()->create();
        PlatformRoleAssignment::query()->create([
            'user_id' => $admin->id,
            'role_id' => Role::query()->where('key', 'super_admin')->firstOrFail()->id,
        ]);

        $this->actingAs($admin)
            ->get(route('super-admin.roles.index'))
            ->assertOk()
            ->assertViewIs('pages.super-admin.roles.index')
            ->assertSee('Roles & permissions', false)
            ->assertSee('super_admin')
            ->assertSee('institutions.review')
            ->assertSee('institution_admin')
            ->assertSee('read-only');
    }

    public function test_users_without_super_admin_access_are_forbidden_from_role_directory(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('super-admin.roles.index'))
            ->assertForbidden();
    }
}
