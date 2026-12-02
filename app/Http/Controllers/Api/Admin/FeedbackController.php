<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $feedback = Feedback::with('pengguna')
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return $this->ok($feedback, 'Daftar feedback berhasil diambil.');
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        $feedback = Feedback::find($id);

        if (! $feedback) {
            return $this->fail('Feedback tidak ditemukan.', 404);
        }

        $feedback->update(['id_admin' => $this->actorId($request)]);

        return $this->ok($feedback->fresh('pengguna'), 'Feedback disetujui.');
    }

    public function destroy(int $id): JsonResponse
    {
        $feedback = Feedback::find($id);

        if (! $feedback) {
            return $this->fail('Feedback tidak ditemukan.', 404);
        }

        $feedback->delete();

        return $this->ok(null, 'Feedback dihapus.');
    }
}
