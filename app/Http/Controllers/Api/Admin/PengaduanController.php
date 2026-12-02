<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Pengaduan::query()
            ->orderByDesc('tanggal')
            ->orderByDesc('id_pengaduan');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($kategori = $request->query('kategori')) {
            $query->where('kategori', $kategori);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        return $this->ok($query->get(), 'Daftar pengaduan berhasil diambil.');
    }

    public function show(int $id): JsonResponse
    {
        $pengaduan = Pengaduan::find($id);

        if (! $pengaduan) {
            return $this->fail('Pengaduan tidak ditemukan.', 404);
        }

        return $this->ok($pengaduan, 'Detail pengaduan berhasil diambil.');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $pengaduan = Pengaduan::find($id);

        if (! $pengaduan) {
            return $this->fail('Pengaduan tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,selesai,ditolak',
        ]);

        $pengaduan->update([
            'status' => $validated['status'],
        ]);

        return $this->ok($pengaduan->fresh(), 'Status pengaduan berhasil diperbarui.');
    }

    public function destroy(int $id): JsonResponse
    {
        $pengaduan = Pengaduan::find($id);

        if (! $pengaduan) {
            return $this->fail('Pengaduan tidak ditemukan.', 404);
        }

        $pengaduan->delete();

        return $this->ok(null, 'Pengaduan berhasil dihapus.');
    }
}
