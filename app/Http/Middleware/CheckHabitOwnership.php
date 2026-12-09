<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckHabitOwnership
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $habit = $request->route('habit');

        if ($habit && $habit->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized access to habit');
        }

        return $next($request);
    }
}
