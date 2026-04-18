<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
        'nama' => $this->nama,
        'email' => $this->email,
        'password' => $this->password,
        'telepon' => $this->telepon,
        'id_google' => $this->google_id,
        'role' => $this->getRoleNames()->first(),

        // ⚠️ INI YANG WAJIB
        'id_cabang_aktif' => $this->id_cabang_aktif,

        // optional
        'avatar' => $this->avatar,
        'cabang' => new CabangResource($this->whenLoaded('cabang')),
    ];
}

    }

