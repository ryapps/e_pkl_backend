<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminPerusahaanResource extends JsonResource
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
            // 'id_cabang' => $this->id_cabang,
            'id_perusahaan' => $this->id_perusahaan,
            // 'divisi' => $this->divisi->nama, // nama divisi di ambil dari relasi ke divisi
            'deskripsi' => $this->deskripsi,
            'user' => new UserResource($this->user),
            // 'foto' => FotoResource::collection($this->foto),
        ];
    }
}
