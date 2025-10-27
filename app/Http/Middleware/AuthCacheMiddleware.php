<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthCacheMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = cache('auth_user');

        if (!$user) {
            return redirect('/login');
        }

        $request->merge(['auth_user' => $user]);

        return $next($request);
    }
}
