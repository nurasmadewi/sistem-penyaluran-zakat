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
    ->withMiddleware(function (Middleware $middleware): void {
        // sesi lain otomatis keluar setelah kata sandi berubah
        $middleware->authenticateSessions();
        $middleware->alias([
            'pengurus' => \App\Http\Middleware\Pengurus::class,
            'peran' => \App\Http\Middleware\Peran::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['password_lama']);
        $exceptions->respond(fn ($response, $e, Request $request) => $response->getStatusCode() === 419
            ? back()->withInput($request->except('_token', 'password', 'password_lama', 'password_confirmation'))
                ->withErrors(['sesi' => 'Halaman sudah terlalu lama dibuka. Silakan ulangi.'])
            : $response);
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
