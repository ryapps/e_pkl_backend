<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DaftarPerusahaanResource extends JsonResource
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
            'nama_perusahaan' => [
                'profil' => $this->profil_background,
                'nama' => $this->nama,
            ],
            'lokasi' => [
                'provinsi' => $this->provinsi,
                'kota' => $this->kota,
            ],
            'kondisi' => $this->is_active,
            // Counts
            'total_cabang' => $this->total_cabang ?? 0,
            'total_peserta' => $this->total_peserta ?? 0,
        ];
    }
}
