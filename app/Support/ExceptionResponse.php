<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

final class ExceptionResponse
{
    /**
     * Creates an HTTP response for the given exception.
     *
     * @param  Throwable  $e  The exception for which to create a response.
     * @param  Request|null  $request  The HTTP request that triggered the exception, if available.
     * @return JsonResponse A JSON response containing the formatted exception details.
     */
    public static function from(
        Throwable $e,
        ?Request $request = null,
    ): JsonResponse {
        $request ??= request();

        $status = match (true) {
            $e instanceof AuthenticationException => 401,
            $e instanceof AuthorizationException => $e->status() ?? 403,
            $e instanceof ModelNotFoundException => 404,
            $e instanceof HttpExceptionInterface => $e->getStatusCode(),
            $e instanceof ValidationException => $e->status,
            default => 500,
        };

        $title = match (true) {
            $e instanceof ValidationException => 'Your request data are invalid',
            $e instanceof AuthorizationException => $e->response()->code(),
            default => Response::$statusTexts[$status] ?? 'Error',
        };

        $detail = $status < 500 ? $e->getMessage() : 'An unexpected error occurred. Please try again later.';

        $data = [
            'status' => $status,
            'title' => $title,
            'detail' => $detail,
            'instance' => $request->getPathInfo(),
        ];

        if ($e instanceof ValidationException) {
            $data['errors'] = $e->errors();
        }

        return new JsonResponse($data, $status);
    }
}
