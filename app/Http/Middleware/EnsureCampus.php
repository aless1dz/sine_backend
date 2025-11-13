<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EnsureCampus
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            Log::debug('EnsureCampus: solicitud sin autenticación');
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if (empty(auth()->user()->campus_id)) {
            Log::debug('EnsureCampus: usuario sin campus asignado', [
                'user_id' => auth()->id(),
            ]);
            return response()->json(['message' => 'Usuario sin campus asignado'], 403);
        }

        Log::debug('EnsureCampus: acceso permitido', [
            'user_id' => auth()->id(),
            'campus_id' => auth()->user()->campus_id,
            'path' => $request->path(),
            'method' => $request->method(),
        ]);

        return $next($request);
    }
}


