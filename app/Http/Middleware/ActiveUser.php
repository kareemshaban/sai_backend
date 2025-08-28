<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActiveUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $response = [
            'success' => false,
            'data'    => null,
            'message' => "blocked user",
        ];

        if(Auth::check() && $user->active == 1)
        {
            return $next($request);
        }

        return response()->json($response, 401);
    }
}
