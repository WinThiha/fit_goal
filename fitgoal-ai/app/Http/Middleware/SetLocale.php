<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            \Illuminate\Support\Facades\App::setLocale($request->user()->locale ?? 'en');
        }

        return $next($request);
    }
}
