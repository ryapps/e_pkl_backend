<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Handlers\DashboardCabangHandler;
use App\Http\Resources\DashboardCabangResource;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Helpers\Api;

class DashboardCabangController extends Controller
{
    private DashboardCabangHandler $handler;

    public function __construct(DashboardCabangHandler $handler)
    {
        $this->handler = $handler;
    }

    public function index(Request $request)
    {
        try {
            $user = Auth::user();

            if (! $user || ! $user->id_cabang_aktif) {
                return Api::response(
                    null,
                    'User tidak memiliki cabang yang terdaftar',
                    Response::HTTP_BAD_REQUEST
                );
            }

            $cabangId = (int) $user->id_cabang_aktif;
            $tahun = $request->input('tahun');

            $data = $this->handler->handle($cabangId, $tahun);

            return Api::response(
                DashboardCabangResource::make($data),
                'Data dashboard berhasil diambil',
                Response::HTTP_OK
            );

        } catch (\Throwable $e) {
            // ✅ Log error untuk debugging
            Log::error('Gagal mengambil data dashboard: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'cabang_id' => $user->id_cabang_aktif ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return Api::response(
                null,
                'Gagal mengambil data dashboard',
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }
    }
}