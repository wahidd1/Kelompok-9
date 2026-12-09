<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isSecure() && ! app()->environment('testing') && (app()->isProduction() || str_starts_with(config('app.url'), 'https://'))) {
            $origin = preg_replace('#^http://#i', 'https://', rtrim(config('app.url'), '/'));
            $response = redirect()->away($origin.$request->getRequestUri(), 308);
        } else {
            $response = $next($request);
        }

        $response->headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data: https:; font-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff'); //revisi 
        
        if ($request->isSecure() && app()->isProduction()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        if (! $request->is('api/*') && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
        }

        header_remove('X-Powered-By');
        $response->headers->remove('X-Powered-By');

        if ($response->isRedirection()) {
        $response->setContent('');
        }

        $response->headers->removeCookie('XSRF-TOKEN', '/', null);
        
        return $response;
    }
}
