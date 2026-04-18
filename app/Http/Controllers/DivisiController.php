<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Http\Requests\DivisiRequest;
use App\Http\Resources\DivisiResource;        
use App\Http\Resources\DivisiPageResource;    
use App\Repositories\DivisiRepository;
use App\Http\Handlers\DivisiHandler;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class DivisiController extends Controller
{
    protected $repo;
    protected $handler;

    public function __construct(DivisiRepository $repo, DivisiHandler $handler)
    {
        $this->repo = $repo;
        $this->handler = $handler;
    }

    /**
     * Menampilkan daftar divisi (untuk halaman list / card).
     * Data yang dikembalikan bersifat ringkas (tanpa kategori).
     */
public function getDivisiPerusahaan()
    {
        try {
            $divisi = $this->repo->getDivisiPerusahaan($idCabang = null);

            return Api::response(
                DivisiResource::collection($divisi),
                'Divisi perusahaan berhasil diambil',  Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(
               'Gagal mengambil divisi perusahaan',
                $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function getDivisiCabang()
    {
        try {
            $divisi = $this->repo->getDivisiCabang();

            return Api::response(
                DivisiResource::collection($divisi),
                'Divisi cabang berhasil diambil',  Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(
               'Gagal mengambil divisi cabang',
                $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function index()
{
    $data = $this->repo->getAll();

    if ($data->isEmpty()) {
        return Api::response(null, 'Divisi tidak ditemukan', Response::HTTP_NOT_FOUND);
    }

    return Api::response(
        DivisiPageResource::collection($data),
        'Berhasil mengambil data',
        Response::HTTP_OK
    );
}


    /**
     * Menyimpan data divisi baru.
     * Response menggunakan resource detail divisi.
     */
    public function store(DivisiRequest $request)
    {
        $data = $request->validated();
        try {
            $divisi = $this->handler->createWithBusinessLogic($data);
            if (!$divisi) {
                return Api::response(null, 'Gagal membuat divisi', Response::HTTP_BAD_REQUEST);
            }
            return Api::response(
                new DivisiResource($divisi),
                'Divisi berhasil dibuat',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
/**
 * Menampilkan detail divisi berdasarkan ID.
 * Digunakan saat user membuka halaman detail divisi.
 */
public function show(string $id)
{
    $divisi = $this->repo->findByIdWithKategori($id);

    if (!$divisi) {
        return Api::response(null, 'Divisi tidak ditemukan', Response::HTTP_NOT_FOUND);
    }

    return Api::response(
        new DivisiResource($divisi),
        'Berhasil mengambil data',
        Response::HTTP_OK
    );
}


    /**
     * Memperbarui data divisi berdasarkan ID.
     */
    public function update(DivisiRequest $request, string $id)
    {
        $data = $request->validated();

        try {
            $divisi = DB::transaction(function () use ($id, $data) {
                return $this->repo->updateById($id, $data);
            });

            if (!$divisi) {
                return Api::response(null, 'Divisi tidak ditemukan', Response::HTTP_NOT_FOUND);
            }

            $divisi = $this->handler->processAfterSave($divisi, $data, true);

            return Api::response(
                new DivisiResource($divisi),
                'Divisi berhasil diupdate',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Menghapus data divisi berdasarkan ID.
     */
    public function destroy(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $this->repo->deleteById($id);
            });

            return Api::response(null, 'Divisi berhasil dihapus', Response::HTTP_OK);
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}
