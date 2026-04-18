<?php

namespace App\Http\Controllers;

use App\Handlers\SuratHandler as HandlersSuratHandler;
use App\Models\Surat;
use Illuminate\Http\Request;
use App\Services\SuratService;
use App\Http\Requests\SuratPeringatanRequest;
use App\Http\Requests\SuratPenerimaanRequest;
use App\Helpers\Api;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Handlers\SuratHandler;
use App\Http\Resources\SuratPenerimaanDetailResource;
use App\Http\Resources\SuratPenerimaanResource;

class SuratController extends Controller
{
    private SuratService $suratService;
    private SuratHandler $handler;

    public function __construct(SuratService $suratService, SuratHandler $handler)
    {
        $this->suratService = $suratService;
        $this->handler = $handler;
    }

    public function index()
    {
        try {
            // Memanggil service dengan parameter null untuk ambil semua surat
            $response = $this->suratService->getSuratByCabang();

            if (!$response || empty($response->original['data'])) {
                return Api::response(
                    null,
                    "Surat tidak ditemukan",
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                $response->original['data'],
                "Daftar surat berhasil diambil",
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                "Terjadi kesalahan saat mengambil surat: " . $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SuratPeringatanRequest $request)
    {
        try {
            $validated = $request->validated();

            // Tentukan jenis surat sesuai request class
            $jenis = $request instanceof SuratPenerimaanRequest ? 'penerimaan' : 'peringatan';

            $filePath = $this->suratService->createSurat($validated, $jenis);

            if (!$filePath) {
                return Api::response(
                    null,
                    "Gagal membuat surat",
                    Response::HTTP_BAD_REQUEST
                );
            }

            return Api::response(
                ['file_path' => $filePath],
                "Surat berhasil dibuat",
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                "Terjadi kesalahan saat membuat surat: " . $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Surat $surat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Surat $surat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SuratPeringatanRequest $request, $id)
    {
        try {
            $response = $this->suratService->editSuratPeringatan($id, $request->validated());

            return Api::response(
                $response->original['data'] ?? null,
                $response->original['message'] ?? 'Surat peringatan berhasil diperbarui',
                $response->original['status'] ?? Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal memperbarui surat peringatan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Surat $surat)
    {
        //
    }

    public function getSuratPeringatan()
    {
        try {
            $response = $this->suratService->getSuratByCabang('peringatan');

            if (!$response || empty($response->original['data'])) {
                return Api::response(
                    null,
                    'Surat peringatan tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                $response->original['data'],
                'Daftar surat peringatan berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Terjadi kesalahan saat mengambil surat peringatan: ' . $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

     /**
     * List surat penerimaan per cabang
     */
    public function getSuratPenerimaan(Request $request, int $idCabang)
    {
    try {
        $response = $this->handler->getSuratPenerimaan(
            $idCabang,
            [
                'search' => $request->input('search'),
                'selesai_magang' => $request->input('selesai_magang')],
            (int) $request->per_page ?? 10,
            $request->jenis ?? 'penerimaan',
            filter_var($request->with_peserta ?? true, FILTER_VALIDATE_BOOLEAN)
            );

        return Api::response(
            SuratPenerimaanResource::collection($response),
            'Daftar surat penerimaan berhasil diambil',
            200,
            [
                'current_page' => $response->currentPage(),
                'per_page'     => $response->perPage(),
                'total'        => $response->total(),
                'last_page'    => $response->lastPage(),
            ]
        );

        } catch (\Exception $e) {
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                500
            );
        }
    }

    public function ShowDetailSuratPenerimaan(string $id_peserta)
    {
        try {
            $surat = $this->handler->getSuratPenerimaanDetail($id_peserta);

            if (!$surat) {
                return Api::response(
                    null,
                    'Surat penerimaan tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            // return satu item, pakai Resource kalau perlu formatting
            return Api::response(
                new SuratPenerimaanDetailResource($surat),
                'Detail surat penerimaan berhasil diambil',
                Response::HTTP_OK
            );

        } catch (\Exception $e) {
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }


    // eksport pdf
    public function download($id)
    {
        try {
            // Langsung kembalikan file dari handler
            return $this->handler->downloadSuratPenerimaan($id);
        } catch (\Exception $e) {
            // Bungkus response error dengan Api::response
            return Api::response(
                null,
                'Terjadi kesalahan saat download: ' . $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function exportExcel(Request $request, int $idCabang)
    {
        try {
            $filters = $request->all();

            // Pastikan idCabang integer
            $idCabang = (int)$idCabang;

            return $this->handler->exportExcel((int)$idCabang, $filters);
        } catch (\Exception $e) {
            return Api::response(
                null, 
                'Gagal export Excel: ' . $e->getMessage(), 
                Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}