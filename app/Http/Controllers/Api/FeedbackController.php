<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $feedback = Feedback::where('id_pengguna', $this->actorId($request))
            ->orderByDesc('tanggal')
            ->orderByDesc('id_feedback')
            ->get();

        return $this->ok($feedback, 'Daftar feedback Anda berhasil diambil.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'isi_feedback' => 'required|string|max:1000',
        ]);

        $feedback = Feedback::create([
            'id_pengguna' => $this->actorId($request),
            'isi_feedback' => $validated['isi_feedback'],
            'tanggal' => now(),
        ]);

        return $this->created($feedback, 'Feedback terkirim.');
    }
}
