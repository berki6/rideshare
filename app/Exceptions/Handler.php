<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Convert an authentication exception into an unauthenticated response.
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        // Always return JSON for API routes or JSON/Bearer clients
        $accept = (string) $request->header('Accept', '');
        $isJsonAccept = str_contains($accept, 'application/json');
        $hasBearer = (bool) $request->bearerToken();

        if (
            $request->is('api/*')
            || $request->expectsJson()
            || $request->wantsJson()
            || $isJsonAccept
            || $hasBearer
        ) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Fallback for any other unauthenticated request: return 401 JSON
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }

    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    public function render($request, Throwable $exception)
    {
        return parent::render($request, $exception);
    }
}
