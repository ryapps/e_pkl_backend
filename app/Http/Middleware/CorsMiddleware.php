<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorsMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $allowedOrigins = config('cors.allowed_origins', ['*']); // Ambil dari konfigurasi CORS
        $allowedMethods = 'GET,POST,PUT,DELETE,OPTIONS'; // static
        $allowedHeaders = 'Content-Type,Authorization,X-Requested-With'; // static

        $origin = $request->headers->get('Origin');

        if ($request->getMethod() === 'OPTIONS') {
            if ($this->isAllowedOrigin($origin, $allowedOrigins)) {
                return response('', 204)->withHeaders([
                    'Access-Control-Allow-Origin' => $origin,
                    'Access-Control-Allow-Methods' => $allowedMethods,
                    'Access-Control-Allow-Headers' => $allowedHeaders,
                ]);
            }
            return response('', 403); // Origin tidak diizinkan
        }

        $response = $next($request);

        if ($this->isAllowedOrigin($origin, $allowedOrigins)) {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Access-Control-Allow-Methods', $allowedMethods);
            $response->headers->set('Access-Control-Allow-Headers', $allowedHeaders);
        }

        return $response;
    }

    private function isAllowedOrigin(?string $origin, array $allowedOrigins): bool
    {
        return in_array('*', $allowedOrigins) || in_array($origin, $allowedOrigins);
    }
}
