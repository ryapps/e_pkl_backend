<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalPresentasiResource extends JsonResource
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
            'id_mentor' => $this->id_mentor,
            'judul' => $this->judul,
            'status' => $this->status,
            // 'projek' => $this->projek,
            'tipe' => $this->tipe,
            'kuota' => $this->kuota,   
            'tanggal'=> $this->tanggal,
            'waktu_mulai' => $this->waktu_mulai,
            'waktu_selesai' => $this->waktu_selesai,
            'link_zoom' => $this->link_zoom ?? null,
            'lokasi' => $this->lokasi ?? null,
            // 'catatan' => $this->catatan ?? null,
            // 'hari'=>$this->hari,
            // 'lokasi_atau_zoom' => $this->tipe == 'offline' ? $this->link_zoom : $this->lokasi,
            // 'mentor' => MentorResource::make($this->mentor)->load('user', 'foto'),
        ];
    }
}