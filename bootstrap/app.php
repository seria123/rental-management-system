<?php

use App\Http\Middleware\EnsurePropertyAccess;
use App\Http\Middleware\EnsureRoleAssigned;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\TrackUserSession;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Render terminates TLS and forwards over HTTP; trust the proxy so
        // Laravel generates https asset/URLs instead of http (mixed content).
        $middleware->trustProxies(at: '*');

        // M-Pesa calls these endpoints server-to-server, so they must bypass CSRF.
        $middleware->validateCsrfTokens(except: [
            'mpesa/callback',
            'api/mpesa/callback',
        ]);

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'role.assigned' => EnsureRoleAssigned::class,
            'track.session' => TrackUserSession::class,
            'property.access' => EnsurePropertyAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Ensure production exceptions are visible in the container's stderr
        // (Render application logs) regardless of the configured log channel.
        $exceptions->report(function (\Throwable $e): void {
            file_put_contents('php://stderr', sprintf(
                "[laravel] %s: %s in %s:%d\n",
                get_class($e),
                $e->getMessage(),
                $e->getFile(),
                $e->getLine(),
            ));
        });

        // HttpExceptions are not "reported" by default, so log them on render.
        $exceptions->render(function (\Throwable $e, Request $request) {
            file_put_contents('php://stderr', sprintf(
                "[laravel-render] %s: %s in %s:%d\n",
                get_class($e),
                $e->getMessage(),
                $e->getFile(),
                $e->getLine(),
            ));

            return null;
        });
    })->create();
