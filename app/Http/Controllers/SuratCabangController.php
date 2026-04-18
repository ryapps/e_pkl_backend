<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Helpers\PaginateHelper;
use App\Helpers\PaginationHelper;
use App\Http\Handlers\ExportSuratHandler;
use App\Http\Handlers\SuratHandler;
use App\Http\Requests\SuratPeringatanCabangRequest;
use App\Http\Resources\DetailSuratPeringatanCabangResource;
use App\Http\Resources\SuratPeringatanCabangResource;
use App\Interfaces\SuratCabangInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SuratCabangController extends Controller
{
    private SuratHandler $suratHandler;
    private SuratCabangInterface $suratCabangInterface;

    public function __construct(SuratHandler $suratHandler, SuratCabangInterface $suratCabangInterface)
    {
        $this->suratHandler = $suratHandler;
        $this->suratCabangInterface = $suratCabangInterface;
    }

    public function index(Request $request)
    {
        try {
            $idCabang = $request->user()->id_cabang_aktif;

            $filters = $request->only([
                'search',
                'status_sp',
                'date_from',
                'date_to',
                'per_page',
                'sort_by',
                'sort_direction' 
            ]);

            $data = $this->suratCabangInterface->getAllSPByCabang($idCabang, $filters);

            return Api::response(
                SuratPeringatanCabangResource::collection($data),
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
    public function store(SuratPeringatanCabangRequest $request)
    {
        DB::beginTransaction();
        try {
            $result = $this->suratHandler->createSuratCabang(
                $request->validated(),
                auth()->user()
            );

            DB::commit();
            return Api::response(
                new SuratPeringatanCabangResource($result),
                'Surat Peringatan cabang berhasil dibuat',
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return Api::response(
                null,
                'surat peringatan cabang gagal di buat: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }


    /**
     * detail data surat peringtan cabang.
     */
    public function show($id)
    {
        try {
            $sp = $this->suratCabangInterface->detailDataSP($id);

            return Api::response(
                new DetailSuratPeringatanCabangResource($sp),
                'Berhasil menampilkan detail data surat peringatan cabang',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil detail data surat peringatan cabang',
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
    public function update(SuratPeringatanCabangRequest $request, mixed $id)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {
            $data = $request->all();
            $sp = $this->suratCabangInterface->update($id, $data);

            DB::commit();

            return Api::response(
                new SuratPeringatanCabangResource($sp),
                'Berhasil memperbarui data surat peringatan cabang',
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
    public function destroy($id)
    {
        try {
            $this->suratCabangInterface->delete($id);

            return Api::response(
                null,
                'Data surat peringatan cabang berhasil dihapus',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Data surat peringatan cabang gagal dihapus' . $e->getMessage(),
                Response::HTTP_NOT_FOUND
            );
        }
    }

    // public function detailDataSP($id)
    // {
    //     try {
    //         $sp = $this->suratCabangInterface->detailDataSP($id);

    //         return Api::response(
    //             (new DetailSuratPeringatanCabangResource($sp))->resolve(), // <- wajib
    //             'Berhasil menampilkan detail data surat peringatan cabang',     
    //             Response::HTTP_OK
    //         );
    //     } catch (\Exception $e) {
    //         return Api::response(
    //             null,
    //             'Gagal mengambil detail data surat peringatan cabang',
    //             Response::HTTP_NOT_FOUND
    //         );
    //     }
    // }

    // Export all SP (halaman all data)
    public function exportAllDataSP(Request $request)
    {
        try {
            $type     = strtolower($request->query('type', 'excel'));
            $idCabang = $request->user()->id_cabang_aktif;
            $filters  = $request->only(['search', 'status_sp', 'date_from', 'date_to']);

            // Semua logika dikerjakan oleh service
            return $this->suratHandler->exportAllSP($filters, $type, $idCabang);
        } catch (\Exception $e) {
            return Api::response(null, 'Gagal export: ' . $e->getMessage(), 400);
        }
    }


    // Download PDF detail SP (halaman detail)
    public function downloadDetailSPtoPdf($id)
    {
        try {
            $sp = $this->suratCabangInterface->detailDataSP($id);

            $pdf = new ExportSuratHandler($sp);

            return $pdf->toPdfDetail("surat-peringatan-cabang-$id.pdf");
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), 400);
        }
    }
}
