<?php

namespace App\Http\Middleware;

use Closure;
use App\Helpers\Api;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * Contoh pemakaian di route:
     * Route::get('/cabang', [CabangController::class, 'index'])
     *      ->middleware('role:cabang,admin');
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request):mixed  $next
     * @param  string  ...$roles   // role-role yang diizinkan
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        /** @var User|null $user */
        
        $user = Auth::user();
        // BYPASS untuk testing (hapus baris ini kalau sudah produksi)
        // return $next($request);7b399

        // Kalau belum login
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated / Belum login.'
            ], 401);
        }

        // Kalau tidak ada role yang dikirim di middleware, langsung lanjut
        if (empty($roles)) {
            return $next($request);
        }

        // Cek apakah user memiliki salah satu role yang diizinkan
        $hasRole = false;
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                $hasRole = true;
                break;
            }
        }

        // Tambahan: izinkan juga role global tertentu (opsional)
        if (in_array('admin', $roles) && $user->hasRole('admin')) {
            $hasRole = true;
        }

        if (!$hasRole) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Role Anda tidak memiliki izin untuk endpoint ini.'
            ], 403);
        }

        // Jika lolos, lanjut ke controller
        return $next($request);
    }
}