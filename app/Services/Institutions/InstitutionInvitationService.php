<?php

namespace App\Services\Institutions;

use App\Models\Institution;
use App\Models\InstitutionInvitation;
use App\Models\InstitutionMembership;
use App\Models\InstitutionRoleAssignment;
use App\Models\Role;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InstitutionInvitationService
{
    public function issue(
        Institution $institution,
        User $inviter,
        Role $role,
        string $email,
        CarbonInterface $expiresAt,
    ): string {
        Gate::forUser($inviter)->authorize('createInvitation', $institution);

        if ($institution->status !== 'active' || $role->scope !== 'institution') {
            throw ValidationException::withMessages([
                'invitation' => 'Invitations require an active institution and an institution role.',
            ]);
        }

        if (! $expiresAt->isFuture()) {
            throw ValidationException::withMessages([
                'expires_at' => 'The invitation expiry must be in the future.',
            ]);
        }

        $plainToken = Str::random(64);

        DB::transaction(function () use (
            $institution,
            $inviter,
            $role,
            $email,
            $expiresAt,
            $plainToken,
        ): void {
            Institution::query()->lockForUpdate()->findOrFail($institution->getKey());

            $hasOpenInvite = InstitutionInvitation::query()
                ->where('institution_id', $institution->id)
                ->whereRaw('LOWER(email) = ?', [Str::lower($email)])
                ->whereNull('accepted_at')
                ->whereNull('revoked_at')
                ->where('expires_at', '>', now())
                ->exists();

            if ($hasOpenInvite) {
                throw ValidationException::withMessages([
                    'email' => 'An active invitation already exists for this email address.',
                ]);
            }

            InstitutionInvitation::create([
                'institution_id' => $institution->id,
                'role_id' => $role->id,
                'invited_by' => $inviter->id,
                'email' => Str::lower($email),
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => $expiresAt,
            ]);
        });

        return $plainToken;
    }

    public function accept(string $plainToken, User $user): InstitutionMembership
    {
        return DB::transaction(function () use ($plainToken, $user): InstitutionMembership {
            $invitation = $this->findOpenInvitation($plainToken);

            if (Str::lower($user->email) !== Str::lower($invitation->email)) {
                throw new AuthorizationException('This invitation belongs to another email address.');
            }

            if (! $user->isAccountActive()) {
                throw new AuthorizationException('The account is not active.');
            }

            return $this->completeAcceptance($invitation, $user);
        });
    }

    public function registerFromInvitation(
        string $plainToken,
        string $name,
        string $password,
    ): User {
        return DB::transaction(function () use ($plainToken, $name, $password): User {
            $invitation = $this->findOpenInvitation($plainToken);
            $email = Str::lower($invitation->email);

            if (User::query()->whereRaw('LOWER(email) = ?', [$email])->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'An account already exists for this invitation. Sign in to accept it.',
                ]);
            }

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);
            $user->forceFill([
                'email_verified_at' => now(),
                'activated_at' => now(),
            ])->save();

            $this->completeAcceptance($invitation, $user);

            return $user;
        });
    }

    private function findOpenInvitation(string $plainToken): InstitutionInvitation
    {
        $invitation = InstitutionInvitation::query()
            ->where('token_hash', hash('sha256', $plainToken))
            ->lockForUpdate()
            ->first();

        if ($invitation === null || ! $invitation->isOpen()) {
            throw ValidationException::withMessages([
                'invitation' => 'This invitation is invalid, expired, or has already been accepted.',
            ]);
        }

        if ($invitation->institution->status !== 'active' || $invitation->role->scope !== 'institution') {
            throw ValidationException::withMessages([
                'invitation' => 'The institution or role is no longer available.',
            ]);
        }

        return $invitation;
    }

    private function completeAcceptance(
        InstitutionInvitation $invitation,
        User $user,
    ): InstitutionMembership {
        $membership = InstitutionMembership::updateOrCreate(
            [
                'institution_id' => $invitation->institution_id,
                'user_id' => $user->id,
            ],
            [
                'invited_by' => $invitation->invited_by,
                'status' => 'active',
                'joined_at' => now(),
                'left_at' => null,
            ],
        );

        InstitutionRoleAssignment::updateOrCreate(
            [
                'institution_id' => $invitation->institution_id,
                'user_id' => $user->id,
                'role_id' => $invitation->role_id,
            ],
            [
                'assigned_by' => $invitation->invited_by,
                'starts_at' => now(),
                'expires_at' => null,
                'revoked_at' => null,
            ],
        );

        $invitation->update([
            'accepted_by' => $user->id,
            'accepted_at' => now(),
        ]);

        return $membership;
    }
}
