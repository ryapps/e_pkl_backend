<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JamKantorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
           "id" => $this->id,
           "id_sesi" => $this->id_sesi,
           "hari" => $this->hari,
           "masuk" => $this->masuk,
           "istirahat" => $this->istirahat,
           "kembali" => $this->kembali,
           "pulang" => $this->pulang,
           "status" => $this->status,
           "created_at" => $this->created_at,
           "updated_at" => $this->updated_at
        ];
    }
}