<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        /** @var Pengguna $pengguna */
        $pengguna = $this->actor($request);

        $feedback = Feedback::with('admin:id_admin,username')
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->orderByDesc('tanggal')
            ->orderByDesc('id_feedback')
            ->get()
            ->map(function (Feedback $item) {
                return [
                    'id_feedback' => $item->id_feedback,
                    'isi_feedback' => $item->isi_feedback,
                    'tanggal' => $item->tanggal,
                    'sudah_ditinjau' => $item->id_admin !== null,
                    'ditinjau_oleh' => $item->admin?->username,
                ];
            });

        return $this->ok($feedback, 'Daftar feedback Anda berhasil diambil.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'isi_feedback' => 'required|string|min:3|max:5000',
        ]);

        /** @var Pengguna $pengguna */
        $pengguna = $this->actor($request);

        $feedback = Feedback::create([
            'id_pengguna' => $pengguna->id_pengguna,
            'isi_feedback' => $validated['isi_feedback'],
            'tanggal' => now(),
        ]);

        return $this->created($feedback, 'Feedback berhasil dikirim. Terima kasih atas masukan Anda.');
    }
}
