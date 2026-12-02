<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
<<<<<<< HEAD
use App\Models\Admin;
use App\Models\Kuis;
use App\Models\Pertanyaan;
use App\Models\PilihanJawaban;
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

    public function index(): JsonResponse
    {
<<<<<<< HEAD
        $kuis = Kuis::with('admin:id_admin,username')
            ->withCount(['pertanyaan', 'hasilKuis'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id_kuis')
            ->get();
=======
        $kuis = Kuis::withCount('pertanyaan')->orderByDesc('tanggal')->get();
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

        return $this->ok($kuis, 'Daftar kuis admin berhasil diambil.');
    }

    public function show(int $id): JsonResponse
    {
<<<<<<< HEAD
        $kuis = Kuis::with([
            'admin:id_admin,username',
            'pertanyaan' => fn ($q) => $q->orderBy('id_pertanyaan'),
            'pertanyaan.pilihan' => fn ($q) => $q->orderBy('id_pilihan'),
        ])->withCount(['pertanyaan', 'hasilKuis'])->find($id);
=======
        $kuis = Kuis::with('pertanyaan.pilihan')->withCount('pertanyaan')->find($id);
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

        if (! $kuis) {
            return $this->fail('Kuis tidak ditemukan.', 404);
        }

<<<<<<< HEAD
        return $this->ok($kuis, 'Detail kuis admin berhasil diambil.');
=======
        return $this->ok($kuis, 'Detail kuis berhasil diambil.');
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
<<<<<<< HEAD
            'tanggal' => 'nullable|date',
            'soal' => 'required|array|min:1',
        ]);

        $normalizedSoal = $this->normalizeAndValidateSoal($validated['soal']);
        if ($normalizedSoal['errors'] !== []) {
            return $this->fail('Data soal tidak valid.', 422, $normalizedSoal['errors']);
        }

        /** @var Admin $admin */
        $admin = $this->actor($request);

        $kuis = DB::transaction(function () use ($admin, $validated, $normalizedSoal) {
            $kuis = Kuis::create([
                'id_admin' => $admin->id_admin,
                'judul' => $validated['judul'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'tanggal' => $validated['tanggal'] ?? now(),
            ]);

            foreach ($normalizedSoal['items'] as $soal) {
                $pertanyaan = Pertanyaan::create([
                    'id_kuis' => $kuis->id_kuis,
                    'pertanyaan' => $soal['pertanyaan'],
                    'tipe' => 'pilihan_ganda',
                ]);

                foreach ($soal['pilihan'] as $pilihan) {
                    PilihanJawaban::create([
                        'id_pertanyaan' => $pertanyaan->id_pertanyaan,
                        'opsi' => $pilihan['opsi'],
                        'is_benar' => $pilihan['is_benar'],
                    ]);
                }
            }

            return $kuis;
        });

        return $this->created(
            $kuis->load(['pertanyaan.pilihan', 'admin:id_admin,username']),
            'Kuis berhasil dibuat.'
        );
=======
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
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    }

    public function update(Request $request, int $id): JsonResponse
    {
<<<<<<< HEAD
        $kuis = Kuis::with('pertanyaan.pilihan')->find($id);
=======
        $kuis = Kuis::find($id);
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

        if (! $kuis) {
            return $this->fail('Kuis tidak ditemukan.', 404);
        }

        $validated = $request->validate([
<<<<<<< HEAD
            'judul' => 'sometimes|required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'nullable|date',
            'soal' => 'sometimes|required|array|min:1',
        ]);

        $normalizedSoal = null;
        if (array_key_exists('soal', $validated)) {
            $normalizedSoal = $this->normalizeAndValidateSoal($validated['soal']);
            if ($normalizedSoal['errors'] !== []) {
                return $this->fail('Data soal tidak valid.', 422, $normalizedSoal['errors']);
            }
        }

        DB::transaction(function () use ($kuis, $validated, $normalizedSoal) {
            $kuis->update(array_intersect_key($validated, array_flip(['judul', 'deskripsi', 'tanggal'])));

            if ($normalizedSoal === null) {
                return;
            }

            $existingQuestions = $kuis->pertanyaan->keyBy('id_pertanyaan');
            $retainedQuestionIds = [];

            foreach ($normalizedSoal['items'] as $soal) {
                $questionId = $soal['id'];
                if ($questionId && $existingQuestions->has($questionId)) {
                    $pertanyaan = $existingQuestions->get($questionId);
                    $pertanyaan->update(['pertanyaan' => $soal['pertanyaan']]);
                    $retainedQuestionIds[] = $questionId;

                    $existingOptions = $pertanyaan->pilihan->sortBy('id_pilihan')->values();
                    foreach ($soal['pilihan'] as $idx => $optData) {
                        if ($existingOptions->has($idx)) {
                            $existingOptions[$idx]->update([
                                'opsi' => $optData['opsi'],
                                'is_benar' => $optData['is_benar'],
                            ]);
                        } else {
                            PilihanJawaban::create([
                                'id_pertanyaan' => $pertanyaan->id_pertanyaan,
                                'opsi' => $optData['opsi'],
                                'is_benar' => $optData['is_benar'],
                            ]);
                        }
                    }

                    if ($existingOptions->count() > count($soal['pilihan'])) {
                        $extraIds = $existingOptions->slice(count($soal['pilihan']))->pluck('id_pilihan');
                        PilihanJawaban::whereIn('id_pilihan', $extraIds)->delete();
                    }
                } else {
                    $pertanyaan = Pertanyaan::create([
                        'id_kuis' => $kuis->id_kuis,
                        'pertanyaan' => $soal['pertanyaan'],
                        'tipe' => 'pilihan_ganda',
                    ]);
                    $retainedQuestionIds[] = $pertanyaan->id_pertanyaan;

                    foreach ($soal['pilihan'] as $optData) {
                        PilihanJawaban::create([
                            'id_pertanyaan' => $pertanyaan->id_pertanyaan,
                            'opsi' => $optData['opsi'],
                            'is_benar' => $optData['is_benar'],
                        ]);
                    }
                }
            }

            $toDelete = $existingQuestions->keys()->diff($retainedQuestionIds);
            if ($toDelete->isNotEmpty()) {
                Pertanyaan::whereIn('id_pertanyaan', $toDelete)->delete();
            }
        });

        return $this->ok(
            $kuis->fresh(['pertanyaan.pilihan', 'admin:id_admin,username']),
            'Kuis berhasil diperbarui.'
        );
=======
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
        ]);

        $kuis->update($validated);

        return $this->ok($kuis->fresh(), 'Kuis berhasil diperbarui.');
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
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
<<<<<<< HEAD

    /**
     * Supports both:
     * 1) { id?, pertanyaan, opsi: ["...", "..."], benar: 0 }
     * 2) { id?, pertanyaan, pilihan: [{ opsi: "...", is_benar: true }, ...] }
     *
     * @return array{items: array<int, array{id: ?int, pertanyaan: string, pilihan: array<int, array{opsi: string, is_benar: bool}>}>, errors: array<string, array<int, string>>}
     */
    private function normalizeAndValidateSoal(array $rawSoal): array
    {
        $items = [];
        $errors = [];

        foreach (array_values($rawSoal) as $index => $row) {
            if (! is_array($row)) {
                $errors["soal.$index"][] = 'Format soal tidak valid.';

                continue;
            }

            $teks = trim((string) ($row['pertanyaan'] ?? ''));
            if ($teks === '') {
                $errors["soal.$index.pertanyaan"][] = 'Pertanyaan wajib diisi.';
            }

            $pilihan = [];
            if (isset($row['pilihan']) && is_array($row['pilihan'])) {
                foreach ($row['pilihan'] as $opt) {
                    if (! is_array($opt)) {
                        continue;
                    }
                    $opsiText = trim((string) ($opt['opsi'] ?? ''));
                    if ($opsiText !== '') {
                        $pilihan[] = [
                            'opsi' => $opsiText,
                            'is_benar' => (bool) ($opt['is_benar'] ?? false),
                        ];
                    }
                }
            } elseif (isset($row['opsi']) && is_array($row['opsi'])) {
                $benarIdx = isset($row['benar']) && is_numeric($row['benar']) ? (int) $row['benar'] : -1;
                foreach (array_values($row['opsi']) as $optIdx => $opsiRaw) {
                    $opsiText = trim((string) $opsiRaw);
                    if ($opsiText !== '') {
                        $pilihan[] = [
                            'opsi' => $opsiText,
                            'is_benar' => $optIdx === $benarIdx,
                        ];
                    }
                }
            }

            if (count($pilihan) < 2) {
                $errors["soal.$index.pilihan"][] = 'Setiap soal minimal harus memiliki 2 pilihan jawaban.';
            }

            $correctCount = collect($pilihan)->where('is_benar', true)->count();
            if ($correctCount !== 1) {
                $errors["soal.$index.benar"][] = 'Setiap soal harus memiliki tepat 1 jawaban benar.';
            }

            $items[] = [
                'id' => isset($row['id']) && is_numeric($row['id']) ? (int) $row['id'] : null,
                'pertanyaan' => $teks,
                'pilihan' => $pilihan,
            ];
        }

        return ['items' => $items, 'errors' => $errors];
    }
=======
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
}
