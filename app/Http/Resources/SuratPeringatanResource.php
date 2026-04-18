<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SuratPeringatanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // public function toArray(Request $request): array
    // {
    //     return parent::toArray($request);
    // }
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'id_perusahaan' => $this->id_perusahaan,
            'nomor_surat' => $this->nomor_surat,
            'keterangan_sp' => $this->keterangan_sp,
            'isi_sp' => $this->isi_sp,
            'status_sp' => $this->status_sp,
        ];
    }
}
