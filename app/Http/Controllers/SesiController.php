<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Http\Handlers\SesiHandler;
use App\Http\Requests\SesiRequest;
use App\Http\Resources\SesiResource;
use App\Interfaces\SesiInterface;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class SesiController extends Controller
{
    public function __construct(
        protected SesiHandler $sesiHandler,
        protected SesiInterface $repo
    ) {}

    public function index(): JsonResponse
    {
        try {
            $data = $this->sesiHandler->handleGetAll();

            return Api::response(
                SesiResource::collection($data),
                'Berhasil menampilkan daftar sesi',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal menampilkan daftar sesi: '.$th->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function store(SesiRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $data = $this->sesiHandler->handleStore($validated);

            return Api::response(
                new SesiResource($data),
                'Berhasil menambahkan sesi',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal menambahkan sesi: '.$th->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $data = $this->repo->getById($id);

            return Api::response(
                new SesiResource($data),
                'Berhasil menampilkan detail sesi',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Data sesi tidak ditemukan: '.$th->getMessage(),
                Response::HTTP_NOT_FOUND
            );
        }
    }

    public function update(SesiRequest $request, string $id): JsonResponse
    {
        $validated = $request->validated();

        try {
            $data = $this->sesiHandler->handleUpdate($id, $validated);

            return Api::response(
                new SesiResource($data),
                'Berhasil memperbarui sesi',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal memperbarui sesi: '.$th->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $this->sesiHandler->handleDelete($id);

            return Api::response(
                null,
                'Berhasil menghapus sesi',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal menghapus sesi: '.$th->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

}