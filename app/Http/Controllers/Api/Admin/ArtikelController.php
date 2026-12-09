<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $artikel = Artikel::with('admin:id_admin,username')
            ->orderByDesc('tanggalPublish')
            ->get();

        return $this->ok($artikel, 'Daftar artikel admin berhasil diambil.');
    }

    public function show(int $id): JsonResponse
    {
        $artikel = Artikel::with('admin:id_admin,username')->find($id);

        if (! $artikel) {
            return $this->fail('Artikel tidak ditemukan.', 404);
        }

        return $this->ok($artikel, 'Detail artikel berhasil diambil.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'sumber' => 'nullable|string|max:255',
        ]);

        $artikel = Artikel::create([
            'id_admin' => $this->actorId($request),
            'judul' => $validated['judul'],
            'konten' => $validated['konten'],
            'tanggalPublish' => now(),
            'sumber' => $validated['sumber'] ?? null,
        ]);

        return $this->created($artikel, 'Artikel berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $artikel = Artikel::find($id);

        if (! $artikel) {
            return $this->fail('Artikel tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'sumber' => 'nullable|string|max:255',
        ]);

        $artikel->update([
            'judul' => $validated['judul'],
            'konten' => $validated['konten'],
            'sumber' => $validated['sumber'] ?? null,
        ]);

        return $this->ok($artikel->fresh(), 'Artikel berhasil diperbarui.');
    }

    public function destroy(int $id): JsonResponse
    {
        $artikel = Artikel::find($id);

        if (! $artikel) {
            return $this->fail('Artikel tidak ditemukan.', 404);
        }

        $artikel->delete();

        return $this->ok(null, 'Artikel berhasil dihapus.');
    }
}
