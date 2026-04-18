<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KehadiranResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'id_peserta'       => $this->id_peserta,
            'nama_peserta'     => $this->whenLoaded('peserta', fn() => $this->peserta->user->nama),
            'tanggal'          => $this->tanggal,
            'metode'           => $this->metode,
            'status_kehadiran' => $this->status_kehadiran,
            'id_absensi'       => $this->id_absensi,
            'status'           => $this->whenLoaded('absensi', fn() => $this->absensi->status),
            'jam_masuk'        => $this->jam_masuk,
            'jam_pulang'       => $this->jam_pulang,
            'jam_istirahat'    => $this->jam_istirahat,
            'jam_kembali'      => $this->jam_kembali,
        ];
    }
}