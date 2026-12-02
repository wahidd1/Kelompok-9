<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Artikel;
use App\Models\Feedback;
use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use App\Models\Statistik;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $totalPengguna = Pengguna::count();
        $genderBreakdown = Pengguna::selectRaw('gender, COUNT(*) as total')
            ->groupBy('gender')
            ->pluck('total', 'gender');

        $umurBreakdown = [
            'di_bawah_18' => Pengguna::where('umur', '<', 18)->count(),
            '18_24' => Pengguna::whereBetween('umur', [18, 24])->count(),
            '25_34' => Pengguna::whereBetween('umur', [25, 34])->count(),
            '35_ke_atas' => Pengguna::where('umur', '>=', 35)->count(),
        ];

        $laporanKuis = Kuis::withCount(['pertanyaan', 'hasilKuis'])
            ->withAvg('hasilKuis', 'skor')
            ->withMax('hasilKuis', 'skor')
            ->withMin('hasilKuis', 'skor')
            ->orderByDesc('tanggal')
            ->get()
            ->map(function (Kuis $k) {
                return [
                    'id_kuis' => $k->id_kuis,
                    'judul' => $k->judul,
                    'jumlah_soal' => $k->pertanyaan_count,
                    'jumlah_pengerjaan' => $k->hasil_kuis_count,
                    'rata_rata_skor' => $k->hasil_kuis_avg_skor !== null ? round((float) $k->hasil_kuis_avg_skor, 2) : null,
                    'skor_tertinggi' => $k->hasil_kuis_max_skor !== null ? (int) $k->hasil_kuis_max_skor : null,
                    'skor_terendah' => $k->hasil_kuis_min_skor !== null ? (int) $k->hasil_kuis_min_skor : null,
                ];
            });

        $pengaduanPerStatus = Pengaduan::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $pengaduanPerKategori = Pengaduan::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $totalFeedback = Feedback::count();
        $feedbackDitinjau = Feedback::whereNotNull('id_admin')->count();

        $statistikTerbaru = Statistik::orderByDesc('tahun')
            ->get()
            ->groupBy('indikator')
            ->map(fn ($rows) => $rows->first())
            ->values();

        return $this->ok([
            'ringkasan' => [
                'total_pengguna' => $totalPengguna,
                'total_admin' => Admin::count(),
                'total_artikel' => Artikel::count(),
                'total_kuis' => Kuis::count(),
                'total_pengerjaan_kuis' => HasilKuis::count(),
                'rata_rata_skor_kuis' => ($avg = HasilKuis::avg('skor')) !== null ? round((float) $avg, 2) : null,
                'total_feedback' => $totalFeedback,
                'feedback_belum_ditinjau' => $totalFeedback - $feedbackDitinjau,
                'total_pengaduan' => Pengaduan::count(),
                'pengaduan_baru' => (int) ($pengaduanPerStatus['baru'] ?? 0),
                'total_data_statistik' => Statistik::count(),
            ],
            'demografi_pengguna' => [
                'per_gender' => $genderBreakdown,
                'per_kelompok_umur' => $umurBreakdown,
            ],
            'laporan_kuis' => $laporanKuis,
            'laporan_pengaduan' => [
                'per_status' => $pengaduanPerStatus,
                'per_kategori' => $pengaduanPerKategori,
            ],
            'laporan_feedback' => [
                'total' => $totalFeedback,
                'sudah_ditinjau' => $feedbackDitinjau,
                'belum_ditinjau' => $totalFeedback - $feedbackDitinjau,
            ],
            'statistik_terbaru' => $statistikTerbaru,
        ], 'Laporan keseluruhan berhasil diambil.');
    }

    public function kuis(Request $request): JsonResponse
    {
        $query = HasilKuis::with([
            'pengguna:id_pengguna,username,email,gender,umur',
            'kuis:id_kuis,judul',
        ])->orderByDesc('tanggal')->orderByDesc('id_hasil');

        if ($idKuis = $request->query('id_kuis')) {
            $query->where('id_kuis', (int) $idKuis);
        }

        if ($dari = $request->query('dari')) {
            $query->whereDate('tanggal', '>=', $dari);
        }

        if ($sampai = $request->query('sampai')) {
            $query->whereDate('tanggal', '<=', $sampai);
        }

        $items = $query->get();

        return $this->ok([
            'ringkasan' => [
                'total_pengerjaan' => $items->count(),
                'rata_rata_skor' => $items->isNotEmpty() ? round((float) $items->avg('skor'), 2) : null,
                'skor_tertinggi' => $items->isNotEmpty() ? (int) $items->max('skor') : null,
                'skor_terendah' => $items->isNotEmpty() ? (int) $items->min('skor') : null,
            ],
            'items' => $items,
        ], 'Laporan hasil kuis berhasil diambil.');
    }

    public function pengaduan(Request $request): JsonResponse
    {
        $query = Pengaduan::query()->orderByDesc('tanggal')->orderByDesc('id_pengaduan');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($kategori = $request->query('kategori')) {
            $query->where('kategori', $kategori);
        }

        if ($dari = $request->query('dari')) {
            $query->whereDate('tanggal', '>=', $dari);
        }

        if ($sampai = $request->query('sampai')) {
            $query->whereDate('tanggal', '<=', $sampai);
        }

        $items = $query->get();

        return $this->ok([
            'ringkasan' => [
                'total' => $items->count(),
                'per_status' => $items->groupBy('status')->map->count(),
                'per_kategori' => $items->groupBy('kategori')->map->count(),
            ],
            'items' => $items,
        ], 'Laporan pengaduan berhasil diambil.');
    }

    public function pengguna(): JsonResponse
    {
        $pengguna = Pengguna::withCount(['hasilKuis', 'feedback'])
            ->orderByDesc('tanggal_daftar')
            ->orderByDesc('id_pengguna')
            ->get();

        return $this->ok([
            'total' => $pengguna->count(),
            'per_gender' => $pengguna->groupBy('gender')->map->count(),
            'items' => $pengguna,
        ], 'Laporan pengguna berhasil diambil.');
    }
}
