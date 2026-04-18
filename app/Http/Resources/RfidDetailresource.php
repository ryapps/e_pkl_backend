<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RfidDetailresource extends JsonResource
{
    public function toArray($request)
    {
        // mengakses relasi peserta_magang untuk mendapatkan detail peserta
        $peserta = $this->peserta_magang;

        return [
            'id' => $this->id,
            'nama' => $peserta->user->nama ?? null,
            'email' => $peserta->user->email ?? null,
            'masa_magang' => [
                'mulai' => $this->magang->mulai ?? null,
                'selesai' => $this->magang->selesai ?? null,
            ],
            'sekolah' => $peserta->sekolah ?? null,
            "created_at" => $this->created_at,
        ];
    }
}
