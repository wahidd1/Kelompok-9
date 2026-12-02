<?php

use App\Http\Middleware\ApiAuth;
<<<<<<< HEAD
use App\Http\Middleware\ApiRole;
use App\Http\Middleware\CekAdmin;
use App\Http\Middleware\OptionalApiAuth;
=======
use App\Http\Middleware\ApiPeran;
use App\Http\Middleware\CekPeran;
use App\Http\Middleware\TamuSaja;
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
<<<<<<< HEAD
            'cekadmin' => CekAdmin::class,
            'api.auth' => ApiAuth::class,
            'api.role' => ApiRole::class,
            'api.optional' => OptionalApiAuth::class,
=======
            'peran' => CekPeran::class,
            'tamu' => TamuSaja::class,
            'api.auth' => ApiAuth::class,
            'api.peran' => ApiPeran::class,
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            if ($request->is('api/*')) {
                return true;
            }

            return $request->expectsJson();
        });
    })->create();
