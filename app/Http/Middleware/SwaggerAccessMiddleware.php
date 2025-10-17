<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SwaggerAccessMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (app()->environment('production')) {
            //abort(403);
        }

        return $next($request);
    }
}
