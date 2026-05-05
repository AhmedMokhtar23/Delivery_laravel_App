<?php

use App\Http\Middleware\AuthEither;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(ThrottleRequests::using('global'));
        $middleware->alias([
            'auth.either' => AuthEither::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Validation errors
        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->expectsJson()) {
                $errors = [];
                foreach ($e->errors() as $fieldErrors) {
                    foreach ($fieldErrors as $error) {
                        $errors[] = $error;
                    }
                }
                return response()->json([
                    'status' => false,
                    'message' => implode("\n", $errors),
                ], 422);
            }
        });

        // HTTP errors (404, 403, etc.)
        $exceptions->render(function (HttpExceptionInterface $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage() ?: 'HTTP error',
                    'code' => $e->getStatusCode(),
                ], $e->getStatusCode());
            }
        });

        // Catch-all
        $exceptions->render(function (\Throwable $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Something went wrong',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            }
        });
    })->create();
