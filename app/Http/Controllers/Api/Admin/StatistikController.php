<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Statistik;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Statistik::query()->orderBy('indikator')->orderByDesc('tahun');

        if ($indikator = $request->query('indikator')) {
            $query->where('indikator', $indikator);
        }

        if ($tahun = $request->query('tahun')) {
            $query->where('tahun', (int) $tahun);
        }

        return $this->ok($query->get(), 'Daftar statistik admin berhasil diambil.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'indikator' => 'required|string|max:80',
            'tahun' => 'required|integer|min:1900|max:2100',
            'nilai' => 'required|numeric',
            'sumber' => 'nullable|string|max:255',
        ]);

        $exists = Statistik::where('indikator', $validated['indikator'])
            ->where('tahun', $validated['tahun'])
            ->exists();

        if ($exists) {
            return $this->fail('Data statistik untuk indikator dan tahun tersebut sudah ada.', 422, [
                'tahun' => ['Kombinasi indikator dan tahun sudah terdaftar.'],
            ]);
        }

        $statistik = Statistik::create($validated);

        return $this->created($statistik, 'Data statistik berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $statistik = Statistik::find($id);

        if (! $statistik) {
            return $this->fail('Data statistik tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'indikator' => 'sometimes|required|string|max:80',
            'tahun' => 'sometimes|required|integer|min:1900|max:2100',
            'nilai' => 'sometimes|required|numeric',
            'sumber' => 'nullable|string|max:255',
        ]);

        $indikator = $validated['indikator'] ?? $statistik->indikator;
        $tahun = $validated['tahun'] ?? $statistik->tahun;

        $duplicate = Statistik::where('indikator', $indikator)
            ->where('tahun', $tahun)
            ->where('id_statistik', '!=', $id)
            ->exists();

        if ($duplicate) {
            return $this->fail('Data statistik untuk indikator dan tahun tersebut sudah ada.', 422, [
                'tahun' => ['Kombinasi indikator dan tahun sudah terdaftar.'],
            ]);
        }

        $statistik->update($validated);

        return $this->ok($statistik->fresh(), 'Data statistik berhasil diperbarui.');
    }

    public function destroy(int $id): JsonResponse
    {
        $statistik = Statistik::find($id);

        if (! $statistik) {
            return $this->fail('Data statistik tidak ditemukan.', 404);
        }

        $statistik->delete();

        return $this->ok(null, 'Data statistik berhasil dihapus.');
    }
}
