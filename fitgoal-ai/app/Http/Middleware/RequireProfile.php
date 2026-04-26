<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireProfile
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->profile) {
            // Allow access to profile setup routes to avoid redirect loop
            if (!$request->routeIs('profile.create') && !$request->routeIs('profile.store')) {
                return redirect()->route('profile.create');
            }
        }

        return $next($request);
    }
}
