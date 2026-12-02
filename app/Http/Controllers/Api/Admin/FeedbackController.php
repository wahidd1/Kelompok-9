<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Feedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Feedback::with([
            'pengguna:id_pengguna,username,email,gender,umur',
            'admin:id_admin,username',
        ])->orderByDesc('tanggal')->orderByDesc('id_feedback');

        $status = $request->query('status');
        if ($status === 'sudah_ditinjau') {
            $query->whereNotNull('id_admin');
        } elseif ($status === 'belum_ditinjau') {
            $query->whereNull('id_admin');
        }

        return $this->ok($query->get(), 'Daftar feedback admin berhasil diambil.');
    }

    public function show(int $id): JsonResponse
    {
        $feedback = Feedback::with([
            'pengguna:id_pengguna,username,email,gender,umur',
            'admin:id_admin,username',
        ])->find($id);

        if (! $feedback) {
            return $this->fail('Feedback tidak ditemukan.', 404);
        }

        return $this->ok($feedback, 'Detail feedback berhasil diambil.');
    }

    public function tinjau(Request $request, int $id): JsonResponse
    {
        $feedback = Feedback::find($id);

        if (! $feedback) {
            return $this->fail('Feedback tidak ditemukan.', 404);
        }

        /** @var Admin $admin */
        $admin = $this->actor($request);

        $feedback->update([
            'id_admin' => $admin->id_admin,
        ]);

        return $this->ok(
            $feedback->fresh(['pengguna:id_pengguna,username,email', 'admin:id_admin,username']),
            'Feedback berhasil ditandai sudah ditinjau.'
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $feedback = Feedback::find($id);

        if (! $feedback) {
            return $this->fail('Feedback tidak ditemukan.', 404);
        }

        $feedback->delete();

        return $this->ok(null, 'Feedback berhasil dihapus.');
    }
}
