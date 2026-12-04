<?php

namespace Tests\Feature\Manager;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Manager\Concerns\CreatesManagerAccounts;
use Tests\TestCase;

class ManagerDashboardControllerTest extends TestCase
{
    use CreatesManagerAccounts;
    use RefreshDatabase;

    public function test_unauthenticated_requests_redirect_to_login(): void
    {
        $this->get(route('manager.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_content_manager_can_view_dashboard_and_profile(): void
    {
        $manager = $this->createContentManager();

        $this->actingAs($manager)
            ->get(route('manager.dashboard'))
            ->assertOk()
            ->assertSee('Welcome, '.$manager->name)
            ->assertSee('does not expose orders');

        $this->get(route('manager.profile'))
            ->assertOk()
            ->assertSee($manager->email);
    }

    public function test_non_manager_cannot_open_manager_workspace(): void
    {
        $this->createContentManager();
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('manager.dashboard'))
            ->assertForbidden();
    }
}
