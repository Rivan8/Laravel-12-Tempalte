<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class OnlinePresenceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', [
            '--path' => 'database/migrations/0001_01_01_000000_create_users_table.php',
        ])->assertSuccessful();
    }

    public function test_only_an_authenticated_admin_can_see_online_accounts(): void
    {
        $this->postJson(route('presence.heartbeat'))->assertUnauthorized();
        $this->postJson(route('admin.online-users'))->assertUnauthorized();
        $this->get('/auto-login')->assertRedirect(route('login'));
        $this->assertGuest();

        foreach (['Member', 'Fasilitator'] as $role) {
            $user = $this->createUser($role);
            $this->actingAs($user)->postJson(route('presence.heartbeat'))->assertNoContent();
            $this->postJson(route('admin.online-users'))->assertForbidden();
        }

        $this->actingAs($this->createUser('Admin'))->postJson(route('admin.online-users'))
            ->assertOk()->assertJsonCount(3, 'users')->assertJsonMissingPath('users.0.email');
    }

    public function test_latest_heartbeat_extends_one_account_until_exactly_ninety_seconds(): void
    {
        $this->freezeSecond();
        $member = $this->createUser('Member');
        $admin = $this->createUser('Admin');
        $this->actingAs($member)->postJson(route('presence.heartbeat'), ['user_id' => $admin->id])->assertNoContent();
        $this->travel(30)->seconds();
        $this->postJson(route('presence.heartbeat'))->assertNoContent();
        $lastSeen = now()->timestamp;

        $this->travel(89)->seconds();
        $this->actingAs($admin)->postJson(route('admin.online-users'))
            ->assertOk()->assertJsonCount(2, 'users')->assertJsonPath('users.0.id', $admin->id)
            ->assertJsonPath('users.1', [
                'id' => $member->id,
                'name' => $member->nama_lengkap,
                'role' => 'Member',
                'last_seen' => $lastSeen,
            ]);

        $this->travel(1)->second();
        $this->postJson(route('admin.online-users'))->assertOk()->assertJsonCount(1, 'users')
            ->assertJsonPath('users.0.id', $admin->id);
    }

    private function createUser(string $role): User
    {
        return User::create([
            'nama_lengkap' => "Contoh $role",
            'email' => strtolower($role).'@example.test',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => '000',
            'role' => $role,
            'password' => 'test-password',
        ]);
    }
}
