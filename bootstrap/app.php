<?php

use App\Http\Middleware\ForceJson;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->statefulApi();
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->group('web', [
            Illuminate\Cookie\Middleware\EncryptCookies::class,
            Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            Illuminate\Session\Middleware\StartSession::class,
            Illuminate\View\Middleware\ShareErrorsFromSession::class,
            Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            Illuminate\Routing\Middleware\SubstituteBindings::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->group('api', [
            ForceJson::class,
            Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            // 'throttle:api',
            Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->expectsJson()) {
                $status = 500;
                $code = 'INTERNAL_SERVER_ERROR';
                $title = 'An unexpected error occurred.';
                $details = null;

                if ($e instanceof ModelNotFoundException) {
                    $status = 404;
                    $code = 'RESOURCE_NOT_FOUND';
                    $title = 'The specified resource was not found.';
                } elseif ($e instanceof NotFoundHttpException) {
                    // Check if this was originally a ModelNotFoundException
                    // Laravel's SubstituteBindings middleware converts ModelNotFoundException to NotFoundHttpException
                    if (str_contains($e->getMessage(), 'No query results for model')) {
                        $status = 404;
                        $code = 'RESOURCE_NOT_FOUND';
                        $title = 'The specified resource was not found.';
                    } else {
                        $status = 404;
                        $code = 'ENDPOINT_NOT_FOUND';
                        $title = 'The requested endpoint does not exist.';
                    }
                } elseif ($e instanceof AuthenticationException) {
                    $status = 401;
                    $code = 'UNAUTHENTICATED';
                    $title = 'Authentication is required.';
                } elseif ($e instanceof AuthorizationException) {
                    $status = 403;
                    $code = 'FORBIDDEN';
                    $title = 'You do not have permission.';
                } elseif ($e instanceof ValidationException) {
                    $status = 422;
                    $code = 'VALIDATION_ERROR';
                    $title = 'Validation failed for the request payload.';
                    $details = [];
                    foreach ($e->errors() as $field => $messages) {
                        foreach ($messages as $message) {
                            $details[] = [
                                'code' => 'INVALID_ATTRIBUTE', // Can be more specific if needed
                                'title' => $message,
                                'source' => ['pointer' => "/{$field}"],
                            ];
                        }
                    }
                } elseif ($e instanceof HttpException) {
                    $status = $e->getStatusCode();
                    $code = 'HTTP_ERROR';
                    $title = $e->getMessage() ?: 'An HTTP error occurred.';
                }

                $response = [
                    'error' => [
                        'status' => $status,
                        'code' => $code,
                        'title' => $title,
                    ],
                    '_links' => [
                        'docs' => ['href' => url('/api/documentation'), 'method' => 'GET'],
                    ],
                ];

                if ($details) {
                    $response['error']['details'] = $details;
                }

                if (config('app.debug')) {
                    $response['debug'] = [
                        'exception' => get_class($e),
                        'message' => $e->getMessage(),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        'trace' => array_slice($e->getTrace(), 0, 5), // Limit trace for size
                    ];
                }

                return response()->json($response, $status);
            }
        });
    })->create();
