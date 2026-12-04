<?php

namespace Tests\Feature\Services\Institutions;

use App\Models\Institution;
use App\Models\InstitutionInvitation;
use App\Models\InstitutionMembership;
use App\Models\InstitutionRoleAssignment;
use App\Models\Role;
use App\Models\User;
use App\Services\Institutions\InstitutionInvitationService;
use Database\Seeders\FoundationSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class InstitutionInvitationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_accepting_an_invitation_activates_membership_and_role_and_prevents_replay(): void
    {
        $this->seed(FoundationSeeder::class);
        [$institution, $inviter] = $this->createInstitutionAdmin();
        $role = Role::query()->where('key', 'institution_student')->firstOrFail();
        $invitee = User::factory()->create(['email' => 'learner@example.com']);
        $service = app(InstitutionInvitationService::class);
        self::assertTrue($inviter->hasInstitutionRole($institution->id, 'institution_admin'));
        self::assertTrue($inviter->hasInstitutionPermission(
            $institution->id,
            'institutions.members.invite',
        ));
        $token = $service->issue($institution, $inviter, $role, $invitee->email, now()->addDay());

        $invitation = InstitutionInvitation::query()->firstOrFail();
        self::assertSame(hash('sha256', $token), $invitation->token_hash);
        self::assertNotSame($token, $invitation->token_hash);

        $membership = $service->accept($token, $invitee);

        self::assertSame('active', $membership->status);
        self::assertTrue($invitee->hasInstitutionRole($institution->id, 'institution_student'));
        self::assertSame($invitee->id, $invitation->fresh()->accepted_by);
        self::assertSame(2, InstitutionMembership::query()->count());
        self::assertSame(2, InstitutionRoleAssignment::query()->count());

        try {
            $service->accept($token, $invitee);
        } catch (ValidationException) {
            self::assertSame(2, InstitutionMembership::query()->count());

            return;
        }

        self::fail('An accepted invitation was accepted a second time.');
    }

    public function test_invitation_registration_activates_the_account_and_verifies_its_email(): void
    {
        $this->seed(FoundationSeeder::class);
        [$institution, $inviter] = $this->createInstitutionAdmin();
        $studentRole = Role::query()->where('key', 'institution_student')->firstOrFail();
        $service = app(InstitutionInvitationService::class);
        $token = $service->issue(
            $institution,
            $inviter,
            $studentRole,
            'new-learner@example.com',
            now()->addDay(),
        );

        $user = $service->registerFromInvitation($token, 'New Learner', 'a-long-password');

        self::assertSame('active', $user->account_status);
        self::assertNotNull($user->activated_at);
        self::assertNotNull($user->email_verified_at);
        self::assertTrue(password_verify('a-long-password', $user->password));
        self::assertTrue($user->hasInstitutionRole($institution->id, 'institution_student'));
        self::assertDatabaseCount('users', 2);
    }

    public function test_institution_admin_cannot_issue_an_invitation_for_another_institution(): void
    {
        $this->seed(FoundationSeeder::class);
        [$institution, $inviter, $role] = $this->createInstitutionAdmin();
        $otherOwner = User::factory()->create();
        $otherInstitution = Institution::create([
            'created_by' => $otherOwner->id,
            'name' => 'Other College',
            'slug' => 'other-college',
            'contact_email' => 'other@example.com',
            'status' => 'active',
        ]);

        try {
            app(InstitutionInvitationService::class)->issue(
                $otherInstitution,
                $inviter,
                $role,
                'outsider@example.com',
                now()->addDay(),
            );
        } catch (AuthorizationException) {
            self::assertSame(0, InstitutionInvitation::query()->count());

            return;
        }

        self::fail('An institution administrator invited a member to a different institution.');
    }

    /**
     * @return array{Institution, User, Role}
     */
    private function createInstitutionAdmin(): array
    {
        $admin = User::factory()->create();
        $institution = Institution::create([
            'created_by' => $admin->id,
            'name' => 'Inviting College',
            'slug' => 'inviting-college',
            'contact_email' => 'admin@inviting.example',
            'status' => 'active',
        ]);
        $role = Role::query()->where('key', 'institution_admin')->firstOrFail();

        InstitutionMembership::create([
            'institution_id' => $institution->id,
            'user_id' => $admin->id,
            'status' => 'active',
            'joined_at' => now(),
        ]);
        InstitutionRoleAssignment::create([
            'institution_id' => $institution->id,
            'user_id' => $admin->id,
            'role_id' => $role->id,
            'starts_at' => now(),
        ]);

        return [$institution, $admin, $role];
    }
}
