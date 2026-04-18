<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Helpers\FileHelper;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Services\KehadiranService;
use Illuminate\Support\Facades\DB;
use App\Interfaces\KehadiranInterface;
use App\Services\RekapKehadiranService;
use App\Http\Resources\KehadiranResource;
use App\Http\Handlers\ExportKehadiranHandler;
use Symfony\Component\HttpFoundation\Response;

class KehadiranController extends Controller
{
    private KehadiranInterface $kehadiranRepository;
    private KehadiranService $kehadiranService;
    private RekapKehadiranService $rekapKehadiranService;
    private FileHelper $fileHelper;
    private ExportKehadiranHandler $handler;

    public function __construct(
        KehadiranService $kehadiranService,
        RekapKehadiranService $rekapKehadiranService,
        KehadiranInterface $kehadiranRepository,
        FileHelper $fileHelper,
        ExportKehadiranHandler $handler
    ) {
        $this->kehadiranService = $kehadiranService;
        $this->rekapKehadiranService = $rekapKehadiranService;
        $this->kehadiranRepository = $kehadiranRepository;
        $this->fileHelper = $fileHelper;
        $this->handler = $handler;
    }

    public function store()
    {
        DB::beginTransaction();

        try {
            $absen = $this->kehadiranService->simpanKehadiran();

            DB::commit();

            return Api::response(
                KehadiranResource::make($absen),
                'Berhasil menyimpan kehadiran.',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            DB::rollBack();

            return Api::response(
                null,
                'Gagal menyimpan kehadiran: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }


    public function index(Request $request)
    {
        try {
            $filters = $request->only(['search', 'perusahaan', 'per_page', 'page', 'sort_by', 'sort_direction']);

            $data = $this->kehadiranRepository->getAllKehadiran($filters);

            return Api::response(
                KehadiranResource::collection($data),
                'Berhasil mengambil semua kehadiran',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($data)
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil rekap kehadiran : ' . $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function getRekapKehadiran()
    {
        try {
            $data = $this->rekapKehadiranService->getRekap();

            return Api::response(
                $data,
                'Rekap kehadiran berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            return Api::response(
                null,
                'Gagal mengambil rekap kehadiran',
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function cetakAbsensi()
    {
        return $this->kehadiranService->cetakAbsensi();
    }

    public function exportExcel(Request $request) //untuk export excel
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->all();
        try {
            return $this->handler->exportExcel($filters, $perPage);
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function exportPDF(Request $request) //untuk export pdf
    {
        $perPage = $request->get('per_page', 10);
        $filters = $request->all();
        try {
            return $this->handler->exportPDF($filters, $perPage);
        } catch (\Exception $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}
