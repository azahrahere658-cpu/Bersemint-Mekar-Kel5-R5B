<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Webhook Midtrans tidak membawa CSRF token (server-to-server).
        $middleware->validateCsrfTokens(except: [
            'midtrans/notification',
        ]);

        // Alias middleware lama (Laravel 10: Kernel.php) dipindah ke sini.
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            // 'guest' dan 'auth'/'throttle' sudah bawaan Laravel 12,
            // tapi kita timpa 'guest' agar redirect sesuai role.
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route('customer.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
