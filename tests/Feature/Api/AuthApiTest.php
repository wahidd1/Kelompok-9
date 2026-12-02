<?php

namespace Tests\Feature\Api;

use App\Models\Admin;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_fetch_profile_update_and_logout(): void
    {
        $register = $this->postJson('/api/register', [
            'username' => 'nadia',
            'email' => 'nadia@example.com',
            'password' => 'password123',
            'gender' => 'perempuan',
            'umur' => 21,
        ]);

        $register->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.role', 'user')
            ->assertJsonPath('data.user.email', 'nadia@example.com');

        $token = $register->json('data.token');
        $this->assertNotEmpty($token);

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.role', 'user')
            ->assertJsonPath('data.user.username', 'nadia');

        $this->withToken($token)
            ->putJson('/api/me', [
                'username' => 'nadia_updated',
                'umur' => 22,
            ])
            ->assertOk()
            ->assertJsonPath('data.user.username', 'nadia_updated')
            ->assertJsonPath('data.user.umur', 22);

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertStatus(401);
    }

    public function test_admin_can_login_and_logout_all_tokens(): void
    {
        Admin::create([
            'username' => 'admin_utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'salah',
            'role' => 'admin',
        ])->assertStatus(401);

        $login1 = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'secret123',
            'role' => 'admin',
        ])->assertOk()
            ->assertJsonPath('data.role', 'admin');

        $login2 = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'secret123',
            'role' => 'admin',
        ])->assertOk();

        $token1 = $login1->json('data.token');
        $token2 = $login2->json('data.token');

        $this->withToken($token1)->postJson('/api/logout-all')->assertOk();

        $this->withToken($token1)->getJson('/api/me')->assertStatus(401);
        $this->withToken($token2)->getJson('/api/me')->assertStatus(401);
    }

    public function test_role_boundaries_are_enforced(): void
    {
        Pengguna::create([
            'username' => 'budi',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'gender' => 'laki-laki',
            'umur' => 25,
            'tanggal_daftar' => now(),
        ]);

        Admin::create([
            'username' => 'admin1',
            'email' => 'admin1@example.com',
            'password' => Hash::make('password123'),
        ]);

        $userToken = $this->postJson('/api/login', [
            'email' => 'budi@example.com',
            'password' => 'password123',
        ])->json('data.token');

        $adminToken = $this->postJson('/api/login', [
            'email' => 'admin1@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ])->json('data.token');

        $this->withToken($userToken)->getJson('/api/admin/laporan')->assertStatus(403);
        $this->withToken($adminToken)->postJson('/api/feedback', ['isi_feedback' => 'Tes'])->assertStatus(403);
    }
}
