<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
<<<<<<< HEAD
use App\Models\Admin;
=======
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
use App\Models\Feedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    use ApiResponse;

<<<<<<< HEAD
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
=======
    public function index(): JsonResponse
    {
        $feedback = Feedback::with('pengguna')
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return $this->ok($feedback, 'Daftar feedback berhasil diambil.');
    }

    public function approve(Request $request, int $id): JsonResponse
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    {
        $feedback = Feedback::find($id);

        if (! $feedback) {
            return $this->fail('Feedback tidak ditemukan.', 404);
        }

<<<<<<< HEAD
        /** @var Admin $admin */
        $admin = $this->actor($request);

        $feedback->update([
            'id_admin' => $admin->id_admin,
        ]);

        return $this->ok(
            $feedback->fresh(['pengguna:id_pengguna,username,email', 'admin:id_admin,username']),
            'Feedback berhasil ditandai sudah ditinjau.'
        );
=======
        $feedback->update(['id_admin' => $this->actorId($request)]);

        return $this->ok($feedback->fresh('pengguna'), 'Feedback disetujui.');
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    }

    public function destroy(int $id): JsonResponse
    {
        $feedback = Feedback::find($id);

        if (! $feedback) {
            return $this->fail('Feedback tidak ditemukan.', 404);
        }

        $feedback->delete();

<<<<<<< HEAD
        return $this->ok(null, 'Feedback berhasil dihapus.');
=======
        return $this->ok(null, 'Feedback dihapus.');
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    }
}
