<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pengguna;
use App\Services\ApiTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly ApiTokenService $tokens) {}

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'email' => 'required|email|unique:pengguna,email',
            'password' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
            ],
            'gender' => 'required|in:laki-laki,perempuan',
            'umur' => 'required|integer|min:1',
            'device_name' => 'nullable|string|max:100',
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.regex' => 'Password harus mengandung huruf dan angka.',
        ]);

        $pengguna = Pengguna::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'gender' => $validated['gender'],
            'umur' => $validated['umur'],
            'tanggal_daftar' => now(),
        ]);

        $issued = $this->tokens->issueToken($pengguna, $validated['device_name'] ?? 'api');

        return $this->created([
            'role' => 'user',
            'user' => $pengguna,
            'token' => $issued['plainTextToken'],
            'token_type' => 'Bearer',
        ], 'Registrasi berhasil.');
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:user,admin',
            'device_name' => 'nullable|string|max:100',
        ]);

        $kunci = Str::lower($credentials['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            return $this->fail(
                'Terlalu banyak percobaan. Coba lagi dalam '.$detik.' detik.',
                429
            );
        }

        $akun = $credentials['role'] === 'admin'
            ? Admin::where('email', $credentials['email'])->first()
            : Pengguna::where('email', $credentials['email'])->first();

        if (! $akun || ! Hash::check($credentials['password'], $akun->password)) {
            RateLimiter::hit($kunci, 60);

            return $this->fail('Email atau password salah.', 401);
        }

        RateLimiter::clear($kunci);

        $issued = $this->tokens->issueToken($akun, $credentials['device_name'] ?? 'api');

        return $this->ok([
            'role' => $credentials['role'],
            'user' => $akun,
            'token' => $issued['plainTextToken'],
            'token_type' => 'Bearer',
        ], 'Login berhasil.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->ok([
            'role' => $this->role($request),
            'user' => $this->actor($request),
        ], 'Profil akun berhasil diambil.');
    }

    public function logout(Request $request): JsonResponse
    {
        $this->accessToken($request)?->delete();

        return $this->ok(null, 'Kamu sudah logout.');
    }

    public function logoutAll(Request $request): JsonResponse
    {
        $this->tokens->revokeAllFor($this->actor($request));

        return $this->ok(null, 'Semua sesi berhasil dihentikan.');
    }
}
