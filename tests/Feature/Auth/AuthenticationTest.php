<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\LoginVerificationCode;
use App\Support\LoginOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_login_requires_email_verification_code_before_session(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login.verify', absolute: false));
        $this->assertEquals($user->id, session(LoginOtp::SESSION_USER_KEY));

        Notification::assertSentTo($user, LoginVerificationCode::class);
    }

    public function test_users_can_authenticate_after_verifying_login_code(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $code = null;
        Notification::assertSentTo($user, LoginVerificationCode::class, function (LoginVerificationCode $notification) use (&$code) {
            $code = $notification->code;

            return true;
        });

        $response = $this->post('/login/verify', [
            'code' => $code,
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('account.dashboard', absolute: false));
    }

    public function test_login_code_marks_unverified_email_as_verified(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $code = null;
        Notification::assertSentTo($user, LoginVerificationCode::class, function (LoginVerificationCode $notification) use (&$code) {
            $code = $notification->code;

            return true;
        });

        $response = $this->post('/login/verify', [
            'code' => $code,
        ]);

        $response->assertRedirect(route('account.dashboard', absolute: false));
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_unverified_admin_reaches_admin_dashboard_after_login_code(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create(['role' => 'admin']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $code = null;
        Notification::assertSentTo($user, LoginVerificationCode::class, function (LoginVerificationCode $notification) use (&$code) {
            $code = $notification->code;

            return true;
        });

        $response = $this->post('/login/verify', [
            'code' => $code,
        ]);

        $response->assertRedirect(route('admin.dashboard', absolute: false));
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $this->assertNull(session(LoginOtp::SESSION_USER_KEY));
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
