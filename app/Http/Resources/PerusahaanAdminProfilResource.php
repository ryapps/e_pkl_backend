<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PerusahaanAdminProfilResource extends JsonResource{
   public function toArray(Request $request): array
    {
        return [
                'nama' => $this->nama,
                'email' => $this->email,
                'telepon' => $this->telepon,
        ];
    }
}