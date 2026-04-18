<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AbsensiDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_peserta' => $this->id_peserta,
            'nama_peserta' => $this->whenLoaded('peserta', fn() => $this->peserta->nama ?? null),
            'id_sesi' => $this->id_sesi,
            'nama_sesi' => $this->whenLoaded('sesi', fn() => $this->sesi->nama ?? null),
            'tanggal' => $this->tanggal,
            'status_masuk' => $this->status,
            'jam_masuk_real' => $this->jam_masuk_real,
            'jam_pulang_real' => $this->jam_pulang_real,
            'tipe_absensi' => $this->tipe_absensi,
            'jam_kantor' => $this->whenLoaded('jamKantor', fn() => [
                'masuk' => $this->jamKantor->masuk ?? null,
                'istirahat' => $this->jamKantor->istirahat ?? null,
                'kembali' => $this->jamKantor->kembali ?? null,
                'pulang' => $this->jamKantor->pulang ?? null,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
