<?php

namespace App\Http\Resources;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DivisiPageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'nama'       => $this->nama,
            'tgl'        => $this->tgl ? date('Y-m-d', strtotime($this->tgl)) : null,
            'foto_cover' => $this->foto_cover
                ? asset('storage/' . $this->foto_cover)
                : null,
        ];
    }
}
