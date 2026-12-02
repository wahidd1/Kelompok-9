<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Kuis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KuisController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $kuis = Kuis::withCount('pertanyaan')->orderByDesc('tanggal')->get();

        return $this->ok($kuis, 'Daftar kuis admin berhasil diambil.');
    }

    public function show(int $id): JsonResponse
    {
        $kuis = Kuis::with('pertanyaan.pilihan')->withCount('pertanyaan')->find($id);

        if (! $kuis) {
            return $this->fail('Kuis tidak ditemukan.', 404);
        }

        return $this->ok($kuis, 'Detail kuis berhasil diambil.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
            'soal' => 'required|array|min:1',
            'soal.*.pertanyaan' => 'required|string',
            'soal.*.opsi' => 'required|array|size:4',
            'soal.*.opsi.*' => 'required|string|max:255',
            'soal.*.benar' => 'required|integer|between:0,3',
        ], [
            'soal.required' => 'Minimal harus ada 1 soal.',
            'soal.*.pertanyaan.required' => 'Pertanyaan setiap soal wajib diisi.',
            'soal.*.opsi.size' => 'Setiap soal harus punya 4 pilihan jawaban.',
            'soal.*.opsi.*.required' => 'Semua pilihan jawaban (A-D) wajib diisi.',
            'soal.*.benar.required' => 'Tentukan jawaban yang benar untuk setiap soal.',
        ]);

        $kuis = Kuis::buatLengkap($validated, $this->actorId($request));

        return $this->created($kuis->load('pertanyaan.pilihan'), 'Kuis berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $kuis = Kuis::find($id);

        if (! $kuis) {
            return $this->fail('Kuis tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
        ]);

        $kuis->update($validated);

        return $this->ok($kuis->fresh(), 'Kuis berhasil diperbarui.');
    }

    public function destroy(int $id): JsonResponse
    {
        $kuis = Kuis::find($id);

        if (! $kuis) {
            return $this->fail('Kuis tidak ditemukan.', 404);
        }

        $kuis->delete();

        return $this->ok(null, 'Kuis berhasil dihapus.');
    }
}
