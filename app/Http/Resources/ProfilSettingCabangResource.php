<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfilSettingCabangResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // 'profil cover' => $this->cabang?->foto?->path? asset('storage/' . $this->peserta->foto->path) : null,
            // 'profil' => $this->cabang?->foto?->path? asset('storage/' . $this->peserta->foto->path) : null,
            'nama perusahaan' => $this->nama,
            'bidang usaha' => $this->bidang_usaha,
            'provinsi' => $this->provinsi,
            'kota' => $this->kota,
        ];
    }
}
