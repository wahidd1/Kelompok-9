<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Services\ApiTokenService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OptionalApiAuth
{
    public function __construct(private readonly ApiTokenService $tokens) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($bearer = $request->bearerToken()) {
            $token = $this->tokens->resolveToken($bearer);
            if ($token) {
                $request->attributes->set('api_token', $token);
                $request->attributes->set('api_actor', $token->tokenable);
                $request->attributes->set('api_role', $token->tokenable instanceof Admin ? 'admin' : 'user');
            }
        }

        return $next($request);
    }
}
