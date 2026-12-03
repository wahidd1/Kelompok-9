<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_third_failure_blocks_correct_password_for_ten_full_minutes(): void
    {
        $this->freezeTime();
        $account = Pengguna::create([
            'username' => 'test', 'email' => 'test@example.com', 'password' => Hash::make('valid123'),
            'gender' => 'perempuan', 'umur' => 22, 'tanggal_daftar' => now(),
        ]);
        $login = ['email' => $account->email, 'role' => 'user', 'password' => 'wrong'];
        $this->post('/login', $login)->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->post('/login', $login)->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->travel(2)->minutes();
        $this->post('/login', $login)->assertSessionHasErrors(['email' => 'Login diblokir. Coba lagi dalam 10 menit.']);
        $login['password'] = 'valid123';
        $this->travel(599)->seconds();
        $this->post('/login', $login)->assertSessionHasErrors('email')->assertSessionMissing('login_id');
        $this->travel(1)->seconds();
        $this->post('/login', $login)->assertSessionHas('login_id', $account->id_pengguna);
    }

    public function test_security_headers_cover_login_and_missing_pages(): void
    {
        foreach (['/login' => 200, '/missing-web-page' => 404] as $path => $status) {
            $response = $this->get($path)->assertStatus($status)->assertHeader('X-Frame-Options', 'DENY');
            $this->assertStringContainsString("frame-ancestors 'none'", $response->headers->get('Content-Security-Policy'));
        }
    }
}
