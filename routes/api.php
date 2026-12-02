<?php

use App\Http\Controllers\Api\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Api\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Api\Admin\KuisController as AdminKuisController;
use App\Http\Controllers\Api\Admin\LaporanController as AdminLaporanController;
<<<<<<< HEAD
use App\Http\Controllers\Api\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Api\Admin\StatistikController as AdminStatistikController;
use App\Http\Controllers\Api\ArtikelController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BerandaController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\HasilKuisController;
use App\Http\Controllers\Api\KuisController;
use App\Http\Controllers\Api\PengaduanController;
use App\Http\Controllers\Api\StatistikController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/beranda', [BerandaController::class, 'index']);

=======
use App\Http\Controllers\Api\ArtikelController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\HasilKuisController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\KuisController;
use Illuminate\Support\Facades\Route;

// Publik (Beranda, Auth, Artikel)
Route::get('/beranda', [HomeController::class, 'index']);
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/artikel', [ArtikelController::class, 'index']);
Route::get('/artikel/{id}', [ArtikelController::class, 'show'])->whereNumber('id');

<<<<<<< HEAD
Route::get('/kuis', [KuisController::class, 'index']);
Route::get('/kuis/{id}', [KuisController::class, 'show'])->whereNumber('id');

Route::get('/statistik', [StatistikController::class, 'index']);
Route::get('/statistik/{id}', [StatistikController::class, 'show'])->whereNumber('id');

Route::middleware('api.optional')->group(function () {
    Route::post('/pengaduan', [PengaduanController::class, 'store']);
    Route::post('/laporan', [PengaduanController::class, 'store']);
});

// Akun terautentikasi (User & Admin)
Route::middleware('api.auth')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/me', [AuthController::class, 'updateMe']);
    Route::patch('/me', [AuthController::class, 'updateMe']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);

    // Khusus User
    Route::middleware('api.role:user')->group(function () {
        Route::post('/kuis/{id}/submit', [KuisController::class, 'submit'])->whereNumber('id');
        Route::get('/hasil-kuis', [HasilKuisController::class, 'index']);
        Route::get('/hasil-kuis/{id}', [HasilKuisController::class, 'show'])->whereNumber('id');

        Route::get('/feedback', [FeedbackController::class, 'index']);
        Route::post('/feedback', [FeedbackController::class, 'store']);

        Route::get('/pengaduan/saya', [PengaduanController::class, 'myReports']);
    });

    // Khusus Admin
    Route::middleware('api.role:admin')->prefix('admin')->group(function () {
=======
// Terautentikasi (User & Admin)
Route::middleware('api.auth')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);

    // Khusus User (mengikuti peran:user pada routes/web.php)
    Route::middleware('api.peran:user')->group(function () {
        Route::get('/kuis', [KuisController::class, 'index']);
        Route::get('/kuis/{id}', [KuisController::class, 'show'])->whereNumber('id');
        Route::post('/kuis/{id}', [KuisController::class, 'submit'])->whereNumber('id');
        Route::post('/kuis/{id}/submit', [KuisController::class, 'submit'])->whereNumber('id');

        Route::get('/hasil', [HasilKuisController::class, 'index']);
        Route::get('/hasil/{id}', [HasilKuisController::class, 'show'])->whereNumber('id');

        Route::get('/feedback', [FeedbackController::class, 'index']);
        Route::post('/feedback', [FeedbackController::class, 'store']);
    });

    // Khusus Admin (mengikuti peran:admin pada routes/web.php)
    Route::middleware('api.peran:admin')->prefix('admin')->group(function () {
        // Artikel
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
        Route::get('/artikel', [AdminArtikelController::class, 'index']);
        Route::post('/artikel', [AdminArtikelController::class, 'store']);
        Route::get('/artikel/{id}', [AdminArtikelController::class, 'show'])->whereNumber('id');
        Route::put('/artikel/{id}', [AdminArtikelController::class, 'update'])->whereNumber('id');
        Route::patch('/artikel/{id}', [AdminArtikelController::class, 'update'])->whereNumber('id');
        Route::delete('/artikel/{id}', [AdminArtikelController::class, 'destroy'])->whereNumber('id');

<<<<<<< HEAD
=======
        // Kuis
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
        Route::get('/kuis', [AdminKuisController::class, 'index']);
        Route::post('/kuis', [AdminKuisController::class, 'store']);
        Route::get('/kuis/{id}', [AdminKuisController::class, 'show'])->whereNumber('id');
        Route::put('/kuis/{id}', [AdminKuisController::class, 'update'])->whereNumber('id');
        Route::patch('/kuis/{id}', [AdminKuisController::class, 'update'])->whereNumber('id');
        Route::delete('/kuis/{id}', [AdminKuisController::class, 'destroy'])->whereNumber('id');

<<<<<<< HEAD
        Route::get('/feedback', [AdminFeedbackController::class, 'index']);
        Route::get('/feedback/{id}', [AdminFeedbackController::class, 'show'])->whereNumber('id');
        Route::post('/feedback/{id}/tinjau', [AdminFeedbackController::class, 'tinjau'])->whereNumber('id');
        Route::patch('/feedback/{id}/tinjau', [AdminFeedbackController::class, 'tinjau'])->whereNumber('id');
        Route::delete('/feedback/{id}', [AdminFeedbackController::class, 'destroy'])->whereNumber('id');

        Route::get('/pengaduan', [AdminPengaduanController::class, 'index']);
        Route::get('/pengaduan/{id}', [AdminPengaduanController::class, 'show'])->whereNumber('id');
        Route::put('/pengaduan/{id}', [AdminPengaduanController::class, 'update'])->whereNumber('id');
        Route::patch('/pengaduan/{id}', [AdminPengaduanController::class, 'update'])->whereNumber('id');
        Route::delete('/pengaduan/{id}', [AdminPengaduanController::class, 'destroy'])->whereNumber('id');

        Route::get('/statistik', [AdminStatistikController::class, 'index']);
        Route::post('/statistik', [AdminStatistikController::class, 'store']);
        Route::put('/statistik/{id}', [AdminStatistikController::class, 'update'])->whereNumber('id');
        Route::patch('/statistik/{id}', [AdminStatistikController::class, 'update'])->whereNumber('id');
        Route::delete('/statistik/{id}', [AdminStatistikController::class, 'destroy'])->whereNumber('id');

        Route::get('/laporan', [AdminLaporanController::class, 'index']);
        Route::get('/laporan/kuis', [AdminLaporanController::class, 'kuis']);
        Route::get('/laporan/pengaduan', [AdminLaporanController::class, 'pengaduan']);
        Route::get('/laporan/pengguna', [AdminLaporanController::class, 'pengguna']);
=======
        // Feedback
        Route::get('/feedback', [AdminFeedbackController::class, 'index']);
        Route::put('/feedback/{id}/approve', [AdminFeedbackController::class, 'approve'])->whereNumber('id');
        Route::patch('/feedback/{id}/approve', [AdminFeedbackController::class, 'approve'])->whereNumber('id');
        Route::delete('/feedback/{id}', [AdminFeedbackController::class, 'destroy'])->whereNumber('id');

        // Laporan
        Route::get('/laporan', [AdminLaporanController::class, 'index']);
        Route::get('/laporan/export', [AdminLaporanController::class, 'export']);
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    });
});
