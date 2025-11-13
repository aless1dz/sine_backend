<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Contador
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
     public function handle(Request $request, Closure $next)
{
    $user = Auth::user();

    if (!$user || !$user->rols_id || !in_array($user->rols_id, [4])) {
        return response()->json([
            'error' => "You don't have permissions to do that."
        ], 403);
    }

    return $next($request);
}
}
