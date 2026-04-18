<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\KategoriHandler;
use App\Http\Requests\KategoriRequest;
use App\Http\Resources\KategoriResource;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Services\KategoriService;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $handler;
    public function __construct(KategoriHandler $handler)
    {
        $this->handler = $handler;
    }
    public function index()
    {
        try {
            $kategori = $this->handler->getCategories();

            return Api::response(
                KategoriResource::collection($kategori),
                'Berhasil memuat kategori',
                200
            );
        } catch (\Throwable $th) {
            return Api::response('Terjadi kesalahan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KategoriRequest $request)
    {
        DB::beginTransaction();
        $data = $request->validated();
        try {
            $kategori = $this->handler->simpanKategori($data);
            
            DB::commit();
            return Api::response(
                new KategoriResource($kategori),
                'Berhasil membuat kategori'
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(null, 'Terjadi kesalahan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(mixed $id)
    {
        try {
            $kategori = $this->handler->getCategories($id);
            
            return Api::response(
                new KategoriResource($kategori),
                'Berhasil mengambil kategori'
            );
        } catch (\Throwable $th) {
            return Api::response(null, 'Terjadi kesalahan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KategoriRequest $request,  $kategori)
    {
        DB::beginTransaction();
        $data = $request->validated();
        try {
            $kategori = $this->handler->simpanKategori($data, true, $kategori);
            
            DB::commit();
            return Api::response(
                new KategoriResource($kategori),
                'Berhasil memperbarui kategori'
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(null, 'Terjadi kesalahan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        DB::beginTransaction();
        try {
            $this->handler->deleteCategory($id);
            
            DB::commit();
            return Api::response(
                null,
                'Berhasil menghapus kategori'
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return Api::response(null, 'Terjadi kesalahan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}
