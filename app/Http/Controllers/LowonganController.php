<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use App\Interfaces\LowonganInterface;
use App\Http\Handlers\LowonganHandler;
use App\Http\Requests\LowonganRequest;
use App\Http\Resources\LowonganResource;
use Symfony\Component\HttpFoundation\Response;

class LowonganController extends Controller
{
    private LowonganHandler $lowonganHandler;
    private LowonganInterface $lowonganInterface;

    public function __construct(LowonganHandler $lowonganHandler, LowonganInterface $lowonganInterface)
    {
        $this->lowonganHandler = $lowonganHandler;
        $this->lowonganInterface = $lowonganInterface;
    }

    public function index(Request $request)
    {
        $filters = $request->only([
            'search',
            'nama',
            'status_magang',
            'date_from',
            'date_to',
            'sort_by',
            'sort_direction',
        ]);
        $perPage = $request->get('per_page', 10);
        try {
            $lowongans = $this->lowonganHandler->handleDaftarLowongan($filters, $perPage);

            return Api::response(
                LowonganResource::collection($lowongans),
                'Lowongan perusahaan berhasil diambil',  Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(
               'Gagal mengambil lowongan perusahaan',
                $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function create()
    {
        //
    }

    public function store(LowonganRequest $request)
    {
        $validated = $request->validated();

        try {
            $lowongans = $this->lowonganHandler->simpanLowongan(null, $validated);

            return Api::response(
                LowonganResource::make($lowongans),
                'Lowongan berhasil dibuat',  Response::HTTP_CREATED);
        } catch (\Throwable $th) {
            return Api::response(
               'Gagal membuat lowongan',
                $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function show($id)
    {
        try {
            $lowongans = $this->lowonganHandler->getLowonganById($id);

            return Api::response(
                new LowonganResource($lowongans),
                'Berhasil melihat detail lowongan',  Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(
               'Gagal melihat detail lowongan',
                $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function edit(Lowongan $lowongan)
    {
        //
    }

    public function update(LowonganRequest $request, string $id)
    {
        $validated = $request->validated();
        
        try {
            $lowongans =$this->lowonganHandler->simpanLowongan($id, $validated);

            return Api::response(
                LowonganResource::make($lowongans),
                'Lowongan berhasil diubah',  Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(
               'Gagal mengubah lowongan',
                $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function destroy(int $id)
    {
        //
    }

    public function tutupLowongan(int $id)
    {
         try {
            $lowongans = $this->lowonganHandler->tutupLowongan($id);

            return Api::response(
                LowonganResource::make($lowongans),
                'Berhasil menutup lowongan',  Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(
               'Gagal menutup lowongan',
                $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function getAllLowongan(Request $request)
    {
        $filters = $request->all();
        try {
            $lowongan = $this->lowonganHandler->getAllLowongan($filters);

            return Api::response(
                LowonganResource::collection($lowongan),
                'Berhasil mendapatkan data lowongan',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Terjadi kesalahan saat mengambil data lowongan',
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}