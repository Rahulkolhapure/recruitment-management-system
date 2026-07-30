<?php

use App\Support\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
// use Throwable;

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

        // Validation Exception (422)
        $exceptions->render(function (
            ValidationException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiResponse::error(
                'Validation failed.',
                422,
                $e->errors()
            );
        });

        // Authentication Exception (401)
        $exceptions->render(function (
            AuthenticationException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiResponse::error(
                'Unauthenticated.',
                401
            );
        });

        // Authorization Exception (403)
        $exceptions->render(function (
            AuthorizationException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiResponse::error(
                'You are not authorized to perform this action.',
                403
            );
        });

        // Model Not Found (404)
        $exceptions->render(function (
            ModelNotFoundException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiResponse::error(
                'Resource not found.',
                404
            );
        });

        // Route Not Found (404)
        $exceptions->render(function (
            NotFoundHttpException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiResponse::error(
                'Route not found.',
                404
            );
        });

        // Method Not Allowed (405)
        $exceptions->render(function (
            MethodNotAllowedHttpException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiResponse::error(
                'Method not allowed.',
                405
            );
        });

        // Catch All (500)
        $exceptions->render(function (
            Throwable $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            report($e);

            return ApiResponse::error(
                config('app.debug')
                    ? $e->getMessage()
                    : 'Something went wrong.',
                500
            );
        });

    })->create();