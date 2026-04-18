<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JamKantorSummaryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'hari' => $this->hari,
            'awal_masuk' => $this->awal_masuk,
            'akhir_pulang' => $this->akhir_pulang,
        ];
    }
}
