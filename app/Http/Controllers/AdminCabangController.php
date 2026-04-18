<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Services\AdminService;
use App\Helpers\PaginateHelper;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\AdminRequest;
use Illuminate\Support\Facades\Log;
use App\Interfaces\AdminCabangInterface;
use App\Http\Handlers\AdminCabangHandler;
use App\Http\Requests\AdminCabangRequest;
use App\Http\Resources\AdminCabangResource;
use App\Http\Resources\AdminCabangProfileResource;

class AdminCabangController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    private AdminService $adminService;
    protected $repo;
    private AdminCabangHandler $adminCabangHandler;

    public function __construct(AdminService $adminService, AdminCabangHandler $adminCabangHandler, AdminCabangInterface $repo)
    {
        $this->adminService = $adminService;
        $this->adminCabangHandler = $adminCabangHandler;
        $this->repo = $repo;
    }

    //Melihat All Data Admin Cabang
    public function index(Request $request)
    {
        DB::beginTransaction();

        try {
            $filters = $request->only(['search', 'perusahaan', 'per_page', 'page', 'sort_by', 'sort_direction']);

            // Ambil paginator dari repository
            $paginator = $this->repo->getAllPaginated($filters);

            DB::commit();

            return Api::response(
                AdminCabangResource::collection($paginator->getCollection()),
                'Berhasil mengambil data Admin',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($paginator)
            );
            
        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('AdminCabangController@index error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            
            return Api::response(
                null,
                'Gagal mengambil data Admin: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }


    //Membuat admin cabang baru
    public function create(AdminCabangRequest $request) {
        
        DB::beginTransaction();
        
        try{
            $data = $this->adminCabangHandler->store($request->validated());

            DB::commit();

            return Api::response(
                new AdminCabangResource($data),
                'Berhasil menambahkan data Admin',
                Response::HTTP_OK);
        } catch (\Throwable $e) {

            DB::rollBack();

            // Simpan error di log untuk debugging
            Log::error('AdminCabangController@store error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return Api::response(
                null,
                'Gagal menambahkan data Admin ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    //Menampilkan Detail Admin
    public function show(string $id)
    {

        DB::beginTransaction();

        try {
            $data = $this->repo->findById($id);

            DB::commit();

            return Api::response(
                new AdminCabangResource($data),
                'Berhasil menampilkan data Admin',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            // Simpan error di log untuk debugging
            Log::error('AdminCabangController@show error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return Api::response(
                null,
                'Gagal menampilkan data Admin yang dimaksud ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    //Update data admin
   public function update(AdminCabangRequest $request, string $id)
{
    DB::beginTransaction();

    try {
        $data = $this->adminCabangHandler->update($request->validated(), $id);

        DB::commit();

        return Api::response(
            new AdminCabangResource($data),
            'Admin Cabang berhasil diupdate',
            Response::HTTP_OK
        );

    } catch (\Throwable $e) {

        DB::rollBack();
        Log::error('AdminCabangController@update error: '.$e->getMessage());

        return Api::response(
            null,
            'Gagal mengupdate Admin Cabang: '.$e->getMessage(),
            Response::HTTP_BAD_REQUEST
        );
    }
}
    //Delete Data Admin
    public function destroy(string $id)
{
    DB::beginTransaction();

    try {
        $data = $this->adminCabangHandler->destroy($id);

        DB::commit();

        return Api::response(
            $data,
            'Admin Cabang berhasil dihapus',
            Response::HTTP_OK
        );

    } catch (\Throwable $e) {

        DB::rollBack();
        Log::error('AdminCabangController@destroy error: '.$e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);

        return Api::response(
            null,
            'Gagal menghapus Admin Cabang: '.$e->getMessage(),
            Response::HTTP_BAD_REQUEST
        );
    }
} // <- pastikan method destroy ditutup di sini
}