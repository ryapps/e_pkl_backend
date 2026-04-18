<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApprovalIzinResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'id' => $this->id,
    //         'profil' => $this->peserta?->foto
    // ? asset('storage/' . $this->peserta->foto->path)
    // : null,

            'nama' => $this->peserta->user->nama,
            'sekolah' => $this->peserta->sekolah,
            'tanggal_izin' => $this->mulai,
            'email' => $this->peserta->user->email,
            'alasan_izin' => $this->jenis,
            'status' => $this->status_izin,
        ];
    }
}
