<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;
use App\Http\Middleware\RedirectToAdminLogin;

return Application::configure(basePath: dirname(__DIR__))
    // Register your route files
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up'
    )
    // Register global and route middleware
    ->withMiddleware(function (Middleware $middleware): void {
        // Register route middleware
        $middleware->alias([
           'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
           'redirect_to_admin_login' => RedirectToAdminLogin::class,
         ]);
    })
    ->withExceptions(function (\Illuminate\Foundation\Configuration\Exceptions $exceptions): void {
        //
    })
    ->create();
