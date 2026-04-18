<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PerusahaanPesertaMagangTerbanyakResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
             'nama'          => $this->nama,
            'total_peserta' => $this->peserta_count, // hasil dari withCount
        ];
    }
}
