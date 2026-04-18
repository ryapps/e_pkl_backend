<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreateJadwalPresentasiResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    // ini untuk resourche create update
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'status' => $this->status,
            'kuota' => $this->kuota,
            // 'projek' => $this->projek,
            'tanggal'=> $this->tanggal,
            'waktu_mulai' => $this->waktu_mulai,
            'waktu_selesai' => $this->waktu_selesai,
            'tipe' => $this->tipe,
            'link_zoom' => $this->link_zoom ?? null,
            'lokasi' => $this->lokasi ?? null,
            // 'catatan' => $this->catatan ?? null,
            // 'hari'=>$this->hari,
            // 'lokasi_atau_zoom' => $this->tipe == 'offline' ? $this->link_zoom : $this->lokasi,
            // 'mentor' => MentorResource::make($this->mentor)->load('user', 'foto'),
        ];
    }
}