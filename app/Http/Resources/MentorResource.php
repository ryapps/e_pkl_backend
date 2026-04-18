<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MentorResource extends JsonResource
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
            'divisi' => $this->divisi->nama,
            'nama' => $this->user->nama,
            'foto' => $this->user->avatar,
            // 'no_hp' => $this->user->telepon,
            'email'=> $this->user->email,
            'password' => $this->user->password,
            // 'deskripsi' => $this->deskripsi,
            // 'id_cabang' => $this->id_cabang,
        ];
    }
}