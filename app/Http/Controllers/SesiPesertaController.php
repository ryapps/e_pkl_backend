<?php

namespace App\Http\Controllers;

use App\Helpers\Api;
use App\Http\Handlers\SesiPesertaHandler;
use App\Http\Requests\AssignPesertaRequest;
use App\Http\Requests\PindahSesiRequest;
use App\Http\Resources\SesiPesertaResource;
use App\Interfaces\SesiPesertaInterface;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SesiPesertaController extends Controller
{
     public function __construct(
        protected SesiPesertaHandler $sesiHandler,
        protected SesiPesertaInterface $repo
    ) {}

    public function getPesertaSesi(string $sesiId, Request $request)
    {
    try {

        $data = $this->repo->getBySesi($sesiId, $request);

        return Api::response(
            SesiPesertaResource::collection($data),
            'Peserta berhasil diambil',
            Response::HTTP_OK
        );

    } catch (\Exception $e) {
        return Api::response(
            null,
            $e->getMessage(),
            Response::HTTP_INTERNAL_SERVER_ERROR
        );
    }
    }
    
    public function assignPeserta(AssignPesertaRequest $request, string $idSesi)
    {
        $validated = $request->validated();

        try {
            $data = $this->sesiHandler->handleAssignPeserta($idSesi, $validated);

            return Api::response(
                SesiPesertaResource::collection($data),
                'Peserta berhasil ditambahkan',
                Response::HTTP_OK
            );

    } catch (\Exception $e) {
            return Api::response(
                null,
                $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
       }
    }

    public function pindahSesi(PindahSesiRequest $request, string $pesertaId)
    {
       $validated = $request->validated();

        try {
            $data = $this->sesiHandler->handlePindahPeserta($pesertaId, $validated);

            return Api::response(
                new SesiPesertaResource($data),
                'Peserta berhasil dipindahkan',
                Response::HTTP_OK
            );

        } catch (\Exception $e) {
            return Api::response(
                null,
                $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
       }
    }

    public function hapusPesertaSesi(string $pesertaId, string $sesiId)
    {
        try {
            $data = $this->repo->destroy($pesertaId, $sesiId);

            return Api::response(
                null,
                'Peserta berhasil dihapus',
                Response::HTTP_OK
            );

        } catch (\Exception $e) {
            return Api::response(
                null,
                $e->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
       }
    }
}
