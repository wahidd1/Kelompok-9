<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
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

        if ($request->boolean('all')) {
            return $this->ok($query->get(), 'Daftar artikel berhasil diambil.');
        }

        $perPage = min(max((int) $request->query('per_page', 12), 1), 100);

        return $this->ok($query->paginate($perPage), 'Daftar artikel berhasil diambil.');
    }

    public function show(int $id): JsonResponse
    {
        $artikel = Artikel::with('admin:id_admin,username')->find($id);

        if (! $artikel) {
            return $this->fail('Artikel tidak ditemukan.', 404);
        }

        return $this->ok($artikel, 'Detail artikel berhasil diambil.');
    }
}
