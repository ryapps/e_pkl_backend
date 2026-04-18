<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailJurnalPesertaPerusahaanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'judul'     => $this->judul,
            'deskripsi_kegiatan' => $this->deskripsi,
            'tanggal'   => $this->tanggal,
            // 'tanggal'   => \Carbon\Carbon::parse($this->tanggal)
            //     ->locale('id')
            //     ->translatedFormat('l, d F Y'),
            'bukti'     => $this->bukti
                ? asset('storage/' . $this->bukti)
                : null,
        ];
    }
}
