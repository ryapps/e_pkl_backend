<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailJurnalPesertaCabangResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'tanggal'   => \Carbon\Carbon::parse($this->tanggal)
                ->locale('id')
                ->translatedFormat('l, d F Y'),
            'judul'     => $this->judul,
            'deskripsi' => $this->deskripsi,
            'bukti'     => $this->bukti
                ? asset('storage/' . $this->bukti)
                : null,
        ];
    }
}
