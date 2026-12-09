<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\LoginAttempts;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request, LoginAttempts $attempts)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'role' => 'required|in:user,admin',
        ]);

        $akun = $attempts->authenticate($credentials['email'], $credentials['password'], $credentials['role'], $request->ip());

        // Regenerate session
        $request->session()->regenerate();

        session([
            'login_role' => $credentials['role'],
            'login_id' => $credentials['role'] === 'admin'
                ? $akun->id_admin
                : $akun->id_pengguna,
            'login_name' => $akun->username,
        ]);

        // Redirect berdasarkan role
        if ($credentials['role'] === 'admin') {
            return redirect()->route('admin.artikel.index');
        }

        return redirect()->route('beranda');
    }

    public function destroy(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Kamu sudah logout.');
    }
}
