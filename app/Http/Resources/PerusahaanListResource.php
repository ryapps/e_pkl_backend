<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PerusahaanListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'nama'     => $this->user->nama,
            'logo'     => $this->foto?->where('tipe', 'profile')->first()?->path_url,
            'lokasi'   => [
                'provinsi'  => $this->provinsi,
                'kota'      => $this->kota,
                'kecamatan' => $this->kecamatan,
            ],
            'cabang' => CabangResource::collection($this->cabang),
            'peserta' => PesertaResource::collection($this->peserta ?? collect()),

        ];
    }
}
