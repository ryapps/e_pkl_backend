<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Helpers\PaginateHelper;
use App\Http\Handlers\AdminPerusahaanHandler;
use App\Http\Requests\AdminPerusahaanRequest;
use App\Http\Resources\AdminPerusahaanResource;
use App\Interfaces\AdminPerusahaanInterface;
use App\Models\AdminCabang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AdminPerusahaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // dependency injection handler dan interface
    public function __construct(protected AdminPerusahaanHandler $handler, protected AdminPerusahaanInterface $interface) {}

    public function index(Request $request)
    {
        try {
            // mengambil filter dari request
            $filters = $request->all();
            $perPage = $request->get('per_page', 10);

            // memanggil method getAllAdminPerusahaan dari interface
            $data = $this->interface->getAllAdminPerusahaan($filters, $perPage);

            // mengembalikan response dalam bentuk json dan resource
            return Api::response(
                AdminPerusahaanResource::collection($data),
                'Berhasil mengambil data admin perusahaan.',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($data)
            );
        } catch (\Throwable $th) {
            return Api::response(null, 'Gagal mengambil data admin perusahaan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminPerusahaanRequest $request)
    {
        // validasi request dan memulai db transaction
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            // membuat data admin perusahaan baru
            $validated['perusahaan'] = $request->user()->perusahaan;
            $data = $this->handler->handleCreate($validated);

            // commit transaction dan mengembalikan response sukses
            DB::commit();
            return Api::response(new AdminPerusahaanResource($data), 'Berhasil menambahkan admin perusahaan.', Response::HTTP_CREATED);
        } catch (\Throwable $th) {
            // melakukan rollback transaction dan mengembalikan response error
            DB::rollBack();
            return Api::response(null, 'Gagal menambahkan admin perusahaan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            // mengambil data admin perusahaan berdasarkan id dari interface
            $data = $this->interface->find($id);

            return Api::response(AdminPerusahaanResource::make($data), 'Berhasil mengambil data admin perusahaan.', Response::HTTP_OK);
        } catch (\Throwable $th) {
            return Api::response(null, 'Gagal mengambil data admin perusahaan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdminCabang $admin_cabang)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminPerusahaanRequest $request, string $id)
    {
        // validasi request dan memulai db transaction
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            // update data admin perusahaan berdasarkan id menggunakan handler
            $validated['perusahaan'] = $request->user()->perusahaan;
            $data = $this->handler->handleUpdate($id, $validated);

            // commit transaction dan mengembalikan response sukses
            DB::commit();
            return Api::response(new AdminPerusahaanResource($data), 'Berhasil mengubah admin perusahaan.', Response::HTTP_CREATED);
        } catch (\Throwable $th) {
            // melakukan rollback transaction dan mengembalikan response error
            DB::rollBack();
            return Api::response(null, 'Gagal mengubah admin perusahaan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // memulai db transaction
        DB::beginTransaction();
        try {
            // menghapus data admin perusahaan berdasarkan id menggunakan handler
            $this->handler->deleteAdmin($id);

            // melakukan commit transaction dan mengembalikan response sukses
            DB::commit();
            return Api::response(null, 'Berhasil menghapus admin perusahaan.', Response::HTTP_OK);
        } catch (\Throwable $th) {
            // melakukan rollback transaction dan mengembalikan response error
            DB::rollBack();
            return Api::response(null, 'Gagal menghapus admin perusahaan: ' . $th->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}