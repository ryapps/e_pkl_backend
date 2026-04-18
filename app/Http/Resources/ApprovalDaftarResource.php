<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApprovalDaftarResource extends JsonResource
{

    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            // 'profil' => $this->peserta?->foto? asset('storage/' . $this->peserta->foto->path) : null,
            'nama' => $this->peserta->user->nama, 
            'foto_profile' => $this->peserta->foto->where('type', 'foto_peserta')->first(),
            'sekolah' => $this->peserta->sekolah, 
            'jurusan' => $this->peserta->jurusan, 
            'lowongan' => $this->lowongan->nama,
            'masa_magang' => ($this->mulai && $this->selesai)
                ? $this->mulai . ' - ' . $this->selesai
                : null,
            'status' => $this->status,
            // 'email' => $this->peserta->user->email,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
