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
        // A tunnel / reverse proxy on this machine: take the visitor's IP (rate limits) and https from its headers
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);
        $middleware->web(prepend: [\App\Http\Middleware\BlockCrawlers::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
