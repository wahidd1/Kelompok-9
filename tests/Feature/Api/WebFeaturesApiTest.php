<?php

namespace Tests\Feature\Api;

use App\Models\Admin;
use App\Models\Artikel;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebFeaturesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_artikel_kuis_hasil_feedback_and_laporan_pdf(): void
    {
        $admin = Admin::create([
            'username' => 'admin_web',
            'email' => 'admin@example.com',
            'password' => Hash::make('Admin1234'),
        ]);

        $user = Pengguna::create([
            'username' => 'sari',
            'email' => 'sari@example.com',
            'password' => Hash::make('Sari1234'),
            'gender' => 'perempuan',
            'umur' => 20,
            'tanggal_daftar' => now(),
        ]);

        $adminToken = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'Admin1234',
            'role' => 'admin',
        ])->json('data.token');

        $userToken = $this->postJson('/api/login', [
            'email' => 'sari@example.com',
            'password' => 'Sari1234',
            'role' => 'user',
        ])->json('data.token');

        // 1. Artikel (Admin CRUD & Publik Read)
        $artikelRes = $this->withToken($adminToken)->postJson('/api/admin/artikel', [
            'judul' => 'Kesetaraan Gender di Kampus',
            'konten' => 'Materi edukasi lengkap tentang kesetaraan gender.',
            'sumber' => 'Kemendikbud',
        ])->assertCreated();

        $artikelId = $artikelRes->json('data.id_artikel');

        $this->getJson('/api/beranda')
            ->assertOk()
            ->assertJsonPath('data.ringkasan.total_artikel', 1);

        $this->getJson("/api/artikel/{$artikelId}")
            ->assertOk()
            ->assertJsonPath('data.judul', 'Kesetaraan Gender di Kampus');

        $this->withToken($adminToken)->putJson("/api/admin/artikel/{$artikelId}", [
            'judul' => 'Kesetaraan Gender di Kampus (Edit)',
            'konten' => 'Konten diperbarui.',
            'sumber' => 'Kemendikbud',
        ])->assertOk()
            ->assertJsonPath('data.judul', 'Kesetaraan Gender di Kampus (Edit)');

        // 2. Kuis (Admin Create/Update & User Submit + Hasil)
        $kuisRes = $this->withToken($adminToken)->postJson('/api/admin/kuis', [
            'judul' => 'Kuis Pemahaman Dasar',
            'deskripsi' => 'Uji pengetahuan',
            'tanggal' => '2026-12-02',
            'soal' => [
                [
                    'pertanyaan' => 'Apa makna kesetaraan gender?',
                    'opsi' => ['Hak setara', 'Dominasi', 'Diskriminasi', 'Stereotip'],
                    'benar' => 0,
                ],
                [
                    'pertanyaan' => 'Contoh keadilan gender adalah?',
                    'opsi' => ['Upah berbeda', 'Peluang kerja setara', 'Batasan pendidikan', 'Bias peran'],
                    'benar' => 1,
                ],
            ],
        ])->assertCreated();

        $kuisId = $kuisRes->json('data.id_kuis');
        $q1 = $kuisRes->json('data.pertanyaan.0.id_pertanyaan');
        $q2 = $kuisRes->json('data.pertanyaan.1.id_pertanyaan');
        $q1Benar = $kuisRes->json('data.pertanyaan.0.pilihan.0.id_pilihan');
        $q2Salah = $kuisRes->json('data.pertanyaan.1.pilihan.0.id_pilihan');

        $userKuis = $this->withToken($userToken)->getJson("/api/kuis/{$kuisId}")->assertOk();
        $this->assertArrayNotHasKey('is_benar', $userKuis->json('data.pertanyaan.0.pilihan.0'));

        $submitRes = $this->withToken($userToken)->postJson("/api/kuis/{$kuisId}", [
            'jawaban' => [
                $q1 => $q1Benar,
                $q2 => $q2Salah,
            ],
        ])->assertCreated()
            ->assertJsonPath('data.skor', 50)
            ->assertJsonPath('data.skor_benar', 1)
            ->assertJsonPath('data.skor_salah', 1);

        $hasilId = $submitRes->json('data.id_hasil');

        $this->withToken($userToken)->getJson('/api/hasil')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($userToken)->getJson("/api/hasil/{$hasilId}")
            ->assertOk()
            ->assertJsonPath('data.id_pengguna', $user->id_pengguna);

        // 3. Feedback (User store + Admin approve)
        $fbRes = $this->withToken($userToken)->postJson('/api/feedback', [
            'isi_feedback' => 'Kuis dan artikelnya sangat bermanfaat!',
        ])->assertCreated();

        $fbId = $fbRes->json('data.id_feedback');

        $this->withToken($adminToken)->getJson('/api/admin/feedback')
            ->assertOk()
            ->assertJsonPath('data.data.0.id_feedback', $fbId);

        $this->withToken($adminToken)->putJson("/api/admin/feedback/{$fbId}/approve")
            ->assertOk()
            ->assertJsonPath('data.id_admin', $admin->id_admin);

        // 4. Laporan & Export PDF (Admin)
        $this->withToken($adminToken)->getJson('/api/admin/laporan')
            ->assertOk()
            ->assertJsonPath('data.ringkasan.total_pengguna', 1)
            ->assertJsonPath('data.ringkasan.total_pengerjaan', 1)
            ->assertJsonPath('data.ringkasan.rata_skor', 50)
            ->assertJsonPath('data.ringkasan.total_feedback', 1);

        $pdfRes = $this->withToken($adminToken)->get('/api/admin/laporan/export');
        $pdfRes->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));

        // Delete checks
        $this->withToken($adminToken)->deleteJson("/api/admin/feedback/{$fbId}")->assertOk();
        $this->withToken($adminToken)->deleteJson("/api/admin/kuis/{$kuisId}")->assertOk();
        $this->withToken($adminToken)->deleteJson("/api/admin/artikel/{$artikelId}")->assertOk();
        $this->assertSame(0, Artikel::count());
    }
}
