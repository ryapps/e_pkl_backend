<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MentorAllResource extends JsonResource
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
            'nama' => $this->user->nama,
            'divisi' => $this->divisi->nama,
            'email'=> $this->user->email,
            'password' => $this->user->password,
            'tanggal' => $this->created_at,
            'user' => new UserResource($this->user),
        ];
    }
}