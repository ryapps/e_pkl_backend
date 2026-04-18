<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Models\Jurnal;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Services\JurnalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Handlers\JurnalHandler;
use App\Http\Requests\JurnalRequest;
use App\Http\Resources\JurnalResource;
use App\Repositories\JurnalRepository;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\PendataanJurnalResource;

class JurnalController extends Controller
{
    /**
     * Controller untuk mengatur proses Jurnal (list, detail, create, update).
     */
    private JurnalService $jurnalService;
    private JurnalRepository $jurnalRepository;
    private JurnalHandler $handler;

    public function __construct(JurnalService $jurnalService, JurnalHandler $handler, JurnalRepository $jurnalRepository)
    {
        $this->jurnalService = $jurnalService;
        $this->jurnalRepository = $jurnalRepository;
        $this->handler = $handler;
    }

    // Ambil semua jurnal milik user + pagination
    public function index(Request $request): JsonResponse
    {
        try {
            $result = $this->jurnalRepository->getAllJurnal($request->all());
            return Api::response(
                PendataanJurnalResource::collection($result->items()),
                'Berhasil mengambil data jurnal.',
                Response::HTTP_OK,
                ['pagination' => PaginateHelper::getPaginate($result)]
            );
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    // Hitung total jurnal 7 hari terakhir
    public function TotalIsiJurnalPerMinggu()
    {
        try {
            $jurnal = $this->jurnalRepository->hitungJurnal7Hari();
            return Api::response($jurnal, 'Berhasil mengambil semua data jurnal.', Response::HTTP_OK);
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function historyJurnalPeserta(Request $request)
    {
        $filters = $request->all();
        try {
            $data = $this->jurnalRepository->getAllJurnalByPeserta($filters);

            return Api::response(
                JurnalResource::collection($data),
                'Berhasil mengambil data jurnal peserta.',
                Response::HTTP_OK,
                PaginateHelper::getPaginate($data)
            );
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function create()
    {
        //
    }

    // Simpan jurnal baru (cek duplicate + validasi peserta magang)
    public function store(JurnalRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $jurnal = $this->handler->simpanJurnal($data);

            if ($jurnal === 'duplicate') {
                return Api::response(null, 'Anda sudah membuat jurnal hari ini.', Response::HTTP_CONFLICT);
            }

            if (!$jurnal) {
                return Api::response(null, 'Peserta belum melengkapi profil atau belum terdaftar magang.', Response::HTTP_FORBIDDEN);
            }

            DB::commit();
            return Api::response(
                JurnalResource::make($jurnal),
                'Berhasil membuat jurnal',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $e->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    // Ambil detail jurnal + validasi kepemilikan
    public function show(Request $request, string $jurnalId): JsonResponse
    {
        try {
            $data = $this->handler->getDetail($request->user(), $jurnalId);
            return Api::response(
                JurnalResource::make($data),
                'Berhasil mengambil detail jurnal.',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function edit(Jurnal $jurnal)
    {
        //
    }

    // Update jurnal (termasuk upload bukti) dalam transaksi
    public function update(JurnalRequest $request, string $jurnalId)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            // Jika ada file bukti, masukkan ke payload
            if ($request->hasFile('bukti')) {
                $payload['bukti'] = $request->file('bukti');
            }

            $jurnal = $this->handler->update($request->user(), $jurnalId, $payload);
            DB::commit();
            return Api::response(
                JurnalResource::make($jurnal),
                'Berhasil memperbarui jurnal.',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function destroy(Jurnal $jurnal)
    {
        //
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
