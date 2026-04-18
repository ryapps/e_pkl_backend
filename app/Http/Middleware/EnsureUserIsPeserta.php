<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsPeserta
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {

        $user = Auth::user();

        if (! $user || ! $user->peserta) {
            return response()->json([
                'message' => 'Data Peserta Tidak Ditemukan'
            ], 404);
        }

        // Masukkan ID peserta ke request agar controller/handler tinggal pakai
        $request->merge(['peserta_id' => $user->peserta->id]);

        return $next($request);
    }
}