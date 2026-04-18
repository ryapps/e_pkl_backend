<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UpdateLastActivity
{
    public function handle(Request $request, Closure $next)
    {
        // Gunakan guard Sanctum
        if (auth('sanctum')->check() && !$request->is('api/status-online-offline*')) {
            auth('sanctum')->user()->update([
                'last_activity' => now()
            ]);
        }
        return $next($request);
    }
}
