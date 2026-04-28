<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Support\ExceptionResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

final class LoginFailedException extends UnauthorizedHttpException
{
    public function __construct()
    {
        parent::__construct(
            'Bearer realm="api", error="invalid_credentials"',
            'Invalid email or password.'
        );
    }

    /**
     * Render the exception as an HTTP response.
     */
    public function render(Request $request): JsonResponse
    {
        return ExceptionResponse::from($this, $request);
    }
}
