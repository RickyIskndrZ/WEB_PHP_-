<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HtmxMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->header('HX-Request') && $request->isMethod('GET')) {
            return response()->view('layouts.app', ['initial_route' => $request->path()]);
        }

        return $next($request);
    }
}
