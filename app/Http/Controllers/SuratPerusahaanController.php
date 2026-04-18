<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Helpers\PaginateHelper;
use App\Helpers\PaginationHelper;
use App\Http\Handlers\ExportSuratHandler;
use App\Http\Handlers\SuratHandler;
use App\Http\Requests\SuratPeringatanCabangRequest;
use App\Http\Requests\SuratPeringatanPerusahaanRequest;
use App\Http\Resources\DetailSuratPeringatanCabangResource;
use App\Http\Resources\DetailSuratPeringatanPerusahaanResource;
use App\Http\Resources\SuratPeringatanCabangResource;
use App\Http\Resources\SuratPeringatanPerusahaanResource;
use App\Interfaces\SuratCabangInterface;
use App\Interfaces\SuratPerusahaanInterface;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SuratPerusahaanController extends Controller
{
    private SuratHandler $suratHandler;
    private SuratPerusahaanInterface $suratPerusahaanInterface;

    public function __construct(SuratHandler $suratHandler, SuratPerusahaanInterface $suratPerusahaanInterface)
    {
        $this->suratHandler = $suratHandler;
        $this->suratPerusahaanInterface = $suratPerusahaanInterface;
    }

    // getall surat peringatan role perusahaan
    public function index(Request $request)
    {
        $idPerusahaan = $request->user()->perusahaan->id;

        try {
            $filters = $request->only([
                'search',
                'status',
                'date_from',
                'date_to',
                'per_page'
            ]);

            $data = $this->suratPerusahaanInterface->getAllSPByPerusahaan($idPerusahaan, $filters);

            return Api::response(
                SuratPeringatanPerusahaanResource::collection($data),
                'Berhasil menampilkan data surat peringatan',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($data),
            );
        } catch (\Exception $e) {
            return Api::response(null, 'gagal menampilkan data surat peringatan' . $e->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */

    // tambah surat peringatan role perusahaan 
    public function store(SuratPeringatanPerusahaanRequest $request)
    {
        DB::beginTransaction();
        try {
            $result = $this->suratHandler->createSuratPerusahaan(
                $request->validated(),
                auth()->user()
            );

            DB::commit();
            return Api::response(
                new SuratPeringatanPerusahaanResource($result),
                'Surat Peringatan perusahaan berhasil dibuat',
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return Api::response(
                null,
                'surat peringatan perusahaan gagal di buat: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }


    /**
     * detail data surat peringtan cabang.
     */
    // get detail surat peringatan role perusahaan
    public function show($id)
    {
        try {
            $sp = $this->suratPerusahaanInterface->detailDataSP($id);

            return Api::response(
                new DetailSuratPeringatanPerusahaanResource($sp),
                'Berhasil menampilkan detail data surat peringatan perusahaan',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil detail data surat peringatan perusahaan',
                Response::HTTP_NOT_FOUND
            );
        }
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    // update surat peringatan role perusahaan
    public function update(SuratPeringatanPerusahaanRequest $request, mixed $id)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {
            $data = $request->all();
            $sp = $this->suratPerusahaanInterface->update($id, $data);

            DB::commit();

            return Api::response(
                new SuratPeringatanPerusahaanResource($sp),
                'Berhasil memperbarui data surat peringatan perusahaan',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {

            DB::rollBack();
            return Api::response(
                null,
                'Gagal memperbarui data surat peringatan cabang' . $e->getMessage(),
                Response::HTTP_NOT_FOUND
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    // delete surat peringatan role perusahaan
    public function destroy($id)
    {
        try {
            $this->suratPerusahaanInterface->delete($id);

            return Api::response(
                null,
                'Data surat peringatan perusahaan berhasil dihapus',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Data surat peringatan perusahaan gagal dihapus' . $e->getMessage(),
                Response::HTTP_NOT_FOUND
            );
        }
    }

    // Export all SP (halaman all data)
    public function exportAllDataSP(Request $request)
    {
        try {
            $type     = strtolower($request->query('type', 'excel'));
            $idPerusahaan = $request->user()->perusahaan->id;
            $filters  = $request->only(['search', 'status', 'date_from', 'date_to']);

            // Semua logika dikerjakan oleh service
            return $this->suratHandler->exportAllSPPerusahaan($filters, $type, $idPerusahaan);

        } catch (\Exception $e) {
            return Api::response(null, 'Gagal export: ' . $e->getMessage(), 400);
        }
    }


    // Download PDF detail SP (halaman detail)
    public function downloadDetailSPtoPdf($id)
    {
        try {
            $sp = $this->suratPerusahaanInterface->detailDataSP($id);

            $pdf = new ExportSuratHandler($sp);

            return $pdf->toPdfDetailPerusahaan("surat-peringatan-perusahaan-$id.pdf");
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), 400);
        }
    }
}
