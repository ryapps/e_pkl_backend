<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Handlers\RevisiHandler;
use App\Http\Requests\RevisiRequest;
use App\Repositories\RevisiRepository;
use Illuminate\Database\QueryException;
use App\Http\Requests\CreateRevisiRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\UpdateChecklistRevisiRequest;

class RevisiController extends Controller
{
    protected RevisiHandler $revisiHandler;
    protected $repo;

    public function __construct(RevisiHandler $revisiHandler, RevisiRepository $revisiRepository)
    {
        $this->revisiHandler = $revisiHandler;
        $this->repo = $revisiRepository;
    }

    /**
     * Update checklist revisi item oleh mentor
     * PUT /api/peserta/{pesertaId}/revisi/checklist
     */
    public function updateChecklist(UpdateChecklistRevisiRequest $request, string $pesertaId): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            $result = $this->revisiHandler->updateChecklist(
                    $request->revisi_item_ids,
                    $request->is_checked,
                    $pesertaId
                );
                
            DB::commit();
            return Api::response(
                $result,
                'Checklist revisi berhasil diperbarui',
                Response::HTTP_OK
            );
        }  catch (\Throwable $e) {

            DB::rollBack();
            
            return Api::response(
                null,
                $e->getMessage(),
                Response::HTTP_NOT_FOUND,
            );
        }
    }

    /**
     * Ambil daftar revisi beserta item revisinya untuk peserta
     * GET /api/peserta/{pesertaId}/revisi
     */
    public function getRevisiPeserta($pesertaId): JsonResponse
    {
        try {
            $result = $this->repo->getAll($pesertaId);
            return Api::response(
                $result,
                'Daftar revisi peserta berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    /**
     * Tambah revisi baru untuk peserta
     * POST /api/peserta/{pesertaId}/revisi
     */
    public function createRevisi(RevisiRequest $request, string $pesertaId): JsonResponse
    {
        try {
            // Parse teks revisi menjadi array items
            $revisiTexts = $this->revisiHandler->parseRevisiText($request->revisi_text);

            $result = $this->revisiHandler->createRevisi(
                $pesertaId,
                $request->tahap_revisi,
                $revisiTexts,
                $request->id_route ?? null
            );

            return Api::response(
                $result,
                'Revisi berhasil dibuat',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $th) {
            
            $statusCode = $th->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR;

            return Api::response(
                null,
                $th->getMessage(),
                $statusCode
            );
        }
    }

    public function updateRevisi(UpdateChecklistRevisiRequest $request, $pesertaId)
    {
        try {
            $data = $request->validated();

            $updatedItems = $this->revisiHandler->updateChecklist(
                revisiIds: $data['revisi_item_ids'],
                isChecked: $data['is_checked'],
                pesertaId: $pesertaId
            );

            return Api::response(
                $updatedItems,
                'Checklist revisi berhasil diupdate',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            $statusCode = $e->getCode() ?: Response::HTTP_BAD_REQUEST;

            return Api::response(
                null,
                $e->getMessage(),
                $statusCode
            );
        } catch (\Throwable $th) {
            return Api::response(
                null,
                'Terjadi kesalahan: ' . $th->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Ambil track record peserta lengkap
     * GET /api/peserta/{pesertaId}/track-record
     */
    public function getTrackRecord(string $pesertaId): JsonResponse
    {
        try {
            $result = $this->revisiHandler->getTrackRecord($pesertaId);

            return Api::response(
                $result,
                'Track record peserta berhasil diambil',
                Response::HTTP_OK
            );
        } catch (\Throwable $th) {
            $statusCode = $th->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR;

            return Api::response(
                null,
                $th->getMessage(),
                $statusCode
            );
        }
    }
}