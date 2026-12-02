<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\HasilKuis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HasilKuisController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $hasil = HasilKuis::with('kuis')
            ->where('id_pengguna', $this->actorId($request))
            ->orderByDesc('id_hasil')
            ->get();

        return $this->ok($hasil, 'Riwayat hasil kuis berhasil diambil.');
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $hasil = HasilKuis::with(['kuis', 'jawaban.pertanyaan.pilihan', 'jawaban.pilihan'])
            ->where('id_pengguna', $this->actorId($request))
            ->find($id);

        if (! $hasil) {
            return $this->fail('Hasil kuis tidak ditemukan.', 404);
        }

        return $this->ok($hasil, 'Detail hasil kuis berhasil diambil.');
    }
}
