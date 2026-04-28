<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Support\ExceptionResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

final class LoginFailedException extends AccessDeniedHttpException
{
    public function __construct()
    {
        parent::__construct('Invalid email or password.');
    }

    /**
     * Render the exception as an HTTP response.
     */
    public function render(Request $request): JsonResponse
    {
        return ExceptionResponse::from($this, $request);
    }
}
