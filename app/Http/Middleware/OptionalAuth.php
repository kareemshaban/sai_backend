<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OptionalAuth
{
    public function handle(Request $request, Closure $next)
    {
        // محاولة استخراج المستخدم إذا كان هناك توكن صالح
        if ($request->bearerToken()) {
            $user = Auth::guard('sanctum')->user();

            if ($user) { // فقط اضبط المستخدم إذا كان التوكن صالحًا
                Auth::setUser($user);
            }
        }

        return $next($request);
    }
}
