<?php

use App\Http\Middleware\AutoLoginKas;
use App\Http\Middleware\CheckLevel;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\KasAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/piket.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'level' => CheckLevel::class,
            'role' => EnsureUserHasRole::class,
            'kas' => KasAuth::class,
            'auto.kas' => AutoLoginKas::class,
        ]);

        $middleware->redirectUsersTo(fn () => route(auth()->user()->dashboardRoute()));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();