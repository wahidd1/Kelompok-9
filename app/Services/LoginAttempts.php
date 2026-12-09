<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginAttempts
{
    public function authenticate(string $email, string $password, string $role, ?string $ip): Admin|Pengguna
    {
        $key = 'web-login:'.hash('sha256', Str::lower($email).'|'.$ip);

        return Cache::lock($key.':lock', 30)->block(5, function () use ($key, $email, $password, $role) {
            $until = Cache::get($key.':until', 0);
            if ($until > now()->timestamp) {
                $this->locked($until - now()->timestamp);
            }

            $account = $role === 'admin'
                ? Admin::where('email', $email)->first()
                : Pengguna::where('email', $email)->first();

            if ($account && Hash::check($password, $account->password)) {
                Cache::forget($key);

                return $account;
            }

            $failures = Cache::get($key, 0) + 1;
            if ($failures >= 3) {
                Cache::put($key.':until', now()->timestamp + 600, 600);
                Cache::forget($key);
                $this->locked(600);
            }

            Cache::put($key, $failures, 600);
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        });
    }

    private function locked(int $seconds): never
    {
        throw ValidationException::withMessages([
            'email' => 'Login diblokir. Coba lagi dalam '.ceil($seconds / 60).' menit.',
        ])->status(429);
    }
}
