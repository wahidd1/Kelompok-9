<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\HasilKuis;
use App\Models\Pengguna;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class LaporanController extends Controller
{
    use ApiResponse;

    private function ringkasan(): array
    {
        return [
            'total_pengguna' => Pengguna::count(),
            'total_pengerjaan' => HasilKuis::count(),
            'rata_skor' => round(HasilKuis::avg('skor') ?? 0),
            'total_feedback' => Feedback::count(),
        ];
    }

    public function index(): JsonResponse
    {
        return $this->ok([
            'ringkasan' => $this->ringkasan(),
            'pengguna' => Pengguna::latest('id_pengguna')->take(10)->get(),
            'hasilKuis' => HasilKuis::with(['pengguna', 'kuis'])->latest('tanggal')->take(10)->get(),
            'feedback' => Feedback::with('pengguna')->latest('tanggal')->take(10)->get(),
        ], 'Data laporan berhasil diambil.');
    }

    public function export(): Response
    {
        $pdf = Pdf::loadView('admin.laporan.pdf', [
            'ringkasan' => $this->ringkasan(),
            'pengguna' => Pengguna::orderBy('id_pengguna')->get(),
            'hasilKuis' => HasilKuis::with(['pengguna', 'kuis'])->orderByDesc('tanggal')->get(),
            'feedback' => Feedback::with('pengguna')->orderByDesc('tanggal')->get(),
        ]);

        return $pdf->download('laporan.pdf');
    }
}
