<?php

use App\Http\Controllers\Api\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Api\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Api\Admin\KuisController as AdminKuisController;
use App\Http\Controllers\Api\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Api\ArtikelController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\HasilKuisController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\KuisController;
use Illuminate\Support\Facades\Route;

// Publik (Beranda, Auth, Artikel)
Route::get('/beranda', [HomeController::class, 'index']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/artikel', [ArtikelController::class, 'index']);
Route::get('/artikel/{id}', [ArtikelController::class, 'show'])->whereNumber('id');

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
        Route::get('/artikel', [AdminArtikelController::class, 'index']);
        Route::post('/artikel', [AdminArtikelController::class, 'store']);
        Route::get('/artikel/{id}', [AdminArtikelController::class, 'show'])->whereNumber('id');
        Route::put('/artikel/{id}', [AdminArtikelController::class, 'update'])->whereNumber('id');
        Route::patch('/artikel/{id}', [AdminArtikelController::class, 'update'])->whereNumber('id');
        Route::delete('/artikel/{id}', [AdminArtikelController::class, 'destroy'])->whereNumber('id');

        // Kuis
        Route::get('/kuis', [AdminKuisController::class, 'index']);
        Route::post('/kuis', [AdminKuisController::class, 'store']);
        Route::get('/kuis/{id}', [AdminKuisController::class, 'show'])->whereNumber('id');
        Route::put('/kuis/{id}', [AdminKuisController::class, 'update'])->whereNumber('id');
        Route::patch('/kuis/{id}', [AdminKuisController::class, 'update'])->whereNumber('id');
        Route::delete('/kuis/{id}', [AdminKuisController::class, 'destroy'])->whereNumber('id');

        // Feedback
        Route::get('/feedback', [AdminFeedbackController::class, 'index']);
        Route::put('/feedback/{id}/approve', [AdminFeedbackController::class, 'approve'])->whereNumber('id');
        Route::patch('/feedback/{id}/approve', [AdminFeedbackController::class, 'approve'])->whereNumber('id');
        Route::delete('/feedback/{id}', [AdminFeedbackController::class, 'destroy'])->whereNumber('id');

        // Laporan
        Route::get('/laporan', [AdminLaporanController::class, 'index']);
        Route::get('/laporan/export', [AdminLaporanController::class, 'export']);
    });
});
