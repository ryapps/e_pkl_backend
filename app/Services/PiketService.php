<?php

namespace App\Services;

use App\Helpers\Api;
use App\Http\Resources\PiketResource;
use App\Interfaces\PiketInterface;
use App\Models\Piket;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class PiketService
{
    private PiketInterface $piketInterface;

    public function __construct(PiketInterface $piketInterface)
    {
        $this->piketInterface = $piketInterface;
    }

    public function getPiket()
    {
        $id_cabang = auth('sanctum')->user()->id_cabang_aktif;
        $data = $this->piketInterface->getAll($id_cabang);

        return Api::response(
            PiketResource::collection($data),
            'Data Piket Berhasil Ditampilkan',
            Response::HTTP_OK
        );
    }

    public function simpanPiket(array $data, $id = null)
    {
        $id_cabang = auth('sanctum')->user()->id_cabang_aktif;
        $data['id_cabang'] = $id_cabang;

        $existingPiket = Piket::where('hari', $data['hari'])
            ->where('shift', $data['shift'])
            ->where('id_cabang', $id_cabang)
            ->first();

        if ($existingPiket && $existingPiket->id != $id) {
            return Api::response(
                null,
                'Jadwal piket untuk hari ini sudah ada di cabang ini.',
                Response::HTTP_CONFLICT
            );
        }

        DB::beginTransaction();
        try {
            if ($id) {
                $piket = $this->piketInterface->update($id, $data);
                $message = 'Piket Berhasil Diupdate';
                $status = Response::HTTP_ACCEPTED;
            } else {
                $piket = $this->piketInterface->create($data);
                $message = 'Piket Berhasil Dibuat';
                $status = Response::HTTP_CREATED;
            }

            DB::commit();

            return Api::response(
                PiketResource::make($piket),
                $message,
                $status
            );
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deletePiket(int $id)
    {
        $id_cabang = auth('sanctum')->user()->id_cabang_aktif;

        $piket = Piket::where('id', $id)
            ->where('id_cabang', $id_cabang)
            ->first();

        if (!$piket) {
            return Api::response(
                null,
                'Data Piket tidak ditemukan',
                Response::HTTP_NOT_FOUND
            );
        }

        DB::beginTransaction();
        try {
            $this->piketInterface->delete($id);

            DB::commit();

            return Api::response(
                null,
                'Data Piket Berhasil Dihapus',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function removePesertaFromPiket(int $piketId, string $pesertaId)
    {
        $id_cabang = auth('sanctum')->user()->id_cabang_aktif;

        $piket = Piket::where('id', $piketId)
            ->where('id_cabang', $id_cabang)
            ->first();

        if (!$piket) {
            return Api::response(
                null,
                'Data Piket tidak ditemukan',
                Response::HTTP_NOT_FOUND
            );
        }

        DB::beginTransaction();
        try {
            $piket->peserta()->detach($pesertaId);
            $piket->load('peserta');

            DB::commit();

            return Api::response(
                PiketResource::make($piket),
                'Peserta berhasil dihapus dari jadwal piket',
                Response::HTTP_OK
            );
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
