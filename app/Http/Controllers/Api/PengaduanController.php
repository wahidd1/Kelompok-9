<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    use ApiResponse;

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:150',
            'kategori' => 'required|string|max:50',
            'isi' => 'required|string|min:10|max:10000',
            'anonim' => 'nullable|boolean',
        ]);

        $actor = $this->optionalActor($request);
        $anonim = (bool) ($validated['anonim'] ?? false);

        $nama = $anonim ? null : ($validated['nama'] ?? ($actor instanceof Pengguna ? $actor->username : null));
        $email = $anonim ? null : ($validated['email'] ?? ($actor instanceof Pengguna ? $actor->email : null));

        $pengaduan = Pengaduan::create([
            'nama' => $nama,
            'email' => $email,
            'kategori' => $validated['kategori'],
            'isi' => $validated['isi'],
            'status' => 'baru',
            'tanggal' => now(),
        ]);

        return $this->created($pengaduan, 'Laporan pengaduan berhasil dikirim.');
    }

    public function myReports(Request $request): JsonResponse
    {
        /** @var Pengguna $pengguna */
        $pengguna = $this->actor($request);

        $pengaduan = Pengaduan::where('email', $pengguna->email)
            ->orderByDesc('tanggal')
            ->orderByDesc('id_pengaduan')
            ->get();

        return $this->ok($pengaduan, 'Riwayat laporan pengaduan Anda berhasil diambil.');
    }
}
