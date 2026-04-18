<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaJadwalPresentasiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'divisi_id' => $this->divisi_id,
            'sekolah' => $this->sekolah,
            'magang' => $this->whenLoaded('magang', function () {
                return [
                    'id' => $this->magang->id ?? null,
                    'perusahaan' => $this->magang->perusahaan ?? null,
                    'posisi' => $this->magang->posisi ?? null,
                    'durasi' => $this->magang->durasi ?? null,
                ];
            }),
        ];
    }
}