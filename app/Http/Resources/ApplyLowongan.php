<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplyLowongan extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'id' => $this->id,
            'nama_perusahaan' => $this->lowongan?->perusahaan?->nama,
            'tanggal_daftar' => $this->created_at,
            'posisi_magang' => $this->lowongan?->divisi?->nama,
            'status' => $this->status,
        ];
    }
}
