<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DivisiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'   => $this->id,
            'nama' => $this->nama,
            'catatan'=> $this->catatan,
            'ketentuan_divisi'=> $this->ketentuan_divisi,
            // 'tgl'  => $this->tgl ? date('Y-m-d', strtotime($this->tgl)) : null,
            'kategori' => $this->kategori->map(function ($item) {
                return [
                    'nama' => $item->nama,
                    'urutan' => $item->pivot->urutan,
                ];
            })->toArray(),
            'foto_cover' => $this->foto_cover ? asset('storage/' . $this->foto_cover) : null,
            'created_at' => $this->created_at?->format('Y-m-d'),
            'updated_at' => $this->updated_at?->format('Y-m-d'),
        ];
    }
}
