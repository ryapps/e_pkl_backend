<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Http\Requests\ApproveManyIzinRequest;
use App\Http\Requests\IzinRequest;
use App\Http\Resources\IzinResource;
use App\Models\Izin;
use App\Services\IzinService;
use Symfony\Component\HttpFoundation\Response;

class IzinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private IzinService $izinService;

    public function __construct(IzinService $izinService)
    {
        $this->izinService = $izinService;
    }

    public function index()
    {
        try {
            $data = $this->izinService->getIzin();

            if ($data->isEmpty()) {
                return Api::response(null, 'Izin tidak ditemukan', Response::HTTP_NOT_FOUND);
            }

            return Api::response(
                IzinResource::collection($data),
                'Berhasil mengambil semua data Izin',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    public function approveMany(ApproveManyIzinRequest $request)
    {
        try {
            $results = $this->izinService->approveManyIzin(
                $request->validated()['ids'],
                $request->validated()['status_izin']
            );

            return Api::response($results, 'Batch update status izin selesai', Response::HTTP_OK);
        } catch (\Exception $e) {
            return Api::response(null, 'Terjadi kesalahan: ' . $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IzinRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user->peserta || !$user->peserta->id) {
                return Api::response(null, 'Peserta belum melengkapi profil dahulu.', Response::HTTP_FORBIDDEN);
            }

            if (!$user->id_cabang_aktif) {
                return Api::response(null, 'Anda belum terdaftar magang.', Response::HTTP_FORBIDDEN);
            }

            $izin = $this->izinService->simpanIzinPeserta($request->validated(), $user);

            return Api::response($izin, 'Berhasil membuat izin', Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $data = $this->izinService->getIzin($id);

            if (!$data) {
                return Api::response(null, 'Izin tidak ditemukan', Response::HTTP_NOT_FOUND);
            }

            return Api::response(
                new IzinResource($data),
                'Berhasil mengambil data Izin',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Izin $izin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IzinRequest $request, $id)
    {
        try {
            $izin = $this->izinService->approveIzin($request->validated(), $id);

            if (!$izin) {
                return Api::response(null, 'Izin ditolak dan dihapus.', Response::HTTP_OK);
            }

            return Api::response($izin, 'Berhasil memperbarui status izin', Response::HTTP_OK);
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Izin $izin)
    {
        //
    }
}