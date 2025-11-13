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
        // CORS middleware global
        $middleware->web(append: [
            \App\Http\Middleware\CorsMiddleware::class,
        ]);
        
        $middleware->api(append: [
            \App\Http\Middleware\CorsMiddleware::class,
        ]);
        
        // Alias para middleware de administrador
        $middleware->alias([
            'admin' => \App\Http\Middleware\admin::class,
            'contador' => \App\Http\Middleware\Contador::class,
            'prefectura' => \App\Http\Middleware\Prefectura::class,
            'campus' => \App\Http\Middleware\EnsureCampus::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
