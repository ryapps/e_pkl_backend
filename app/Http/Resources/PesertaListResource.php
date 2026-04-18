<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaListResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'nomor' => $this->nomor ?? $this->id,
            'nama' => $this->nama,
            'asal_sekolah' => $this->asal_sekolah,
            'project' => $this->project,
            'progress' => $this->progress ? 'Selesai' : 'Proses',
            'aksi' => [
                'lihat_detail' => route('peserta.detail', $this->id),
            ],
        ];
    }
}
