<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiPeran
{
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        if ($request->attributes->get('api_role') !== $peran) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Peran tidak sesuai.',
            ], 403);
        }

        return $next($request);
    }
}
