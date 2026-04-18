<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplyMagangResource extends JsonResource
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
            'mulai' => $this->mulai,
            'selesai' => $this->selesai,
            'requirement' => $this->lowongan->requirement,
            'jobdesc' => $this->lowongan->jobdesc,
            'perusahaan' => $this->perusahaan->nama,
            'status' => $this->status,
            'divisi' => new DivisiResource($this->divisi),
            'foto' => FotoResource::collection($this->foto),
            'user' => PesertaResource::make($this->peserta)
        ];
    }
}
