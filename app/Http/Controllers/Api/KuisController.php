<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\HasilKuis;
use App\Models\Kuis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KuisController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $kuis = Kuis::withCount('pertanyaan')->orderByDesc('tanggal')->get();

        return $this->ok($kuis, 'Daftar kuis berhasil diambil.');
    }

    public function show(int $id): JsonResponse
    {
        $kuis = Kuis::with([
            'pertanyaan',
            'pertanyaan.pilihan' => fn ($q) => $q->select('id_pilihan', 'id_pertanyaan', 'opsi'),
        ])->find($id);

        if (! $kuis) {
            return $this->fail('Kuis tidak ditemukan.', 404);
        }

        return $this->ok($kuis, 'Detail kuis berhasil diambil.');
    }

    public function submit(Request $request, int $id): JsonResponse
    {
        $kuis = Kuis::with('pertanyaan.pilihan')->find($id);

        if (! $kuis || $kuis->pertanyaan->isEmpty()) {
            return $this->fail('Kuis tidak ditemukan atau belum memiliki soal.', 404);
        }

        $aturan = [];
        foreach ($kuis->pertanyaan as $soal) {
            $aturan['jawaban.'.$soal->id_pertanyaan] = 'required|integer';
        }
        $request->validate($aturan, ['required' => 'Semua soal harus dijawab.']);

        $jawaban = $request->input('jawaban', []);
        foreach ($kuis->pertanyaan as $soal) {
            $dipilih = (int) ($jawaban[$soal->id_pertanyaan] ?? 0);
            if (! $soal->pilihan->firstWhere('id_pilihan', $dipilih)) {
                return $this->fail('Pilihan jawaban tidak valid untuk soal #'.$soal->id_pertanyaan.'.', 422);
            }
        }

        $hasil = HasilKuis::simpanDariJawaban(
            $this->actorId($request),
            $kuis,
            $jawaban
        );

        $hasil->load(['kuis', 'jawaban.pertanyaan.pilihan', 'jawaban.pilihan']);

        return $this->created($hasil, 'Jawaban kuis berhasil disimpan.');
    }
}
