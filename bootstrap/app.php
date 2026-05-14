<?php

// FILE: bootstrap/app.php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // web.php already contains ALL routes including WOPI + Collabora.
        // Do NOT add collabora.php here — it would cause duplicate route errors.
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Register custom auth middleware aliases
        $middleware->alias([
            'auth.admin'    => \App\Http\Middleware\AuthenticateAdmin::class,
            'auth.employee' => \App\Http\Middleware\AuthenticateEmployee::class,
        ]);

        // Middleware: Standard CSRF protection for all routes
        // Exclude Collabora document editor routes (they use GET, no state change)
        // and server-to-server callback routes (handled separately)
        $middleware->validateCsrfTokens(except: [
            'documents/*',
            'collabora/*',
            'wopi/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
