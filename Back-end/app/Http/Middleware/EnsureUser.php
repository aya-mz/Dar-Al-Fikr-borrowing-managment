<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUser
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user() instanceof \App\Models\User) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}
