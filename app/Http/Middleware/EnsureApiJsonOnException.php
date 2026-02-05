<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class EnsureApiJsonOnException
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            return $next($request);
        } catch (Throwable $e) {
            $message = config('app.debug') ? $e->getMessage() : 'Server error.';
            $code = $e instanceof \Symfony\Component\HttpKernel\Exception\HttpException
                ? $e->getStatusCode()
                : 500;

            return response()->json([
                'message' => $message,
                'exception' => config('app.debug') ? get_class($e) : null,
            ], $code, [], JSON_UNESCAPED_UNICODE);
        }
    }
}
