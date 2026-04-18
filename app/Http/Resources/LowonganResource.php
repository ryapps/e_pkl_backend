<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LowonganResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $today = now()->toDateString();

        $statusMagang = $this->tanggal_selesai
            ? $today <= $this->tanggal_selesai
            : false;
        // dd($this);
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'tanggal_mulai' => $this->tanggal_mulai,
            'tanggal_selesai' => $this->tanggal_selesai,
            'max_kuota' => $this->max_kuota,
            'requirement' => $this->requirement,
            'jobdesc' => $this->jobdesc,
            'status' => $statusMagang,
            'status_magang' => $this->status_magang,
            'total_pendaftar' => $this->totalPeserta,
            'perusahaan' => PerusahaanResource::make($this->perusahaan),
            'cabang' => CabangResource::make($this->cabang),
            'divisi' => DivisiResource::make($this->divisi)
        ];
    }
}