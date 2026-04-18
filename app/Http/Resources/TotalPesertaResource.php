<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TotalPesertaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'total_peserta' => $this->total_peserta,
            'total_pendaftar_per_bulan' => $this->pendaftar_per_bulan,
        ];
    }
}
