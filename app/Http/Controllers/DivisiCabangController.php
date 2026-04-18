<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Http\Handlers\DivisiCabangHandler;
use App\Http\Requests\DivisiCabangRequest;
use App\Http\Resources\DivisiCabangResource;
use App\Http\Resources\DivisiResource;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class DivisiCabangController extends Controller
{
    private DivisiCabangHandler $handler;

    public function __construct(DivisiCabangHandler $handler)
    {
        $this->handler = $handler;
    }

    // Fungsi untuk ambil data semua divisi
 
   public function index(Request $request)
{
    try {
        $idCabang = (string) $request->user()->id_cabang;
        // atau dari route: $request->route('id_cabang')

        $data = $this->handler->getAll($idCabang);

        return Api::response(
            DivisiCabangResource::collection($data),
            'Berhasil mengambil data divisi',
            Response::HTTP_OK
        );
    } catch (\Throwable $th) {
        return Api::response(null, $th->getMessage(), Response::HTTP_BAD_REQUEST);
    }
}


    // Fungsi untuk membuat data divisi
    public function store(DivisiCabangRequest $request)
    {
        $data = $request->validated(); // Validasi input dari request
        $user = $request->user();
        DB::beginTransaction();

        try {
            $divisi = $this->handler->create($data, $user);

            DB::commit();
            return Api::response(
                new DivisiResource($divisi),
                'Divisi berhasil dibuat',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(
                null,
                'Gagal membuat divisi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Fungsi untuk detail divisi
    public function show(string $id)
    {
        try {
            $divisi = $this->handler->getDetailDivisi($id);

            return Api::response(
                new DivisiResource($divisi),
                'Berhasil mengambil data divisi',
                Response::HTTP_OK
            );
        } catch (\Throwable) {
            return Api::response(
                null,
                'Divisi tidak ditemukan',
                Response::HTTP_NOT_FOUND
            );
        }
    }

    // Fungso untuk update divisi
    public function update(DivisiCabangRequest $request, string $id)
    {
        $data = $request->validated();
        DB::beginTransaction();

        try {
            $divisi = $this->handler->update($id, $data);

            DB::commit();
            return Api::response(
                new DivisiResource($divisi),
                'Divisi berhasil diperbarui',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(
                null,
                'Gagal memperbarui divisi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Fungsi untuk hapus divisi
    public function destroy(string $id)
    {
        DB::beginTransaction(); // Memulai transaction
        try {
            $this->handler->delete($id); // Pake fungsi yg udah di inject di handler

            DB::commit();
            return Api::response(
                null,
                'Divisi berhasil dihapus',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(
                null,
                'Gagal menghapus divisi: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}