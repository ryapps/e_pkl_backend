<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DataSuratApproveMagangMappingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
                'id_peserta'     => $this->peserta->id,
                'id_cabang'       => $this->lowongan?->cabang?->id,
                'id_perusahaan'  => $this->lowongan->perusahaan->id,
                'sekolah'        => $this->peserta->sekolah,
                'tanggal_mulai'  => $this->mulai,
                'tanggal_selesai' => $this->selesai,
                'peserta'        => $this->peserta->user->nama,
                'no_identitas'   => $this->peserta->nomor_identitas,
            ];;
    }
}
