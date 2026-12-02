<?php

namespace Tests\Feature\Api;

use App\Models\Admin;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KuisApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_kuis_and_user_can_submit_and_view_results(): void
    {
        Admin::create([
            'username' => 'admin_kuis',
            'email' => 'adminkuis@example.com',
            'password' => Hash::make('password123'),
        ]);

        Pengguna::create([
            'username' => 'sari',
            'email' => 'sari@example.com',
            'password' => Hash::make('password123'),
            'gender' => 'perempuan',
            'umur' => 20,
            'tanggal_daftar' => now(),
        ]);

        $adminToken = $this->postJson('/api/login', [
            'email' => 'adminkuis@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ])->json('data.token');

        $userToken = $this->postJson('/api/login', [
            'email' => 'sari@example.com',
            'password' => 'password123',
            'role' => 'user',
        ])->json('data.token');

        // Create kuis using UI format { pertanyaan, opsi: [...], benar: index }
        $createRes = $this->withToken($adminToken)->postJson('/api/admin/kuis', [
            'judul' => 'Kuis Dasar Gender',
            'deskripsi' => 'Uji pemahaman dasar.',
            'soal' => [
                [
                    'pertanyaan' => 'Apa arti kesetaraan gender?',
                    'opsi' => ['Kesamaan hak dan peluang', 'Diskriminasi', 'Stereotip', 'Dominasi'],
                    'benar' => 0,
                ],
                [
                    'pertanyaan' => 'Mana yang merupakan bentuk stereotip gender?',
                    'opsi' => ['Akses pendidikan sama', 'Perempuan tidak boleh memimpin', 'Upah setara', 'Cuti bersama'],
                    'benar' => 1,
                ],
            ],
        ])->assertCreated();

        $kuisId = $createRes->json('data.id_kuis');
        $questions = $createRes->json('data.pertanyaan');
        $q1Id = $questions[0]['id_pertanyaan'];
        $q2Id = $questions[1]['id_pertanyaan'];
        $q1CorrectOptionId = $questions[0]['pilihan'][0]['id_pilihan'];
        $q2WrongOptionId = $questions[1]['pilihan'][0]['id_pilihan'];

        // Public show must NOT expose is_benar
        $publicShow = $this->getJson("/api/kuis/{$kuisId}")
            ->assertOk()
            ->assertJsonPath('data.pertanyaan_count', 2);

        $this->assertArrayNotHasKey('is_benar', $publicShow->json('data.pertanyaan.0.pilihan.0'));

        // User submits 1 correct, 1 wrong -> score 50
        $submitRes = $this->withToken($userToken)->postJson("/api/kuis/{$kuisId}/submit", [
            'jawaban' => [
                $q1Id => $q1CorrectOptionId,
                $q2Id => $q2WrongOptionId,
            ],
        ])->assertCreated()
            ->assertJsonPath('data.hasil.skor', 50)
            ->assertJsonPath('data.hasil.skor_benar', 1)
            ->assertJsonPath('data.hasil.skor_salah', 1)
            ->assertJsonCount(2, 'data.pembahasan');

        $hasilId = $submitRes->json('data.hasil.id_hasil');

        $this->withToken($userToken)->getJson('/api/hasil-kuis')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($userToken)->getJson("/api/hasil-kuis/{$hasilId}")
            ->assertOk()
            ->assertJsonPath('data.skor', 50)
            ->assertJsonCount(2, 'data.pembahasan');

        // Admin updates quiz preserving question id so jawaban_pengguna remains intact
        $this->withToken($adminToken)->putJson("/api/admin/kuis/{$kuisId}", [
            'judul' => 'Kuis Dasar Gender v2',
            'soal' => [
                [
                    'id' => $q1Id,
                    'pertanyaan' => 'Apa arti kesetaraan gender (revisi)?',
                    'opsi' => ['Kesamaan hak dan peluang', 'Diskriminasi', 'Stereotip', 'Dominasi'],
                    'benar' => 0,
                ],
                [
                    'id' => $q2Id,
                    'pertanyaan' => 'Mana yang merupakan bentuk stereotip gender?',
                    'opsi' => ['Akses pendidikan sama', 'Perempuan tidak boleh memimpin', 'Upah setara', 'Cuti bersama'],
                    'benar' => 1,
                ],
            ],
        ])->assertOk()
            ->assertJsonPath('data.judul', 'Kuis Dasar Gender v2');

        // History still intact after update
        $this->withToken($userToken)->getJson("/api/hasil-kuis/{$hasilId}")
            ->assertOk()
            ->assertJsonPath('data.pembahasan.0.pertanyaan', 'Apa arti kesetaraan gender (revisi)?');
    }
}
