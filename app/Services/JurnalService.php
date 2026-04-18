<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Helpers\UploadHelper;
use App\Helpers\Api;
use App\Interfaces\JurnalInterface;
use App\Http\Resources\JurnalResource;
use Symfony\Component\HttpFoundation\Response;

class JurnalService
{
    private FotoService $foto;
    private JurnalInterface $jurnalInterface;
    public function __construct(JurnalInterface $jurnalInterface, FotoService $foto)
    {
        $this->foto = $foto;
        $this->jurnalInterface = $jurnalInterface;
    }

    public function getJurnal($id = null)
    {
        $jurnal = $id ? $this->jurnalInterface->find($id) : $this->jurnalInterface->getAll();

        if (!$jurnal) {
            return null;
        }

        return $id
            ? JurnalResource::make($jurnal)
            : JurnalResource::collection($jurnal);
    }

    public function simpanJurnal(array $data, $isUpdate = false, $id = null)
    {
        $user = auth('sanctum')->user();

        if (!$user->peserta || !$user->peserta->id) {
            return null;
        }

        $tanggalHariIni = Carbon::now('Asia/Jakarta')->toDateString();

        if (!$isUpdate) {
            $jurnalHariIni = $this->jurnalInterface
                ->findByPesertaAndTanggal($user->peserta->id, $tanggalHariIni);

            if ($jurnalHariIni) {
                return 'duplicate';
            }
        }

        $dataJurnal = [
            'id_peserta' => $user->peserta->id,
            'deskripsi' => $data['deskripsi'] ?? null,
            'tanggal' => Carbon::now('Asia/Jakarta'),
            'judul' => $data['judul'] ?? null,
            'id_perusahaan' => $user->peserta->id_perusahaan,
            'id_cabang' => $user->peserta->id_cabang,
        ];

        $jurnal = $isUpdate
            ? $this->jurnalInterface->update($id, $dataJurnal)
            : $this->jurnalInterface->create($dataJurnal);

        if (!empty($data['bukti']) && $data['bukti'] instanceof UploadedFile) {

            $path = UploadHelper::uploadImage(
                $data['bukti'],
                "jurnal/{$jurnal->id}"
            );

            // Hapus file bukti lama jika ada
            if (!empty($jurnal->bukti) && Storage::disk('public')->exists($jurnal->bukti)) {
                Storage::disk('public')->delete($jurnal->bukti);
            }

            $jurnal->bukti = $path;
            $jurnal->save();
        }

        return $jurnal;
    }

    public function createJunalKosong($peserta)
    {
        $dataJurnal = [
            'id_peserta' => $peserta->id,
            'deskripsi' => 'kosong',
            'tanggal' => Carbon::yesterday('Asia/Jakarta'),
            'judul' => 'kosong',
        ];

        $this->jurnalInterface->create($dataJurnal);
    }

}
