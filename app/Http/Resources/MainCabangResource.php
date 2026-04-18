<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MainCabangResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'jam_kerja_today' => $this['jam_kerja_today'],
            'rekap' => RekapCabangResource::collection($this['rekap']), // rekap data
            'cabang' => new CabangResource($this['cabang']), // data cabang
        ];
    }
}
