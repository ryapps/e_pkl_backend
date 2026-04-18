<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PresentasiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // ini untuk index
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'projek' => $this->peserta?->route?->first()?->kategoriProyek?->nama,
            'jadwal_Presentasi' => $this->jadwal
                ? new JadwalPresentasiResource($this->jadwal)
                : null,
        ];
    }
}