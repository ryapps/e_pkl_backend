<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfilMentorResource extends JsonResource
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
            'nama' => $this->user->nama ?? null,
            'email' => $this->user->email ?? null,
            'foto' => $this->user->avatar ?? null,
            'telepon' => $this->user->telepon ?? null,
            'divisi' => $this->divisi->nama ?? null,
        ];
    }
}