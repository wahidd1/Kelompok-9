<?php

namespace Tests\Feature\Api;

use App\Models\Admin;
use App\Models\Pengguna;
use App\Models\PersonalAccessToken;
use App\Services\ApiTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ValidationAndEdgeCasesTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_json_validation_errors_without_accept_header(): void
    {
        $response = $this->post('/api/register', []);

        $response->assertStatus(422)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_expired_token_is_rejected(): void
    {
        $pengguna = Pengguna::create([
            'username' => 'rina',
            'email' => 'rina@example.com',
            'password' => Hash::make('password123'),
            'gender' => 'perempuan',
            'umur' => 24,
            'tanggal_daftar' => now(),
        ]);

        $issued = app(ApiTokenService::class)->issueToken($pengguna, 'expired', now()->subMinute());
        $this->assertInstanceOf(PersonalAccessToken::class, $issued['accessToken']);

        $this->withToken($issued['plainTextToken'])
            ->getJson('/api/me')
            ->assertStatus(401);
    }

    public function test_duplicate_statistik_and_incomplete_quiz_submission_return_422(): void
    {
        Admin::create([
            'username' => 'admin_edge',
            'email' => 'adminedge@example.com',
            'password' => Hash::make('password123'),
        ]);

        Pengguna::create([
            'username' => 'user_edge',
            'email' => 'useredge@example.com',
            'password' => Hash::make('password123'),
            'gender' => 'laki-laki',
            'umur' => 22,
            'tanggal_daftar' => now(),
        ]);

        $adminToken = $this->postJson('/api/login', [
            'email' => 'adminedge@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ])->json('data.token');

        $userToken = $this->postJson('/api/login', [
            'email' => 'useredge@example.com',
            'password' => 'password123',
        ])->json('data.token');

        $this->withToken($adminToken)->postJson('/api/admin/statistik', [
            'indikator' => 'partisipasi_kerja_perempuan',
            'tahun' => 2024,
            'nilai' => 54.1,
        ])->assertCreated();

        $this->withToken($adminToken)->postJson('/api/admin/statistik', [
            'indikator' => 'partisipasi_kerja_perempuan',
            'tahun' => 2024,
            'nilai' => 55.0,
        ])->assertStatus(422);

        $kuis = $this->withToken($adminToken)->postJson('/api/admin/kuis', [
            'judul' => 'Kuis 2 Soal',
            'soal' => [
                ['pertanyaan' => 'Soal 1', 'opsi' => ['A', 'B'], 'benar' => 0],
                ['pertanyaan' => 'Soal 2', 'opsi' => ['A', 'B'], 'benar' => 1],
            ],
        ])->assertCreated();

        $kuisId = $kuis->json('data.id_kuis');
        $q1Id = $kuis->json('data.pertanyaan.0.id_pertanyaan');
        $q1OptId = $kuis->json('data.pertanyaan.0.pilihan.0.id_pilihan');

        // Only 1 of 2 questions answered -> 422
        $this->withToken($userToken)->postJson("/api/kuis/{$kuisId}/submit", [
            'jawaban' => [
                $q1Id => $q1OptId,
            ],
        ])->assertStatus(422);
    }
}
