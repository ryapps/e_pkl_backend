<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JurnalProfilePesertaResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'judul'     => $this->judul,
            'bukti'     => $this->bukti ? asset('storage/' . $this->bukti) : null,
            'deskripsi' => $this->deskripsi,
            'tanggal'   => $this->tanggal,
        ];
    }
}
