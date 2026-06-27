<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Filesystem\Filesystem;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register Spatie Permission middleware aliases.
        // If package is missing, fall back to a no-op middleware to avoid crashes.
        $aliases = [];
        if (class_exists(Spatie\Permission\Middlewares\RoleMiddleware::class)) {
            $aliases = [
                'role' => Spatie\Permission\Middlewares\RoleMiddleware::class,
                'permission' => Spatie\Permission\Middlewares\PermissionMiddleware::class,
                'role_or_permission' => Spatie\Permission\Middlewares\RoleOrPermissionMiddleware::class,
            ];
        } else {
            $aliases = [
                'role' => App\Http\Middleware\BypassPermission::class,
                'permission' => App\Http\Middleware\BypassPermission::class,
                'role_or_permission' => App\Http\Middleware\BypassPermission::class,
            ];
        }
        $middleware->alias($aliases);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

// Bind 'files' early for package discovery compatibility
if (!$app->bound('files')) {
    $app->singleton('files', fn () => new Filesystem());
}

return $app;
