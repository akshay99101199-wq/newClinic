<?php

use App\Http\Middleware\ActivityLogMiddleware;
use App\Http\Middleware\Authmiddileware;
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
        $middleware->alias([
            'admin' => Authmiddileware::class,
        ]);
        $middleware->web(append: [
            ActivityLogMiddleware::class,
        ]);
        $middleware->api(append: [
            ActivityLogMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
