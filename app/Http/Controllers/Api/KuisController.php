<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\HasilKuis;
<<<<<<< HEAD
use App\Models\JawabanPengguna;
use App\Models\Kuis;
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
=======
use App\Models\Kuis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

class KuisController extends Controller
{
    use ApiResponse;

<<<<<<< HEAD
    public function index(Request $request): JsonResponse
    {
        $query = Kuis::with('admin:id_admin,username')
            ->withCount('pertanyaan')
            ->orderByDesc('tanggal')
            ->orderByDesc('id_kuis');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        return $this->ok($query->get(), 'Daftar kuis berhasil diambil.');
=======
    public function index(): JsonResponse
    {
        $kuis = Kuis::withCount('pertanyaan')->orderByDesc('tanggal')->get();

        return $this->ok($kuis, 'Daftar kuis berhasil diambil.');
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    }

    public function show(int $id): JsonResponse
    {
        $kuis = Kuis::with([
<<<<<<< HEAD
            'admin:id_admin,username',
            'pertanyaan' => fn ($q) => $q->orderBy('id_pertanyaan'),
            'pertanyaan.pilihan' => fn ($q) => $q->select('id_pilihan', 'id_pertanyaan', 'opsi')->orderBy('id_pilihan'),
        ])->withCount('pertanyaan')->find($id);
=======
            'pertanyaan',
            'pertanyaan.pilihan' => fn ($q) => $q->select('id_pilihan', 'id_pertanyaan', 'opsi'),
        ])->find($id);
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

        if (! $kuis) {
            return $this->fail('Kuis tidak ditemukan.', 404);
        }

        return $this->ok($kuis, 'Detail kuis berhasil diambil.');
    }

    public function submit(Request $request, int $id): JsonResponse
    {
<<<<<<< HEAD
        $kuis = Kuis::with([
            'pertanyaan' => fn ($q) => $q->orderBy('id_pertanyaan'),
            'pertanyaan.pilihan' => fn ($q) => $q->orderBy('id_pilihan'),
        ])->find($id);

        if (! $kuis) {
            return $this->fail('Kuis tidak ditemukan.', 404);
        }

        if ($kuis->pertanyaan->isEmpty()) {
            return $this->fail('Kuis belum memiliki pertanyaan.', 422);
        }

        $validated = $request->validate([
            'jawaban' => 'required|array|min:1',
        ]);

        $answerMap = $this->normalizeAnswerMap($validated['jawaban']);
        if ($answerMap === null) {
            return $this->fail('Format jawaban tidak valid.', 422, [
                'jawaban' => ['Gunakan format {id_pertanyaan: id_pilihan} atau array [{id_pertanyaan, id_pilihan}].'],
            ]);
        }

        $missing = [];
        $invalidChoice = [];
        $benarCount = 0;
        $pembahasan = [];
        $rowsToInsert = [];

        foreach ($kuis->pertanyaan as $pertanyaan) {
            $pid = $pertanyaan->id_pertanyaan;
            if (! array_key_exists($pid, $answerMap)) {
                $missing[] = $pid;

                continue;
            }

            $selectedOptionId = (int) $answerMap[$pid];
            $selectedOption = $pertanyaan->pilihan->firstWhere('id_pilihan', $selectedOptionId);

            if (! $selectedOption) {
                $invalidChoice[] = $pid;

                continue;
            }

            $correctOption = $pertanyaan->pilihan->firstWhere('is_benar', true);
            $isBenar = (bool) $selectedOption->is_benar;

            if ($isBenar) {
                $benarCount++;
            }

            $rowsToInsert[] = [
                'id_pertanyaan' => $pid,
                'id_pilihan' => $selectedOption->id_pilihan,
            ];

            $pembahasan[] = [
                'id_pertanyaan' => $pid,
                'pertanyaan' => $pertanyaan->pertanyaan,
                'id_pilihan_pengguna' => $selectedOption->id_pilihan,
                'jawaban_pengguna' => $selectedOption->opsi,
                'id_pilihan_benar' => $correctOption?->id_pilihan,
                'jawaban_benar' => $correctOption?->opsi,
                'is_benar' => $isBenar,
            ];
        }

        if ($missing !== []) {
            return $this->fail('Semua pertanyaan wajib dijawab.', 422, [
                'missing_pertanyaan_ids' => $missing,
            ]);
        }

        if ($invalidChoice !== []) {
            return $this->fail('Pilihan jawaban tidak cocok dengan pertanyaan pada kuis ini.', 422, [
                'invalid_pertanyaan_ids' => $invalidChoice,
            ]);
        }

        $totalSoal = $kuis->pertanyaan->count();
        $salahCount = $totalSoal - $benarCount;
        $skor = (int) round(($benarCount / $totalSoal) * 100);

        /** @var Pengguna $pengguna */
        $pengguna = $this->actor($request);
        $now = now();

        $hasil = DB::transaction(function () use ($pengguna, $kuis, $skor, $benarCount, $salahCount, $now, $rowsToInsert) {
            $hasil = HasilKuis::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'id_kuis' => $kuis->id_kuis,
                'skor' => $skor,
                'skor_benar' => $benarCount,
                'skor_salah' => $salahCount,
                'tanggal' => $now,
            ]);

            foreach ($rowsToInsert as $row) {
                JawabanPengguna::create([
                    'id_hasil' => $hasil->id_hasil,
                    'id_pengguna' => $pengguna->id_pengguna,
                    'id_pertanyaan' => $row['id_pertanyaan'],
                    'id_pilihan' => $row['id_pilihan'],
                    'waktu_jawab' => $now,
                ]);
            }

            return $hasil;
        });

        return $this->created([
            'hasil' => [
                'id_hasil' => $hasil->id_hasil,
                'id_kuis' => $kuis->id_kuis,
                'judul_kuis' => $kuis->judul,
                'skor' => $hasil->skor,
                'skor_benar' => $hasil->skor_benar,
                'skor_salah' => $hasil->skor_salah,
                'total_soal' => $totalSoal,
                'tanggal' => $hasil->tanggal,
            ],
            'pembahasan' => $pembahasan,
        ], 'Jawaban kuis berhasil disimpan.');
    }

    /**
     * Normalize either [{id_pertanyaan, id_pilihan}] or [id_pertanyaan => id_pilihan] into an integer map.
     *
     * @return array<int, int>|null
     */
    private function normalizeAnswerMap(array $jawaban): ?array
    {
        $map = [];

        if (array_is_list($jawaban)) {
            foreach ($jawaban as $item) {
                if (! is_array($item) || ! isset($item['id_pertanyaan'], $item['id_pilihan'])) {
                    return null;
                }
                if (! is_numeric($item['id_pertanyaan']) || ! is_numeric($item['id_pilihan'])) {
                    return null;
                }
                $map[(int) $item['id_pertanyaan']] = (int) $item['id_pilihan'];
            }

            return $map;
        }

        foreach ($jawaban as $pertanyaanId => $pilihanId) {
            if (! is_numeric($pertanyaanId) || ! is_numeric($pilihanId)) {
                return null;
            }
            $map[(int) $pertanyaanId] = (int) $pilihanId;
        }

        return $map;
=======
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
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    }
}
