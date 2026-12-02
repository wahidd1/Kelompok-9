<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Feedback;
<<<<<<< HEAD
use App\Models\Pengguna;
=======
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
<<<<<<< HEAD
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
=======
        $feedback = Feedback::where('id_pengguna', $this->actorId($request))
            ->orderByDesc('tanggal')
            ->orderByDesc('id_feedback')
            ->get();
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff

        return $this->ok($feedback, 'Daftar feedback Anda berhasil diambil.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
<<<<<<< HEAD
            'isi_feedback' => 'required|string|min:3|max:5000',
        ]);

        /** @var Pengguna $pengguna */
        $pengguna = $this->actor($request);

        $feedback = Feedback::create([
            'id_pengguna' => $pengguna->id_pengguna,
=======
            'isi_feedback' => 'required|string|max:1000',
        ]);

        $feedback = Feedback::create([
            'id_pengguna' => $this->actorId($request),
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
            'isi_feedback' => $validated['isi_feedback'],
            'tanggal' => now(),
        ]);

<<<<<<< HEAD
        return $this->created($feedback, 'Feedback berhasil dikirim. Terima kasih atas masukan Anda.');
=======
        return $this->created($feedback, 'Feedback terkirim.');
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    }
}
