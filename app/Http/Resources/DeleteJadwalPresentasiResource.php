<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeleteJadwalPresentasiResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    // ini untuk resourche create update
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'projek' => $this->presentasi->first()->projek ?? null,
            'tanggal'=> $this->tanggal,
            'waktu_mulai' => $this->waktu_mulai,
            'waktu_selesai' => $this->waktu_selesai,
            'tipe' => $this->tipe,
            'status' => $this->status,
            'link_zoom' => $this->link_zoom ?? null,
            'lokasi' => $this->lokasi ?? null,
            'catatan' => $this->catatan ?? null,
        ];
    }
}
