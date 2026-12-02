<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\HasilKuis;
<<<<<<< HEAD
use App\Models\Pengguna;
=======
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HasilKuisController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
<<<<<<< HEAD
        /** @var Pengguna $pengguna */
        $pengguna = $this->actor($request);

        $hasil = HasilKuis::with('kuis:id_kuis,judul,deskripsi')
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->orderByDesc('tanggal')
=======
        $hasil = HasilKuis::with('kuis')
            ->where('id_pengguna', $this->actorId($request))
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
            ->orderByDesc('id_hasil')
            ->get();

        return $this->ok($hasil, 'Riwayat hasil kuis berhasil diambil.');
    }

    public function show(Request $request, int $id): JsonResponse
    {
<<<<<<< HEAD
        /** @var Pengguna $pengguna */
        $pengguna = $this->actor($request);

        $hasil = HasilKuis::with([
            'kuis:id_kuis,judul,deskripsi',
            'jawaban.pertanyaan.pilihan',
            'jawaban.pilihan',
        ])->find($id);
=======
        $hasil = HasilKuis::with(['kuis', 'jawaban.pertanyaan.pilihan', 'jawaban.pilihan'])
            ->where('id_pengguna', $this->actorId($request))
            ->find($id);
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

        if (! $hasil) {
            return $this->fail('Hasil kuis tidak ditemukan.', 404);
        }

<<<<<<< HEAD
        if ((int) $hasil->id_pengguna !== (int) $pengguna->id_pengguna) {
            return $this->fail('Forbidden. Anda tidak berhak mengakses hasil kuis ini.', 403);
        }

        $pembahasan = $hasil->jawaban->map(function ($jawaban) {
            $pilihanBenar = $jawaban->pertanyaan?->pilihan?->firstWhere('is_benar', true);

            return [
                'id_pertanyaan' => $jawaban->id_pertanyaan,
                'pertanyaan' => $jawaban->pertanyaan?->pertanyaan,
                'id_pilihan_pengguna' => $jawaban->id_pilihan,
                'jawaban_pengguna' => $jawaban->pilihan?->opsi,
                'id_pilihan_benar' => $pilihanBenar?->id_pilihan,
                'jawaban_benar' => $pilihanBenar?->opsi,
                'is_benar' => (bool) $jawaban->pilihan?->is_benar,
                'waktu_jawab' => $jawaban->waktu_jawab,
            ];
        });

        return $this->ok([
            'id_hasil' => $hasil->id_hasil,
            'id_kuis' => $hasil->id_kuis,
            'kuis' => $hasil->kuis,
            'skor' => $hasil->skor,
            'skor_benar' => $hasil->skor_benar,
            'skor_salah' => $hasil->skor_salah,
            'tanggal' => $hasil->tanggal,
            'pembahasan' => $pembahasan,
        ], 'Detail hasil kuis berhasil diambil.');
=======
        return $this->ok($hasil, 'Detail hasil kuis berhasil diambil.');
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    }
}
