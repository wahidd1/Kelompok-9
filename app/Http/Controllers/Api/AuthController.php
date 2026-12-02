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
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly ApiTokenService $tokens) {}

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:pengguna,email',
            'password' => 'required|string|min:8',
            'gender' => 'required|in:laki-laki,perempuan',
            'umur' => 'required|integer|min:1|max:150',
            'device_name' => 'nullable|string|max:100',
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
        ], 'Akun berhasil dibuat.');
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'role' => 'nullable|in:user,admin',
            'device_name' => 'nullable|string|max:100',
        ]);

        $role = $credentials['role'] ?? 'user';

        $akun = $role === 'admin'
            ? Admin::where('email', $credentials['email'])->first()
            : Pengguna::where('email', $credentials['email'])->first();

        if (! $akun || ! Hash::check($credentials['password'], $akun->password)) {
            return $this->fail('Email atau password salah.', 401);
        }

        $issued = $this->tokens->issueToken($akun, $credentials['device_name'] ?? 'api');

        return $this->ok([
            'role' => $role,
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

    public function updateMe(Request $request): JsonResponse
    {
        $actor = $this->actor($request);
        $role = $this->role($request);

        if ($role === 'admin') {
            $validated = $request->validate([
                'username' => 'sometimes|required|string|max:50',
                'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('admin', 'email')->ignore($actor->id_admin, 'id_admin')],
                'current_password' => 'required_with:password|string',
                'password' => 'sometimes|required|string|min:8',
            ]);
        } else {
            $validated = $request->validate([
                'username' => 'sometimes|required|string|max:50',
                'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('pengguna', 'email')->ignore($actor->id_pengguna, 'id_pengguna')],
                'gender' => 'sometimes|required|in:laki-laki,perempuan',
                'umur' => 'sometimes|required|integer|min:1|max:150',
                'current_password' => 'required_with:password|string',
                'password' => 'sometimes|required|string|min:8',
            ]);
        }

        if (isset($validated['password'])) {
            if (! Hash::check($validated['current_password'], $actor->password)) {
                return $this->fail('Password saat ini tidak sesuai.', 422, [
                    'current_password' => ['Password saat ini tidak sesuai.'],
                ]);
            }
            $validated['password'] = Hash::make($validated['password']);
        }

        unset($validated['current_password']);
        $actor->update($validated);

        return $this->ok([
            'role' => $role,
            'user' => $actor->fresh(),
        ], 'Profil berhasil diperbarui.');
    }

    public function logout(Request $request): JsonResponse
    {
        $this->accessToken($request)?->delete();

        return $this->ok(null, 'Logout berhasil.');
    }

    public function logoutAll(Request $request): JsonResponse
    {
        $this->actor($request)->tokens()->delete();

        return $this->ok(null, 'Semua token sesi berhasil dicabut.');
    }
}
