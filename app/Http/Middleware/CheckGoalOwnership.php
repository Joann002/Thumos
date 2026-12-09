<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckGoalOwnership
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $goal = $request->route('goal');

        if ($goal && $goal->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized access to goal');
        }

        return $next($request);
    }
}
