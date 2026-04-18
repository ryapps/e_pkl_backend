<?php

namespace App\Http\Controllers;

use App\Http\Resources\PiketResource;
use App\Http\Requests\PiketRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\PiketPesertaRequest;
use App\Http\Handlers\PiketHandler;
use App\Http\Handlers\PiketPesertaHandler;
use App\Interfaces\PiketPesertaInterface;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\Api;
use App\Models\Piket;
use App\Repositories\PiketRepository;

class PiketController extends Controller
{
    protected PiketHandler $piketHandler;
    protected PiketPesertaHandler $pesertaHandler;
    protected PiketRepository $piketRepo;

    public function __construct(PiketHandler $piketHandler, PiketPesertaHandler $pesertaHandler, PiketRepository $piketRepo)
    {
        $this->piketHandler = $piketHandler;
        $this->pesertaHandler = $pesertaHandler;
        $this->piketRepo = $piketRepo;
    }

    // GET /piket
    public function index(Request $request)
    {
        // Ambil semua piket berdasarkan role user
        try {
            $filters = $request->only(['search']);
            $pikets = $this->piketHandler->getAll($request->user(), $filters, $request->shift);
            return Api::response(
                PiketResource::collection($pikets),
                'Berhasil mengambil data piket.',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), 400);
        }
    }

    public function show(Request $request, string $id)
    {
        try {
            $piket = $this->piketHandler->getById($request->user(), $id);
            return Api::response(
                new PiketResource($piket),
                'Berhasil mengambil detail piket',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            return Api::response(null, $e->getMessage(), 400);
        }
    }

    // POST /piket
    public function store(PiketRequest $request)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            // Buat piket
            $piket = $this->piketHandler->create($request->user(), $payload);
            DB::commit();
            return Api::response(
                new PiketResource($piket),
                'Piket berhasil dibuat.',
                Response::HTTP_CREATED
            );
        } catch (\Throwable $e) {
            // Error lain
            DB::rollBack();
            return Api::response(null, $e->getMessage(), 400);
        }
    }

    // PUT /piket/{id}
    public function update(PiketRequest $request, string $id)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            // Update piket
            $piket = $this->piketHandler->update($request->user(), $id, $payload);
            DB::commit();
            return Api::response(
                new PiketResource($piket),
                'Piket berhasil diupdate.',
                Response::HTTP_OK
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), 400);
        }
    }

    // DELETE /piket/{id}
    public function destroy(Request $request, string $id)
    {
        DB::beginTransaction();
        try {
            // Hapus piket
            $this->piketHandler->delete($request->user(), $id);
            DB::commit();
            return Api::response(
                null,
                'Piket berhasil dihapus.',
                Response::HTTP_OK
            );

        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), 400);
        }
    }

    // POST /piket/{id}/peserta
    public function addPeserta(PiketPesertaRequest $request, string $id)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            // Tambah peserta ke pivot
            $this->pesertaHandler->attachPeserta($request->user(), $id, $payload['peserta']);
            DB::commit();
            return Api::response(
                null,
                'Peserta berhasil ditambahkan.',
                Response::HTTP_OK
            );

        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), 400);
        }
    }

    // DELETE /piket/{id}/peserta
    public function removePeserta(PiketPesertaRequest $request, string $id)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            // Hapus peserta dari pivot
            $this->pesertaHandler->detachPeserta($request->user(), $id, $payload['peserta']);
            DB::commit();

            return Api::response(
                null,
                'Peserta berhasil dihapus.',
                Response::HTTP_OK
            );

        } catch (\Throwable $e) {
            DB::rollBack();
            return Api::response(null, $e->getMessage(), 400);
        }
    }
}