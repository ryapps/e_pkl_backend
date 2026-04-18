<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SuratPeringatanPerusahaanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_surat' => $this->id,
            'number' => $this->nomor_surat,
            'nama' => $this->peserta->nama,
            'sekolah' => $this->peserta->sekolah,
            'keterangan_sp' => $this->keterangan_sp,
            'isi_sp' => $this->isi_sp,
            'status_sp' => $this->status_sp,
            'timestamp'=> $this->created_at?->toDateTimeString(),
        ];
    }
}
