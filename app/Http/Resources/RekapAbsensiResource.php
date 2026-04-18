<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RekapAbsensiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'total_absen' => $this['total_absen'],
            'total_hadir' => $this['total_hadir'],
            'total_izin' => $this['total_izin'],
            'total_alfa' => $this['total_alfa'],
        ];
    }
}
