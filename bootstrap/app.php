<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Untuk API, jika tidak terautentik jangan redirect ke route "login"
        // (yang tidak ada), tapi biarkan melempar AuthenticationException
        // sehingga dibalas 401 JSON, bukan error 500.
        $middleware->redirectGuestsTo(fn ($request) => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
