<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Api;
use App\Helpers\PaginateHelper;
use App\Models\Surat;
use Illuminate\Http\Request;
use App\Services\SuratService;
use App\Interfaces\SuratInterface;
use App\Http\Requests\SuratPenerimaanRequest;
use App\Http\Requests\SuratPeringatanRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Handlers\SuratHandler;
use App\Http\Resources\SuratPenerimaanDetailResource;
use App\Http\Requests\SuratPeringatanCabangRequest;
use App\Http\Resources\SuratPenerimaanResource;
use App\Repositories\SuratRepository;

class SuratController extends Controller
{
    private SuratService $suratService;
    private SuratHandler $handler;
    private SuratInterface $repository;
    public function __construct(SuratService $suratService, SuratHandler $handler, SuratRepository $suratRepository)
    {
        $this->suratService = $suratService;
        $this->handler = $handler;
        $this->repository = $suratRepository;

    }

    public function index(Request $request)
    {
        $filters = $request->only([
            'search',
            'sort_by',
            'sort_direction',
            'date',
            'per_page',
            'jurusan'
        ]);
        try {
            $data = $this->handler->getRfid('penerimaan', $filters);
            return Api::response(
                SuratPenerimaanResource::collection($data),
                'Berhasil mengambil data surat',
                Response::HTTP_OK,
                 PaginateHelper::getPaginate($data)
            );
        } catch (Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil surat: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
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
    public function show(string $id)
    {
        try {
            $data = $this->repository->find($id);

            if (!$data) {
                return Api::response(
                    null,
                    'Surat dengan ID ' . $id . ' tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            return Api::response(
                SuratPenerimaanResource::make($data),
                'Berhasil mengambil data surat',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(
                null,
                'Gagal mengambil detail surat: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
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
    public function update(SuratPeringatanCabangRequest $request, $id)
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

    //Surat Cabang //

    //  // Mengambil list surat penerimaan berdasarkan cabang
    // public function getSuratPenerimaan(Request $request, string $id_cabang)
    // {
    // try {
    //     // Ambil data surat penerimaan dari handler + filter + pagination
    //     $response = $this->handler->getSuratPenerimaan(
    //         $id_cabang,
    //         [
    //             'search' => $request->input('search'),
    //             'selesai_magang' => $request->input('selesai_magang')
    //         ],
    //         (int) $request->per_page ?? 10,
    //         $request->jenis ?? 'penerimaan',
    //         filter_var($request->with_peserta ?? true, FILTER_VALIDATE_BOOLEAN)
    //         );

    //     // Response sukses dengan data + info pagination
    //     return Api::response(
    //         SuratPenerimaanResource::collection($response),
    //         'Daftar surat penerimaan berhasil diambil',
    //         200,
    //         PaginateHelper::getPaginate($response)
    //     );

    //     } catch (\Exception $e) {
    //         // Response error jika proses gagal
    //         return Api::response(
    //             null,
    //             'Terjadi kesalahan: ' . $e->getMessage(),
    //             500
    //         );
    //     }
    // }

    // Menampilkan detail satu surat penerimaan
    public function ShowDetailSuratPenerimaan(string $id_peserta)
    {
        try {
            // Ambil detail surat dari handler
            $surat = $this->handler->getSuratPenerimaanDetail($id_peserta);

            // Jika tidak ada
            if (!$surat) {
                return Api::response(
                    null,
                    'Surat penerimaan tidak ditemukan',
                    Response::HTTP_NOT_FOUND
                );
            }

            // Response sukses dengan resource detail
            return Api::response(
                new SuratPenerimaanDetailResource($surat),
                'Detail surat penerimaan berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            // Response error
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    // // dowload surat penerimaan cabang
    // public function download($id)
    // {
    //     try {
    //         // Minta handler langsung mengembalikan file
    //         return $this->handler->downloadSuratPenerimaan($id);
    //     } catch (\Exception $e) {
    //         // Response error jika gagal download
    //         return Api::response(
    //             null,
    //             'Terjadi kesalahan saat download: ' . $e->getMessage(),
    //             Response::HTTP_INTERNAL_SERVER_ERROR
    //         );
    //     }
    // }

    // public function exportExcel(Request $request, int $idCabang)
    // {
    //     try {
    //         $filters = $request->all();

    //         // Pastikan idCabang integer
    //         $idCabang = (int)$idCabang;

    //         return $this->handler->exportExcel((int)$idCabang, $filters);
    //     } catch (\Exception $e) {
    //         return Api::response(
    //             null, 
    //             'Gagal export Excel: ' . $e->getMessage(), 
    //             Response::HTTP_INTERNAL_SERVER_ERROR);
    //     }
    // }

}
