<?php

namespace App\Exceptions;

use App\Exceptions\ServiceException;
use App\Exceptions\ValidationException as CustomValidationException;
use App\Exceptions\RepositoryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Handler manages application exception handling.
 * 
 * This class extends Laravel's default exception handler and adds custom
 * handling for application-specific exceptions, providing consistent
 * error responses across the application.
 * 
 * @package App\Exceptions
 */
class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Register custom exception renderers
        $this->renderable(function (ServiceException $e, Request $request) {
            return $this->handleServiceException($e, $request);
        });

        $this->renderable(function (CustomValidationException $e, Request $request) {
            return $this->handleCustomValidationException($e, $request);
        });

        $this->renderable(function (RepositoryException $e, Request $request) {
            return $this->handleRepositoryException($e, $request);
        });
    }

    /**
     * Handle service exceptions.
     *
     * @param ServiceException $e The service exception
     * @param Request $request The request instance
     * @return JsonResponse|Response The response
     */
    protected function handleServiceException(ServiceException $e, Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => [
                    'message' => $e->getMessage(),
                    'code' => $e->getErrorCode(),
                    'status' => 'error'
                ]
            ], 422);
        }

        return back()->withInput()->withErrors([
            'service_error' => $e->getMessage()
        ]);
    }

    /**
     * Handle custom validation exceptions.
     *
     * @param CustomValidationException $e The validation exception
     * @param Request $request The request instance
     * @return JsonResponse|Response The response
     */
    protected function handleCustomValidationException(CustomValidationException $e, Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => [
                    'message' => $e->getMessage(),
                    'errors' => $e->getErrors(),
                    'status' => 'validation_error'
                ]
            ], 422);
        }

        return back()->withInput()->withErrors($e->getErrors());
    }

    /**
     * Handle repository exceptions.
     *
     * @param RepositoryException $e The repository exception
     * @param Request $request The request instance
     * @return JsonResponse|Response The response
     */
    protected function handleRepositoryException(RepositoryException $e, Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => [
                    'message' => $e->getMessage(),
                    'model' => $e->getModel(),
                    'code' => $e->getErrorCode(),
                    'status' => 'repository_error'
                ]
            ], 500);
        }

        return back()->withInput()->withErrors([
            'repository_error' => $e->getMessage()
        ]);
    }

    /**
     * Convert a validation exception into a JSON response.
     *
     * @param Request $request The request instance
     * @param ValidationException $exception The validation exception
     * @return JsonResponse The JSON response
     */
    protected function invalidJson($request, ValidationException $exception): JsonResponse
    {
        return response()->json([
            'error' => [
                'message' => $exception->getMessage(),
                'errors' => $exception->errors(),
                'status' => 'validation_error'
            ]
        ], $exception->status);
    }
}