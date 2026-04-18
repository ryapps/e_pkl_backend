<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AdminCabangProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'nama' => $this->nama,
            'email' => $this->email,
            'nomor_hp' => $this->telepon,
            'avatar'     => $this->avatar ? asset('storage/' . $this->avatar) : null,
            'deskripsi'  => $this->perusahaan?->deskripsi,
        ];
    }
}
