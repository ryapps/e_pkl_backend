<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SesiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'id_perusahaan'   => $this->id_perusahaan,
            'id_cabang'       => $this->id_cabang,
            'nama'            => $this->nama,
            'foto'            => $this->foto,
            'kuota_peserta'   => $this->kuota_peserta,
            'peserta_count'   => $this->sesi_peserta_count,
            'created_at'      => $this->created_at,
            'updated_at'      => $this->updated_at,
        ];
    }
}
