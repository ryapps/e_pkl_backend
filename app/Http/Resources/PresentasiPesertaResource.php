<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PresentasiPesertaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // ini untuk peserta resource tambahan yang ditampilkan di show
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'avatar' => $this->user->avatar,
            'nama' => $this->nama,
            'status_kehadiran' => $this->kehadiran->first()?->status_kehadiran,
            // 'status_kehadiran' => $this->kehadiran->status_kehadiran,
        ];
    }
}
