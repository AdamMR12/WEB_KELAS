<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
<<<<<<< HEAD
        $middleware->alias([
            'kas'      => \App\Http\Middleware\KasAuth::class,
            'auto.kas' => \App\Http\Middleware\AutoLoginKas::class,
=======
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'level' => \App\Http\Middleware\CheckLevel::class,
            'kas'   => \App\Http\Middleware\KasAuth::class,
>>>>>>> 0fb82ff89cb7c82e3ad16464b64bd5802071d5ba
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
