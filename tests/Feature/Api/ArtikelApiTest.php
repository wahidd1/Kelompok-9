<?php

namespace Tests\Feature\Api;

use App\Models\Admin;
use App\Models\Artikel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ArtikelApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_artikel_and_public_can_read(): void
    {
        $admin = Admin::create([
            'username' => 'editor',
            'email' => 'editor@example.com',
            'password' => Hash::make('password123'),
        ]);

        $token = $this->postJson('/api/login', [
            'email' => 'editor@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ])->json('data.token');

        $created = $this->withToken($token)->postJson('/api/admin/artikel', [
            'judul' => 'Memahami Kesetaraan Gender',
            'konten' => 'Artikel edukasi tentang hak dan kesempatan yang setara.',
            'sumber' => 'KemenPPPA',
        ])->assertCreated()
            ->assertJsonPath('data.judul', 'Memahami Kesetaraan Gender')
            ->assertJsonPath('data.id_admin', $admin->id_admin);

        $artikelId = $created->json('data.id_artikel');

        $this->getJson('/api/artikel?q=Kesetaraan')
            ->assertOk()
            ->assertJsonPath('data.0.id_artikel', $artikelId);

        $this->getJson("/api/artikel/{$artikelId}")
            ->assertOk()
            ->assertJsonPath('data.sumber', 'KemenPPPA');

        $this->withToken($token)->putJson("/api/admin/artikel/{$artikelId}", [
            'judul' => 'Memahami Kesetaraan Gender (Revisi)',
            'konten' => 'Konten revisi tentang hak dan kesempatan yang setara.',
            'sumber' => 'KemenPPPA',
        ])->assertOk()
            ->assertJsonPath('data.judul', 'Memahami Kesetaraan Gender (Revisi)');

        $this->withToken($token)->deleteJson("/api/admin/artikel/{$artikelId}")
            ->assertOk();

        $this->assertNull(Artikel::find($artikelId));
        $this->getJson("/api/artikel/{$artikelId}")->assertStatus(404);
    }
}
