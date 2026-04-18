<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DivisiPageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
     public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'nama'       => $this->nama,
            'tgl'        => $this->tgl,
            'foto_cover' => $this->foto_cover,
        ];
    }
}