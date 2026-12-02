<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Artikel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Artikel::with('admin:id_admin,username')
            ->orderByDesc('tanggalPublish')
            ->orderByDesc('id_artikel');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        return $this->ok($query->get(), 'Daftar artikel admin berhasil diambil.');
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

        /** @var Admin $admin */
        $admin = $this->actor($request);

        $artikel = Artikel::create([
            'id_admin' => $admin->id_admin,
            'judul' => $validated['judul'],
            'konten' => $validated['konten'],
            'tanggalPublish' => now(),
            'sumber' => $validated['sumber'] ?? null,
        ]);

        return $this->created($artikel->load('admin:id_admin,username'), 'Artikel berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $artikel = Artikel::find($id);

        if (! $artikel) {
            return $this->fail('Artikel tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'judul' => 'sometimes|required|string|max:255',
            'konten' => 'sometimes|required|string',
            'sumber' => 'nullable|string|max:255',
        ]);

        $artikel->update($validated);

        return $this->ok($artikel->fresh('admin:id_admin,username'), 'Artikel berhasil diperbarui.');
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
