<?php

namespace Tests\Feature\Api;

use App\Models\Admin;
use App\Models\Artikel;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FeedbackPengaduanLaporanApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_feedback_pengaduan_statistik_beranda_and_admin_laporan(): void
    {
        $admin = Admin::create([
            'username' => 'admin_lap',
            'email' => 'adminlap@example.com',
            'password' => Hash::make('password123'),
        ]);

        Pengguna::create([
            'username' => 'andi',
            'email' => 'andi@example.com',
            'password' => Hash::make('password123'),
            'gender' => 'laki-laki',
            'umur' => 23,
            'tanggal_daftar' => now(),
        ]);

        Artikel::create([
            'id_admin' => $admin->id_admin,
            'judul' => 'Artikel Pembuka',
            'konten' => 'Konten edukasi kesetaraan gender.',
            'tanggalPublish' => now(),
            'sumber' => 'BPS',
        ]);

        $adminToken = $this->postJson('/api/login', [
            'email' => 'adminlap@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ])->json('data.token');

        $userToken = $this->postJson('/api/login', [
            'email' => 'andi@example.com',
            'password' => 'password123',
            'role' => 'user',
        ])->json('data.token');

        // Feedback flow
        $fb = $this->withToken($userToken)->postJson('/api/feedback', [
            'isi_feedback' => 'Materinya sangat informatif dan mudah dipahami.',
        ])->assertCreated();

        $fbId = $fb->json('data.id_feedback');

        $this->withToken($userToken)->getJson('/api/feedback')
            ->assertOk()
            ->assertJsonPath('data.0.sudah_ditinjau', false);

        $this->withToken($adminToken)->postJson("/api/admin/feedback/{$fbId}/tinjau")
            ->assertOk()
            ->assertJsonPath('data.id_admin', $admin->id_admin);

        // Pengaduan / Laporan flow (authenticated user auto-fills nama/email, plus anonymous)
        $report1 = $this->withToken($userToken)->postJson('/api/pengaduan', [
            'kategori' => 'diskriminasi',
            'isi' => 'Terjadi diskriminasi kesempatan kerja berdasarkan gender.',
        ])->assertCreated()
            ->assertJsonPath('data.status', 'baru')
            ->assertJsonPath('data.email', 'andi@example.com');

        $this->postJson('/api/laporan', [
            'kategori' => 'pelecehan',
            'isi' => 'Laporan anonim terkait pelecehan verbal di lingkungan kampus.',
            'anonim' => true,
        ])->assertCreated()
            ->assertJsonPath('data.nama', null);

        $report1Id = $report1->json('data.id_pengaduan');

        $this->withToken($userToken)->getJson('/api/pengaduan/saya')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($adminToken)->patchJson("/api/admin/pengaduan/{$report1Id}", [
            'status' => 'diproses',
        ])->assertOk()
            ->assertJsonPath('data.status', 'diproses');

        // Statistik flow
        $stat = $this->withToken($adminToken)->postJson('/api/admin/statistik', [
            'indikator' => 'perempuan_di_parlemen',
            'tahun' => 2025,
            'nilai' => 21.9,
            'sumber' => 'World Bank SG.GEN.PARL.ZS',
        ])->assertCreated();

        $statId = $stat->json('data.id_statistik');

        $this->withToken($adminToken)->putJson("/api/admin/statistik/{$statId}", [
            'nilai' => 22.1,
        ])->assertOk()
            ->assertJsonPath('data.nilai', 22.1);

        $this->getJson('/api/statistik?indikator=perempuan_di_parlemen')
            ->assertOk()
            ->assertJsonPath('data.items.0.nilai', 22.1);

        // Beranda public summary
        $this->getJson('/api/beranda')
            ->assertOk()
            ->assertJsonPath('data.ringkasan.total_artikel', 1)
            ->assertJsonPath('data.ringkasan.total_indikator_statistik', 1);

        // Admin Laporan summary & sub-reports
        $this->withToken($adminToken)->getJson('/api/admin/laporan')
            ->assertOk()
            ->assertJsonPath('data.ringkasan.total_pengguna', 1)
            ->assertJsonPath('data.ringkasan.total_feedback', 1)
            ->assertJsonPath('data.ringkasan.feedback_belum_ditinjau', 0)
            ->assertJsonPath('data.ringkasan.total_pengaduan', 2)
            ->assertJsonPath('data.laporan_pengaduan.per_status.diproses', 1)
            ->assertJsonPath('data.laporan_pengaduan.per_status.baru', 1);

        $this->withToken($adminToken)->getJson('/api/admin/laporan/pengaduan?status=diproses')
            ->assertOk()
            ->assertJsonCount(1, 'data.items');

        $this->withToken($adminToken)->getJson('/api/admin/laporan/pengguna')
            ->assertOk()
            ->assertJsonPath('data.total', 1);

        $this->withToken($adminToken)->getJson('/api/admin/laporan/kuis')
            ->assertOk()
            ->assertJsonPath('data.ringkasan.total_pengerjaan', 0);
    }
}
