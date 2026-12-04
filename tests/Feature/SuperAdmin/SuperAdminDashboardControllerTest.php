<?php

namespace Tests\Feature\SuperAdmin;

use App\Models\Institution;
use App\Models\InstitutionApplication;
use App\Models\InstitutionLicence;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PlatformRoleAssignment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\FoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_requests_redirect_to_login(): void
    {
        $this->get(route('super-admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_users_without_the_super_admin_role_are_forbidden(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('super-admin.dashboard'))
            ->assertForbidden();
    }

    public function test_super_admin_sees_live_platform_statistics_and_verified_financial_totals(): void
    {
        $this->seed(FoundationSeeder::class);
        $admin = $this->createSuperAdmin();
        $applicant = User::factory()->create();
        $institution = Institution::query()->create([
            'created_by' => $admin->id,
            'name' => 'Nji Partner College',
            'slug' => 'nji-partner-college',
            'contact_email' => 'contact@nji-partner.example',
            'status' => 'active',
        ]);
        InstitutionLicence::query()->create([
            'institution_id' => $institution->id,
            'licence_key' => 'LIC-NJI-001',
            'status' => 'active',
            'starts_on' => today()->subDays(5),
            'ends_on' => today()->addDays(90),
            'seat_limit' => 100,
            'created_by' => $admin->id,
        ]);
        InstitutionApplication::query()->create([
            'applicant_user_id' => $applicant->id,
            'institution_name' => 'Pending Institution',
            'contact_email' => 'pending@institution.example',
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        $recentOrder = Order::query()->create([
            'user_id' => $applicant->id,
            'reference' => 'ORD-RECENT-001',
            'status' => 'paid',
            'currency' => 'XAF',
            'total_amount' => 12000,
            'created_at' => now()->subDays(3),
        ]);
        Payment::query()->create([
            'order_id' => $recentOrder->id,
            'provider' => 'test-provider',
            'currency' => 'XAF',
            'amount' => 12000,
            'status' => 'paid',
            'paid_at' => now()->subDays(3),
        ]);

        $oldOrder = Order::query()->create([
            'user_id' => $applicant->id,
            'reference' => 'ORD-OLD-001',
            'status' => 'paid',
            'currency' => 'XAF',
            'total_amount' => 30000,
            'created_at' => now()->subDays(45),
        ]);
        Payment::query()->create([
            'order_id' => $oldOrder->id,
            'provider' => 'test-provider',
            'currency' => 'XAF',
            'amount' => 30000,
            'status' => 'paid',
            'paid_at' => now()->subDays(45),
        ]);

        $this->actingAs($admin)
            ->get(route('super-admin.dashboard', ['period' => '30']))
            ->assertOk()
            ->assertViewIs('pages.super-admin.dashboard')
            ->assertViewHas('statistics', fn (array $statistics): bool => $statistics['users'] === 2
                && $statistics['institutions'] === 1
                && $statistics['pending_applications'] === 1
                && $statistics['active_licences'] === 1
                && $statistics['active_products'] === 3)
            ->assertViewHas('financialSummary', fn (array $summary): bool => $summary['gross_collections'] === 12000
                && $summary['verified_payments'] === 1
                && $summary['net_collections'] === 12000)
            ->assertSee('Independent HND Exam Preparation')
            ->assertSee('Institutional LMS')
            ->assertSee('HND Partnership Programme')
            ->assertSee('Verified payment activity');
    }

    public function test_super_admin_login_redirects_to_the_admin_dashboard(): void
    {
        $this->seed(FoundationSeeder::class);
        $admin = $this->createSuperAdmin();

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('super-admin.dashboard'));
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
