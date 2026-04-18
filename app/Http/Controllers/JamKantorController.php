<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Http\Handlers\JamKantorHandler;
use App\Http\Requests\BulkJamKantorRequest;
use App\Http\Requests\JamKantorRequest;
use App\Http\Resources\JamKantorResource;
use App\Models\JamKantor;
use App\Repositories\JamKantorRepository;
use App\Services\JamKantorService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JamKantorController extends Controller
{
    private JamKantorService $jamKantorService;
    protected JamKantorHandler $handler;
    private JamKantorRepository $repo;

    public function __construct(JamKantorService $jamKantorService, JamKantorHandler $handler, JamKantorRepository $repo)
    {

        $this->handler = $handler;
        $this->jamKantorService = $jamKantorService;
        $this->repo = $repo;
    }

    // Endpoint untuk menampilkan semua jam kantor
    public function index(Request $request)
    {
        try {
            $jam = $this->handler->handleGetAll($request);

            return Api::response(
                JamKantorResource::collection($jam),
                'Berhasil menampilkan',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            Log::error('JamKantorController@index error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return Api::response(
                null,
                'Gagal menampilkan' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Endpoint untuk menampilkan jadwal berdasarkan hari 
    public function show($hari)
    {
        DB::beginTransaction();
        try {
            $jadwal = $this->repo->findByDay($hari);

            if (! $jadwal || $jadwal->isEmpty()) {
                return Api::response(null, 'Jadwal hari ini belum dibuat', 404);
            }

            DB::commit();

            return Api::response(
                JamKantorResource::collection($jadwal),
                "Jadwal pada  {$hari} berhasil ditampilkan",
                200
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('JamKantorController@index error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return Api::response(
                null,
                "Gagal mengambil jadwal pada hari: {$hari} " . $e->getMessage(),
                500
            );
        }
    }



    // Endpoint untuk membuat jam kantor baru
    public function store(JamKantorRequest $request)
    {
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            $jamkantor = $this->handler->simpanJamKantor($request->user(), $validated);
            DB::commit();
            return Api::response(
                new JamKantorResource($jamkantor),
                'Berhasil menambahkan jam kantor',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Gagal menambahkan data jam kantor ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Endpoint untuk memperbarui jam kantor berdasarkan hari
    public function update(JamKantorRequest $request, $hari, $idCabang)
    {
        DB::beginTransaction();

        try {
            $jam = $this->repo->updateByHari($request->validated(), $hari, $idCabang);

            DB::commit();

            return Api::response(
                new JamKantorResource($jam),
                "Berhasil mengubah Jam Kantor pada hari: {$hari}",
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            // Simpan error di log untuk debugging
            Log::error('JamKantorController@store error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return Api::response(
                null,
                'Gagal mengubah Jam Kantor ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Endpoint untuk menghapus jam kantor berdasarkan hari
    public function destroy($hari)
    {
        DB::beginTransaction();
        $id_cabang = auth()->user()->id_cabang_aktif;

        try {
            $deletedData = $this->repo->deleteByHari($hari, $id_cabang);

            DB::commit();

            return Api::response(
                new JamKantorResource($deletedData),
                "Jam kantor untuk hari {$deletedData->hari} berhasil dihapus",
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            // Simpan error di log untuk debugging
            Log::error('JamKantorController@store error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return Api::response(
                null,
                'Gagal menghapus jam kantor: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function getAllByIdCabang($idCabang)
    {
        try {

            $jamkantor = $this->handler->getJamKantor($idCabang);

            if (! $jamkantor || $jamkantor->isEmpty()) {
                return Api::response(
                    null,
                    'Data jam kantor tidak ditemukan',
                    Response::HTTP_OK
                );
            }

            return Api::response(
                JamKantorResource::collection($jamkantor),
                'Berhasil mengambil jam kantor',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function unactivatedJamKantor($hari)
    {
        DB::beginTransaction();
        try {
            $jamKantor =  $this->handler->updateStatusJamKantor($hari, false);

            DB::commit();

            if (! $jamKantor) {
                return Api::response(null, "Jam kantor untuk hari {$hari} tidak ditemukan", 404);
            }

            return Api::response(
                new JamKantorResource($jamKantor),
                "Jam kantor untuk hari {$hari} berhasil dinonaktifkan",
                200
            );
        } catch (\Exception $e) {

            DB::rollBack();
            Log::error('JamKantorController@store error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return Api::response(null, $e->getMessage(), 500);
        }
    }

    public function activatedJamKantor($hari)
    {
        try {

            $jamKantor = $this->handler->updateStatusJamKantor($hari, true);

            if (! $jamKantor) {
                return Api::response(null, "Jam kantor untuk hari {$hari} tidak ditemukan", 404);
            }

            return Api::response(
                new JamKantorResource($jamKantor),
                "Jam kantor untuk hari {$hari} berhasil diaktifkan",
                200
            );
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), 500);
        }
    }

   public function bulkSave(BulkJamKantorRequest $request)
   {
    $validated = $request->validated();

    try {
        $jamKantor = $this->handler->bulkSave($validated);

        return Api::response(
            JamKantorResource::collection($jamKantor),
            "Jam kantor semua sesi berhasil disimpan",
            200
        );

    } catch (\Exception $e) {

        return Api::response(
            null,
            $e->getMessage(),
            500
        );
    }
}
}