<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Kuis;
use App\Models\Statistik;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class BerandaController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $artikelTerbaru = Artikel::with('admin:id_admin,username')
            ->orderByDesc('tanggalPublish')
            ->limit(4)
            ->get()
            ->map(function (Artikel $item) {
                return [
                    'id_artikel' => $item->id_artikel,
                    'judul' => $item->judul,
                    'ringkasan' => Str::limit(strip_tags($item->konten), 140),
                    'tanggalPublish' => $item->tanggalPublish,
                    'sumber' => $item->sumber,
                    'penulis' => $item->admin?->username,
                ];
            });

        $kuisTerbaru = Kuis::withCount('pertanyaan')
            ->orderByDesc('tanggal')
            ->orderByDesc('id_kuis')
            ->limit(4)
            ->get();

        $statistikRingkasan = Statistik::orderByDesc('tahun')
            ->get()
            ->groupBy('indikator')
            ->map(fn ($items) => $items->first())
            ->values();

        return $this->ok([
            'ringkasan' => [
                'total_artikel' => Artikel::count(),
                'total_kuis' => Kuis::count(),
                'total_indikator_statistik' => Statistik::distinct('indikator')->count('indikator'),
            ],
            'artikel_terbaru' => $artikelTerbaru,
            'kuis_terbaru' => $kuisTerbaru,
            'statistik_ringkasan' => $statistikRingkasan,
        ], 'Data beranda berhasil diambil.');
    }
}
