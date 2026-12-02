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

    public function test_register_requires_confirmed_password_with_letters_and_digits(): void
    {
        $this->postJson('/api/register', [
            'username' => 'nadia',
            'email' => 'nadia@example.com',
            'password' => 'abcdefgh',
            'password_confirmation' => 'abcdefgh',
            'gender' => 'perempuan',
            'umur' => 21,
        ])->assertStatus(422)->assertJsonValidationErrors(['password']);

        $res = $this->postJson('/api/register', [
            'username' => 'nadia',
            'email' => 'nadia@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'gender' => 'perempuan',
            'umur' => 21,
        ])->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.role', 'user');

        $token = $res->json('data.token');

        $this->withToken($token)->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.user.email', 'nadia@example.com');

        $this->withToken($token)->postJson('/api/logout')
            ->assertOk();

        $this->withToken($token)->getJson('/api/me')
            ->assertStatus(401);
    }

    public function test_login_rate_limiter_and_role_boundaries(): void
    {
        Admin::create([
            'username' => 'admin1',
            'email' => 'admin1@example.com',
            'password' => Hash::make('Admin1234'),
        ]);

        Pengguna::create([
            'username' => 'budi',
            'email' => 'budi@example.com',
            'password' => Hash::make('Budi1234'),
            'gender' => 'laki-laki',
            'umur' => 22,
            'tanggal_daftar' => now(),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', [
                'email' => 'budi@example.com',
                'password' => 'salah',
                'role' => 'user',
            ])->assertStatus(401);
        }

        $this->postJson('/api/login', [
            'email' => 'budi@example.com',
            'password' => 'Budi1234',
            'role' => 'user',
        ])->assertStatus(429);

        $adminToken = $this->postJson('/api/login', [
            'email' => 'admin1@example.com',
            'password' => 'Admin1234',
            'role' => 'admin',
        ])->assertOk()->json('data.token');

        // Admin cannot access user-only routes
        $this->withToken($adminToken)->getJson('/api/kuis')->assertStatus(403);
        $this->withToken($adminToken)->postJson('/api/feedback', ['isi_feedback' => 'Tes'])->assertStatus(403);
    }
}
