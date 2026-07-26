<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ActiveSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_shows_active_sessions(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession([])
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Active sessions')
            ->assertSee('Login security');
    }

    public function test_user_can_end_another_session(): void
    {
        $user = User::factory()->create();

        DB::table('sessions')->insert([
            'id' => 'foreign-session-id',
            'user_id' => $user->id,
            'ip_address' => '1.2.3.4',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0) Chrome/120.0.0.0',
            'payload' => base64_encode('test'),
            'last_activity' => now()->getTimestamp(),
        ]);

        $this->actingAs($user)
            ->delete(route('profile.sessions.destroy', 'foreign-session-id'))
            ->assertRedirect();

        $this->assertDatabaseMissing('sessions', [
            'id' => 'foreign-session-id',
        ]);
    }

    public function test_user_can_end_all_other_sessions(): void
    {
        $user = User::factory()->create();

        DB::table('sessions')->insert([
            [
                'id' => 'other-a',
                'user_id' => $user->id,
                'ip_address' => '1.1.1.1',
                'user_agent' => 'Chrome',
                'payload' => base64_encode('a'),
                'last_activity' => now()->getTimestamp(),
            ],
            [
                'id' => 'other-b',
                'user_id' => $user->id,
                'ip_address' => '2.2.2.2',
                'user_agent' => 'Firefox',
                'payload' => base64_encode('b'),
                'last_activity' => now()->getTimestamp(),
            ],
        ]);

        $this->actingAs($user)
            ->delete(route('profile.sessions.destroy-others'))
            ->assertRedirect()
            ->assertSessionHas('status', 'other-sessions-revoked');

        $this->assertDatabaseMissing('sessions', ['id' => 'other-a']);
        $this->assertDatabaseMissing('sessions', ['id' => 'other-b']);
    }
}
