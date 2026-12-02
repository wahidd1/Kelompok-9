<?php

namespace App\Http\Controllers\Api;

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
        $query = Statistik::query()
            ->orderBy('indikator')
            ->orderByDesc('tahun');

        if ($indikator = $request->query('indikator')) {
            $query->where('indikator', $indikator);
        }

        if ($tahun = $request->query('tahun')) {
            $query->where('tahun', (int) $tahun);
        }

        $items = $query->get();

        return $this->ok([
            'indikator_tersedia' => Statistik::distinct()->orderBy('indikator')->pluck('indikator'),
            'items' => $items,
        ], 'Data statistik berhasil diambil.');
    }

    public function show(int $id): JsonResponse
    {
        $statistik = Statistik::find($id);

        if (! $statistik) {
            return $this->fail('Data statistik tidak ditemukan.', 404);
        }

        return $this->ok($statistik, 'Detail statistik berhasil diambil.');
    }
}
