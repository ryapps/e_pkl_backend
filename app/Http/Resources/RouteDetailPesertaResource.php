<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RouteDetailPesertaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_route' => $this->id,
            'nama_kategori_proyek' => $this->kategoriProyek->nama ?? 'Tidak Ditemukan',
            'mulai' => $this->mulai,
            'selesai' => $this->selesai
        ];
    }
}
