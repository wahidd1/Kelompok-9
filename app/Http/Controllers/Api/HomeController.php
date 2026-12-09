<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Kuis;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $artikelTerbaru = Artikel::orderByDesc('tanggalPublish')
            ->limit(4)
            ->get()
            ->map(fn (Artikel $a) => [
                'id_artikel' => $a->id_artikel,
                'judul' => $a->judul,
                'ringkasan' => Str::limit(strip_tags($a->konten), 120),
                'tanggalPublish' => $a->tanggalPublish,
                'sumber' => $a->sumber,
            ]);

        $kuisTerbaru = Kuis::withCount('pertanyaan')
            ->orderByDesc('tanggal')
            ->limit(4)
            ->get();

        return $this->ok([
            'ringkasan' => [
                'total_artikel' => Artikel::count(),
                'total_kuis' => Kuis::count(),
            ],
            'artikel_terbaru' => $artikelTerbaru,
            'kuis_terbaru' => $kuisTerbaru,
        ], 'Data beranda berhasil diambil.');
    }
}
