<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_links_to_login_and_registration(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);
    }

    public function test_home_page_displays_the_academy_logo_and_founder_placeholder(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(asset('images/nji-academy-logo.svg'), false)
            ->assertSee('id="founder"', false)
            ->assertSee('images/WhatsApp%20Image%202026-12-01%20at%2010.30.29%20AM.jpeg', false)
            ->assertSee('Founder story coming soon.');
    }

    public function test_authenticated_home_page_shows_logout_action(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('logout'), false)
            ->assertSee('Log out');
    }

    public function test_legacy_pages_url_redirects_to_login(): void
    {
        $this->get('/pages')->assertRedirect(route('login'));
    }

    public function test_login_and_registration_pages_render(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Sign in to your account');
        $this->get(route('register'))->assertOk()->assertSee('Create your account');
    }

    public function test_authenticated_users_are_redirected_from_login_and_registration(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirect(route('home'));

        $this->get(route('register'))->assertRedirect(route('home'));
    }

    public function test_dashboard_views_use_the_shared_dashboard_layout(): void
    {
        foreach ([
            'admin' => 'Administrator Dashboard',
            'student' => 'Student Dashboard',
            'tutor' => 'Tutor Dashboard',
        ] as $dashboard => $title) {
            $this->view("pages.{$dashboard}")
                ->assertSee($title)
                ->assertSee(route('logout'), false)
                ->assertSee('Sign out');
        }
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Nji Learner',
            'email' => 'learner@example.com',
            'password' => 'strong-password',
            'password_confirmation' => 'strong-password',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'learner@example.com',
        ]);
        $this->assertTrue(Hash::check('strong-password', User::where('email', 'learner@example.com')->value('password')));
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_password(): void
    {
        User::factory()->create(['email' => 'learner@example.com']);

        $this->from(route('register'))
            ->post(route('register'), [
                'name' => 'Nji Learner',
                'email' => 'learner@example.com',
                'password' => 'strong-password',
                'password_confirmation' => 'different-password',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('strong-password'),
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'strong-password',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_invalid_login_credentials_are_rejected(): void
    {
        $this->post(route('login'), [
            'email' => 'learner@example.com',
            'password' => 'incorrect-password',
        ])->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_rejects_an_invalid_email_input_shape(): void
    {
        $this->post(route('login'), [
            'email' => ['learner@example.com'],
            'password' => 'incorrect-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
