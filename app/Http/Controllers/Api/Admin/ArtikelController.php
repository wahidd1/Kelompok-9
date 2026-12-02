<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
<<<<<<< HEAD
use App\Models\Admin;
=======
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
use App\Models\Artikel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    use ApiResponse;

<<<<<<< HEAD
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
=======
    public function index(): JsonResponse
    {
        $artikel = Artikel::with('admin:id_admin,username')
            ->orderByDesc('tanggalPublish')
            ->get();

        return $this->ok($artikel, 'Daftar artikel admin berhasil diambil.');
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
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

<<<<<<< HEAD
        /** @var Admin $admin */
        $admin = $this->actor($request);

        $artikel = Artikel::create([
            'id_admin' => $admin->id_admin,
=======
        $artikel = Artikel::create([
            'id_admin' => $this->actorId($request),
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
            'judul' => $validated['judul'],
            'konten' => $validated['konten'],
            'tanggalPublish' => now(),
            'sumber' => $validated['sumber'] ?? null,
        ]);

<<<<<<< HEAD
        return $this->created($artikel->load('admin:id_admin,username'), 'Artikel berhasil ditambahkan.');
=======
        return $this->created($artikel, 'Artikel berhasil ditambahkan.');
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $artikel = Artikel::find($id);

        if (! $artikel) {
            return $this->fail('Artikel tidak ditemukan.', 404);
        }

        $validated = $request->validate([
<<<<<<< HEAD
            'judul' => 'sometimes|required|string|max:255',
            'konten' => 'sometimes|required|string',
            'sumber' => 'nullable|string|max:255',
        ]);

        $artikel->update($validated);

        return $this->ok($artikel->fresh('admin:id_admin,username'), 'Artikel berhasil diperbarui.');
=======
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
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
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
