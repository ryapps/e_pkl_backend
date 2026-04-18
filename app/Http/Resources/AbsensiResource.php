<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AbsensiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'rekap_today' => new RekapAbsensiResource($this['rekap_today']), // rekap data hari ini
            'rekap_all' => new RekapAbsensiResource($this['rekap_all']), // rekap semua data yang pernah masuk
            'data_absensi' => KehadiranResource::collection($this['data_absensi']), // data peserta yang absen
        ];
    }
}
