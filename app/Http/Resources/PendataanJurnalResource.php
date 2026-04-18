<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PendataanJurnalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {   
        return [
            'id'            => $this->id,
            // 'id_peserta'    => $this->id_peserta,
            // 'id_perusahaan' => $this->id_perusahaan,
            'nama'          => $this->peserta->user->nama,
            'sekolah'       => $this->peserta->sekolah,
            // 'judul'         => $this->judul,
            // 'deskripsi'     => $this->deskripsi,
            'tanggal'       => $this->tanggal,
            'status'        => $this->status_jurnal,
            // 'bukti'         => $this->bukti
            //     ? asset('storage/' . $this->bukti)
            //     : null,
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,
        ];
    }
}
