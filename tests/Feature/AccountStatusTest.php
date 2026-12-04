<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_accounts_cannot_log_in(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['account_status' => 'pending'])->save();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_suspended_accounts_cannot_log_in_even_if_their_status_is_active(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['suspended_at' => now()])->save();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_registration_sets_the_account_activation_timestamp(): void
    {
        $this->post(route('register'), [
            'name' => 'HND Learner',
            'email' => 'hnd-learner@example.com',
            'password' => 'strong-password',
            'password_confirmation' => 'strong-password',
        ])->assertRedirect(route('home'));

        $user = User::query()->where('email', 'hnd-learner@example.com')->firstOrFail();

        self::assertSame('active', $user->account_status);
        self::assertNotNull($user->activated_at);
    }
}
