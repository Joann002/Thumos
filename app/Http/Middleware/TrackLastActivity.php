<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TrackLastActivity
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            Cache::put(
                'user-last-activity-' . $request->user()->id,
                now(),
                now()->addMinutes(5)
            );
        }

        return $next($request);
    }
}
