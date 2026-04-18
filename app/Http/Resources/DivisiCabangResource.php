<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DivisiCabangResource extends JsonResource
{
    public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'nama_divisi' => $this->nama,
        'foto_cover' => $this->foto_cover ? asset('storage/' . $this->foto_cover) : null,
        'created_at' => $this->created_at->format('d-m-Y'),
    ];
    }
}