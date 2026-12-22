<?php

namespace Laravel\Nova\Http\Middleware;

use Closure;

/**
 * Test-only stand-in for Laravel Nova's Authenticate middleware.
 */
class Authenticate
{
    public function handle($request, Closure $next)
    {
        return $next($request);
    }
}
