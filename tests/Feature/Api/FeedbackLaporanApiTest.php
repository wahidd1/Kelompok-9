<?php

namespace Tests\Feature\Api;

use App\Models\Admin;
use App\Models\Artikel;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FeedbackLaporanApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_feedback_beranda_and_admin_laporan(): void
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
            ->assertJsonPath('data.0.id_feedback', $fbId)
            ->assertJsonPath('data.0.id_admin', null);

        $this->withToken($adminToken)->patchJson("/api/admin/feedback/{$fbId}/approve")
            ->assertOk()
            ->assertJsonPath('data.id_admin', $admin->id_admin);

        // Beranda public summary
        $this->getJson('/api/beranda')
            ->assertOk()
            ->assertJsonPath('data.ringkasan.total_artikel', 1);

        // Admin Laporan summary & sub-reports
        $this->withToken($adminToken)->getJson('/api/admin/laporan')
            ->assertOk()
            ->assertJsonPath('data.ringkasan.total_pengguna', 1)
            ->assertJsonPath('data.ringkasan.total_feedback', 1)
            ->assertJsonPath('data.feedback.0.id_admin', $admin->id_admin)
            ->assertJsonCount(1, 'data.pengguna')
            ->assertJsonPath('data.ringkasan.total_pengerjaan', 0);
    }
}
