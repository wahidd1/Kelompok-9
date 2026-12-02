<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Services\ApiTokenService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiAuth
{
    public function __construct(private readonly ApiTokenService $tokens) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $this->tokens->resolveToken($request->bearerToken());

        if (! $token) {
            return response()->json([
                'success' => false,
<<<<<<< HEAD
                'message' => 'Unauthenticated. Token tidak valid atau telah kedaluwarsa.',
=======
                'message' => 'Silakan login dulu. Token tidak valid atau telah kedaluwarsa.',
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
            ], 401);
        }

        $request->attributes->set('api_token', $token);
        $request->attributes->set('api_actor', $token->tokenable);
        $request->attributes->set('api_role', $token->tokenable instanceof Admin ? 'admin' : 'user');

        return $next($request);
    }
}
