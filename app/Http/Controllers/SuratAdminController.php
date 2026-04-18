<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Handlers\SuratAdminHandler;
use App\Http\Requests\SuratAdminRequest;
use App\Http\Resources\SuratAdminResource;
use App\Repositories\SuratAdminRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class SuratAdminController extends Controller
{
    protected SuratAdminHandler $handler;
    protected SuratAdminRepository $repository;

    public function __construct(SuratAdminHandler $handler, SuratAdminRepository $repository)
    {
        $this->handler = $handler;
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SuratAdminRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $this->handler->create($request->validated());
            DB::commit();
            return Api::response(
                new SuratAdminResource($data),
                'Surat berhasil dibuat',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(
                null,
                $th->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SuratAdminRequest $request, string $id)
    {
        DB::beginTransaction();
        try {
            $data = $this->handler->update($id, $request->validated());
            DB::commit();
            return Api::response(
                new SuratAdminResource($data),
                'Surat berhasil diperbarui',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(
                null,
                $th->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $data = $this->handler->delete($id);
            return Api::response(
                null,
                'Surat berhasil dihapus',
                Response::HTTP_OK
            );
        } catch (ModelNotFoundException $e) {
            return Api::response(
                null,
                'Surat tidak ditemukan',
                Response::HTTP_NOT_FOUND
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Terjadi kesalahan saat menghapus surat',
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
