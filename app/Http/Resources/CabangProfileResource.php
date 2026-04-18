<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CabangProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_perusahaan' => $this->id_perusahaan,
            'nama' => $this->nama,
            'bidang_usaha' => $this->bidang_usaha,
            'provinsi' => $this->provinsi,
            'kota' => $this->kota,
            'deskripsi' => $this->perusahaan->deskripsi,
            'alamat' => $this->alamat,
            'email' => optional($this->perusahaan->user)->email,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
