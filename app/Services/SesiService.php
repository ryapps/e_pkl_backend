<?php

namespace App\Services;

use App\Http\Handlers\SesiHandler;
use App\Http\Resources\SesiResource;
use App\Helpers\Api;
use Symfony\Component\HttpFoundation\Response;

class SesiService
{
    protected SesiHandler $handler;

    public function __construct(SesiHandler $handler)
    {
        $this->handler = $handler;
    }

    public function getByCabang(?string $idCabang)
    {
        $sesi = $this->handler->getByCabang($idCabang);
        return Api::response(SesiResource::collection($sesi), 'Berhasil ambil sesi', Response::HTTP_OK);
    }

    public function createForCabang(?string $idCabang, array $data)
    {
        $sesi = $this->handler->createForCabang($idCabang, $data);
        return Api::response(new SesiResource($sesi), 'Berhasil buat sesi', Response::HTTP_CREATED);
    }

    public function update(string $id, array $data)
    {
        $sesi = $this->handler->update($id, $data);
        return Api::response(new SesiResource($sesi), 'Berhasil update sesi', Response::HTTP_OK);
    }

    public function delete(string $id)
    {
        $this->handler->delete($id);
        return Api::response(null, 'Berhasil hapus sesi', Response::HTTP_OK);
    }

    public function addPeserta(string $sesiId, string $pesertaId, ?string $addedBy = null)
    {
        $ok = $this->handler->addPeserta($sesiId, $pesertaId, $addedBy);
        return Api::response(['added' => $ok], 'Operasi tambah peserta selesai', Response::HTTP_OK);
    }

    public function removePeserta(string $sesiId, string $pesertaId)
    {
        $ok = $this->handler->removePeserta($sesiId, $pesertaId);
        return Api::response(['removed' => $ok], 'Operasi hapus peserta selesai', Response::HTTP_OK);
    }

    public function editPeserta(string $sesiId, string $pesertaId, array $data)
    {
        $ok = $this->handler->editPeserta($sesiId, $pesertaId, $data);
        return Api::response(['updated' => $ok], 'Operasi edit peserta selesai', Response::HTTP_OK);
    }
}
