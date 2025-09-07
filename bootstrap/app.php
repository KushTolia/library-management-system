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
        apiPrefix: 'api',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // This registers your custom 'role' middleware alias.
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // --- THIS IS THE CRITICAL FIX ---
        // It tells Laravel's authentication system that when a guest (an unauthenticated user)
        // tries to access a protected page, they should be redirected to the
        // route named 'sign-in'. This fixes the "Route [login] not defined" error.
        $middleware->redirectTo(
            guests: fn () => route('sign-in'),
        );
        // --------------------------------

    })
    ->withExceptions(function (Exceptions $exceptions) {
        // This is for custom exception handling, you can leave it as is.
    })->create();