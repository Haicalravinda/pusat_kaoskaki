<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn () => route('user.login'));
        $middleware->validateCsrfTokens(except: [
            'api/midtrans/callback',
            'api/checkout',
            'api/checkout/*/complete'
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
