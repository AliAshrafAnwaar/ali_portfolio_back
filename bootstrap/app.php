<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        // Custom NotFoundException → 404 with consistent envelope
        $exceptions->renderable(function (\App\Exceptions\NotFoundException $e, Request $request) {
            return response()->json([
                'error' => [
                    'code' => 'not_found',
                    'message' => $e->getMessage(),
                ],
            ], $e->getCode());
        });

        // Fallback: any unhandled exception → 500 with generic message (hide internals in prod)
        $exceptions->renderable(function (\Throwable $e, Request $request) {
            $isDev = app()->environment('local', 'testing');

            return response()->json([
                'error' => [
                    'code' => 'internal_error',
                    'message' => $isDev ? $e->getMessage() : 'An unexpected error occurred.',
                    ...( $isDev ? ['trace' => $e->getTrace()] : []),
                ],
            ], 500);
        });
    })->create();
