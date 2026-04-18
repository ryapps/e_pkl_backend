<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AdminPerusahaanUpdateResource extends JsonResource
{
    public function toArray($request)
    {
        return [
                'nama' => $this->nama,
                'email' => $this->email,
                'telepon' => $this->telepon,
                'avatar' => $this->avatar
        ];
    }
}